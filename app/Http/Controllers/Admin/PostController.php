<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Post;
use App\Models\VisitorLog;
use App\Support\ImageUpload;
use App\Support\PostStats;
use App\Support\Site;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class PostController extends Controller
{
    public function index(Request $request): View
    {
        $posts = Post::orderByDesc('published_at')->orderByDesc('id')->get();
        $filter = (string) $request->query('statut', '');
        $search = trim((string) $request->query('q', ''));

        $list = $posts
            ->when($filter, fn ($c) => $c->filter(fn (Post $p) => $p->status() === $filter))
            ->when($search !== '', fn ($c) => $c->filter(fn (Post $p) => Str::contains(
                Str::lower(($p->t('title', 'fr') ?? '') . ' ' . ($p->t('category', 'fr') ?? '')),
                Str::lower($search)
            )));

        return view('admin.posts.index', [
            'posts' => $list,
            'stats' => PostStats::forPosts($posts),
            'counts' => $posts->countBy(fn (Post $p) => $p->status()),
            'total' => $posts->count(),
            'filter' => $filter,
            'search' => $search,
        ]);
    }

    public function create(): View
    {
        return view('admin.posts.form', [
            'post' => new Post(['published' => true, 'published_at' => today()]),
            'services' => $this->services(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $post = new Post();
        $this->fill($post, $request);

        return redirect()->route('admin.posts.edit', $post->id)->with('success', $post->status() === 'online'
            ? 'Article publié : il est visible sur le site.'
            : 'Article enregistré (non visible pour l’instant).');
    }

    public function edit(int $post): View
    {
        return view('admin.posts.form', ['post' => Post::findOrFail($post), 'services' => $this->services()]);
    }

    public function update(Request $request, int $post): RedirectResponse
    {
        $this->fill(Post::findOrFail($post), $request);

        return back()->with('success', 'Article enregistré.');
    }

    public function toggle(int $post): RedirectResponse
    {
        $model = Post::findOrFail($post);
        $model->update(['published' => !$model->published]);

        return back()->with('success', $model->published ? 'Article publié.' : 'Article masqué du site.');
    }

    public function duplicate(int $post): RedirectResponse
    {
        $source = Post::findOrFail($post);
        $copy = $source->replicate();
        $copy->slug = $this->uniqueSlug($source->slug . '-copie');
        $content = $copy->content;
        foreach (['fr' => ' (copie)', 'en' => ' (copy)'] as $locale => $suffix) {
            if (!empty($content[$locale]['title'])) {
                $content[$locale]['title'] .= $suffix;
            }
        }
        $copy->content = $content;
        $copy->published = false;
        $copy->published_at = today();
        // L'image envoyée reste partagée : on ne la copie pas, on garde le même chemin
        // (elle ne sera supprimée du disque que si plus aucun article ne l'utilise).
        $copy->save();

        return redirect()->route('admin.posts.edit', $copy->id)->with('success', 'Article dupliqué (masqué). Modifiez-le puis publiez-le.');
    }

    public function destroy(int $post): RedirectResponse
    {
        $model = Post::findOrFail($post);
        $image = $model->image;
        $model->delete();
        $this->deleteImageIfUnused($image);

        return redirect()->route('admin.posts')->with('success', 'Article supprimé.');
    }

    private function fill(Post $post, Request $request): void
    {
        $rules = [
            'slug' => ['nullable', 'string', 'max:120', 'regex:/^[a-z0-9-]*$/', Rule::unique('posts', 'slug')->ignore($post->id)],
            'service' => ['nullable', Rule::in(array_keys($this->services()))],
            'published_at' => ['required', 'date'],
            'source_url' => ['bail', 'nullable', 'url', 'starts_with:https://,http://', 'max:1000'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:8192'],
            'image_url' => ['nullable', 'url', 'starts_with:https://', 'max:1000'],
            'content.fr.title' => ['required', 'string', 'max:255'],
            'content.fr.body' => ['required', 'string', 'max:60000'],
        ];
        foreach (['fr', 'en'] as $locale) {
            foreach (Post::FIELDS as $field => [$label, $type]) {
                $rules["content.$locale.$field"] ??= ['nullable', 'string', 'max:' . match ($type) {
                    'text' => 255,
                    'body' => 60000,
                    default => 2000,
                }];
            }
        }

        $data = $request->validate($rules, [
            'content.fr.title.required' => 'Le titre en français est obligatoire.',
            'content.fr.body.required' => 'Le contenu de l’article en français est obligatoire.',
            'published_at.required' => 'Indiquez la date de publication.',
            'slug.regex' => 'L’adresse ne peut contenir que des lettres minuscules sans accent, des chiffres et des tirets.',
            'slug.unique' => 'Cette adresse est déjà utilisée par un autre article.',
            'image.max' => 'L’image ne doit pas dépasser 8 Mo.',
            'image_url.starts_with' => 'Le lien de l’image doit commencer par https://',
            'source_url.url' => 'Le lien de la source doit être une adresse web complète (https://…).',
            'source_url.starts_with' => 'Le lien de la source doit commencer par https://',
        ]);

        $content = [];
        foreach (['fr', 'en'] as $locale) {
            foreach (array_keys(Post::FIELDS) as $field) {
                $value = trim(str_replace("\r\n", "\n", (string) data_get($data, "content.$locale.$field", '')));
                $content[$locale][$field] = $value === '' ? null : $value;
            }
        }

        $post->fill([
            'slug' => ($data['slug'] ?? null) ?: ($post->slug ?: $this->uniqueSlug(Str::slug($content['fr']['title']), $post->id)),
            'content' => $content,
            'service' => $data['service'] ?? null,
            'source_url' => $data['source_url'] ?? null,
            'published_at' => $data['published_at'],
            'published' => $request->boolean('published'),
        ]);

        $oldSlug = $post->getOriginal('slug');
        $old = $post->image;
        if ($request->hasFile('image')) {
            $post->image = ImageUpload::store($request->file('image'), 'articles', $post->slug, 1800);
        } elseif (!empty($data['image_url'])) {
            $post->image = $data['image_url'];
        } elseif ($request->boolean('remove_image')) {
            $post->image = null;
        }

        $post->save();

        // Adresse modifiée : les statistiques de lecture suivent l'article.
        if ($oldSlug && $oldSlug !== $post->slug) {
            VisitorLog::where('page', '/conseils/' . $oldSlug)->update(['page' => '/conseils/' . $post->slug]);
        }

        if ($old && $old !== $post->image) {
            $this->deleteImageIfUnused($old);
        }
    }

    private function deleteImageIfUnused(?string $image): void
    {
        if ($image && !Post::where('image', $image)->exists()) {
            ImageUpload::delete($image, 'articles');
        }
    }

    /** Services proposés pour le lien « service lié » (clé => titre FR). */
    private function services(): array
    {
        $out = [];
        foreach ((array) trans('content.services', [], 'fr') as $key => $service) {
            $out[$key] = $service['nav'] ?? $service['title'] ?? $key;
        }

        return $out;
    }

    private function uniqueSlug(string $base, ?int $ignore = null): string
    {
        $base = Str::limit($base ?: 'article', 100, '') ?: 'article';
        $slug = $base;
        $i = 2;
        while (Post::where('slug', $slug)->when($ignore, fn ($q) => $q->where('id', '!=', $ignore))->exists()) {
            $slug = $base . '-' . $i++;
        }

        return $slug;
    }
}

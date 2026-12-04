<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Offer;
use App\Support\ImageUpload;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class OfferController extends Controller
{
    public function index(Request $request): View
    {
        $offers = Offer::orderBy('sort')->orderBy('id')->get();
        $filter = (string) $request->query('statut', '');

        $counts = $offers->countBy(fn (Offer $o) => $o->status());

        return view('admin.offers.index', [
            'offers' => $filter ? $offers->filter(fn (Offer $o) => $o->status() === $filter) : $offers,
            'counts' => $counts,
            'total' => $offers->count(),
            'filter' => $filter,
        ]);
    }

    public function create(): View
    {
        return view('admin.offers.form', ['offer' => new Offer(['category' => 'sejour', 'published' => true, 'sort' => (int) Offer::max('sort') + 10])]);
    }

    public function store(Request $request): RedirectResponse
    {
        $offer = new Offer();
        $this->fill($offer, $request);

        return redirect()->route('admin.offers.edit', $offer->id)->with('success', 'Offre créée. Elle est visible sur le site si elle est publiée.');
    }

    public function edit(int $offer): View
    {
        return view('admin.offers.form', ['offer' => Offer::findOrFail($offer)]);
    }

    public function update(Request $request, int $offer): RedirectResponse
    {
        $this->fill(Offer::findOrFail($offer), $request);

        return back()->with('success', 'Offre enregistrée. Les modifications sont en ligne.');
    }

    public function toggle(int $offer): RedirectResponse
    {
        $model = Offer::findOrFail($offer);
        $model->update(['published' => !$model->published]);

        return back()->with('success', $model->published ? 'Offre publiée.' : 'Offre masquée du site.');
    }

    public function duplicate(int $offer): RedirectResponse
    {
        $source = Offer::findOrFail($offer);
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
        $copy->save();

        return redirect()->route('admin.offers.edit', $copy->id)->with('success', 'Offre dupliquée (masquée). Modifiez-la puis publiez-la.');
    }

    public function destroy(int $offer): RedirectResponse
    {
        $model = Offer::findOrFail($offer);
        ImageUpload::delete($model->image, 'offres');
        $model->delete();

        return redirect()->route('admin.offers')->with('success', 'Offre supprimée.');
    }

    private function fill(Offer $offer, Request $request): void
    {
        $rules = [
            'slug' => ['nullable', 'string', 'max:120', 'regex:/^[a-z0-9-]*$/', Rule::unique('offers', 'slug')->ignore($offer->id)],
            'category' => ['required', Rule::in(array_keys(Offer::CATEGORIES))],
            'price_from' => ['nullable', 'integer', 'min:0', 'max:100000000'],
            'starts_at' => ['nullable', 'date'],
            'ends_at' => ['nullable', 'date', 'after_or_equal:starts_at'],
            'available_until' => ['nullable', 'date'],
            'sort' => ['nullable', 'integer', 'min:0', 'max:65000'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:8192'],
            'image_url' => ['nullable', 'url', 'starts_with:https://', 'max:1000'],
            'content.fr.title' => ['required', 'string', 'max:255'],
        ];
        foreach (['fr', 'en'] as $locale) {
            foreach (Offer::FIELDS as $field => [$label, $type]) {
                $rules["content.$locale.$field"] ??= ['nullable', 'string', 'max:' . ($type === 'text' ? 255 : 5000)];
            }
        }

        $data = $request->validate($rules, [
            'content.fr.title.required' => 'Le titre en français est obligatoire.',
            'slug.regex' => 'L’adresse ne peut contenir que des lettres minuscules sans accent, des chiffres et des tirets.',
            'slug.unique' => 'Cette adresse est déjà utilisée par une autre offre.',
            'image.max' => 'L’image ne doit pas dépasser 8 Mo.',
            'image_url.starts_with' => 'Le lien de l’image doit commencer par https://',
        ]);

        // Textes : les champs « liste » sont saisis un élément par ligne.
        $content = [];
        foreach (['fr', 'en'] as $locale) {
            foreach (Offer::FIELDS as $field => [$label, $type]) {
                $value = trim((string) data_get($data, "content.$locale.$field", ''));
                $content[$locale][$field] = $type === 'list'
                    ? array_values(array_filter(array_map('trim', preg_split('/\R/', $value)), 'strlen'))
                    : ($value === '' ? null : $value);
            }
        }

        $offer->fill([
            'slug' => ($data['slug'] ?? null) ?: $this->uniqueSlug(Str::slug($content['fr']['title']), $offer->id),
            'category' => $data['category'],
            'content' => $content,
            'price_from' => $data['price_from'] ?? null,
            'starts_at' => $data['starts_at'] ?? null,
            'ends_at' => $data['ends_at'] ?? null,
            'available_until' => $data['available_until'] ?? null,
            'sort' => $data['sort'] ?? 100,
            'published' => $request->boolean('published'),
        ]);

        if ($request->hasFile('image')) {
            ImageUpload::delete($offer->image, 'offres');
            $offer->image = ImageUpload::store($request->file('image'), 'offres', $offer->slug, 1600);
        } elseif (!empty($data['image_url'])) {
            ImageUpload::delete($offer->image, 'offres');
            $offer->image = $data['image_url'];
        } elseif ($request->boolean('remove_image')) {
            ImageUpload::delete($offer->image, 'offres');
            $offer->image = null;
        }

        $offer->save();
    }

    private function uniqueSlug(string $base, ?int $ignore = null): string
    {
        $base = Str::limit($base ?: 'offre', 100, '') ?: 'offre';
        $slug = $base;
        $i = 2;
        while (Offer::where('slug', $slug)->when($ignore, fn ($q) => $q->where('id', '!=', $ignore))->exists()) {
            $slug = $base . '-' . $i++;
        }

        return $slug;
    }
}

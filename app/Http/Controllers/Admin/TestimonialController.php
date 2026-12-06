<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Testimonial;
use App\Support\ImageUpload;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class TestimonialController extends Controller
{
    private const FOLDER = 'temoignages';

    public function index(): View
    {
        $items = Testimonial::orderBy('sort')->orderBy('id')->get();

        return view('admin.testimonials.index', [
            'items' => $items,
            'online' => $items->where('published', true)->where('consent', true)->count(),
            'home' => $items->where('published', true)->where('consent', true)->where('on_home', true)->count(),
        ]);
    }

    public function create(): View
    {
        return view('admin.testimonials.form', ['item' => new Testimonial(['published' => true, 'on_home' => true, 'consent' => false])]);
    }

    public function store(Request $request): RedirectResponse
    {
        $item = new Testimonial(['sort' => (int) Testimonial::max('sort') + 10]);
        $this->fill($item, $request);

        return redirect()->route('admin.testimonials')->with('success', 'Témoignage ajouté.' . ($item->published ? ' Il est visible sur le site.' : ''));
    }

    public function edit(int $testimonial): View
    {
        return view('admin.testimonials.form', ['item' => Testimonial::findOrFail($testimonial)]);
    }

    public function update(Request $request, int $testimonial): RedirectResponse
    {
        $this->fill(Testimonial::findOrFail($testimonial), $request);

        return redirect()->route('admin.testimonials')->with('success', 'Témoignage enregistré.');
    }

    public function toggle(int $testimonial): RedirectResponse
    {
        $item = Testimonial::findOrFail($testimonial);
        if (!$item->published && !$item->consent) {
            return back()->with('error', 'Impossible de publier ce témoignage : cochez d’abord l’accord écrit du client dans sa fiche.');
        }
        $item->update(['published' => !$item->published]);

        return back()->with('success', $item->published ? 'Témoignage publié.' : 'Témoignage masqué du site.');
    }

    public function move(int $testimonial, string $direction): RedirectResponse
    {
        $ordered = Testimonial::orderBy('sort')->orderBy('id')->get()->values();
        $index = $ordered->search(fn (Testimonial $t) => $t->id === $testimonial);
        abort_if($index === false, 404);

        $target = $direction === 'haut' ? $index - 1 : $index + 1;
        if ($target >= 0 && $target < $ordered->count()) {
            $items = $ordered->all();
            [$items[$index], $items[$target]] = [$items[$target], $items[$index]];
            DB::transaction(function () use ($items) {
                foreach ($items as $i => $item) {
                    $item->update(['sort' => ($i + 1) * 10]);
                }
            });
        }

        return back();
    }

    public function destroy(int $testimonial): RedirectResponse
    {
        $item = Testimonial::findOrFail($testimonial);
        ImageUpload::delete($item->photo, self::FOLDER);
        $item->delete();

        return redirect()->route('admin.testimonials')->with('success', 'Témoignage supprimé.');
    }

    private function fill(Testimonial $item, Request $request): void
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'content.fr.text' => ['required', 'string', 'max:1500'],
            'content.fr.service' => ['nullable', 'string', 'max:120'],
            'content.fr.detail' => ['nullable', 'string', 'max:80'],
            'content.en.text' => ['nullable', 'string', 'max:1500'],
            'content.en.service' => ['nullable', 'string', 'max:120'],
            'content.en.detail' => ['nullable', 'string', 'max:80'],
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'published' => ['nullable', 'boolean'],
            'consent' => [$request->boolean('published') ? 'accepted' : 'nullable'],
        ], [
            'name.required' => 'Le prénom (ou nom) du client est obligatoire.',
            'content.fr.text.required' => 'Le témoignage en français est obligatoire.',
            'photo.image' => 'Le fichier doit être une image (JPG, PNG ou WebP).',
            'photo.max' => 'La photo ne doit pas dépasser 5 Mo.',
            'consent.accepted' => 'Pour publier ce témoignage, confirmez que le client a donné son accord écrit. Sinon, décochez « Publié ».',
        ]);

        $content = [];
        foreach (['fr', 'en'] as $locale) {
            foreach (['service', 'detail', 'text'] as $field) {
                $value = trim(str_replace("\r\n", "\n", (string) data_get($data, "content.$locale.$field", '')));
                $content[$locale][$field] = $value === '' ? null : $value;
            }
        }

        $item->fill([
            'name' => trim($data['name']),
            'content' => $content,
            'consent' => $request->boolean('consent'),
            'on_home' => $request->boolean('on_home'),
            'published' => $request->boolean('published'),
        ]);

        if ($request->hasFile('photo')) {
            ImageUpload::delete($item->photo, self::FOLDER);
            $item->photo = ImageUpload::store($request->file('photo'), self::FOLDER, $item->name, 400);
        } elseif ($request->boolean('remove_photo')) {
            ImageUpload::delete($item->photo, self::FOLDER);
            $item->photo = null;
        }

        $item->save();
    }
}

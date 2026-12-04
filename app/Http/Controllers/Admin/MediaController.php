<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SiteOverride;
use App\Support\ContentSchema;
use App\Support\Overrides;
use App\Support\Site;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;

class MediaController extends Controller
{
    public function index(): View
    {
        $overrides = SiteOverride::where('type', 'image')->pluck('value', 'key');
        $images = [];
        foreach (ContentSchema::images() as $key => $meta) {
            $images[$meta['category']][] = $meta + [
                'key' => $key,
                'url' => Site::image($key),
                'modified' => $overrides->has($key),
            ];
        }

        return view('admin.media.index', ['images' => $images]);
    }

    public function update(Request $request): RedirectResponse
    {
        $keys = array_keys(ContentSchema::images());
        $data = $request->validate([
            'key' => ['required', 'string', 'in:' . implode(',', $keys)],
            'image' => ['nullable', 'required_without:url', 'image', 'mimes:jpg,jpeg,png,webp', 'max:8192'],
            'url' => ['nullable', 'required_without:image', 'url', 'starts_with:https://', 'max:1000'],
        ], [
            'image.required_without' => 'Choisissez une image ou collez un lien.',
            'url.required_without' => 'Choisissez une image ou collez un lien.',
            'url.starts_with' => 'Le lien doit commencer par https://',
            'image.max' => 'L\'image ne doit pas dépasser 8 Mo.',
        ]);

        $value = $request->hasFile('image')
            ? $this->store($request->file('image'), $data['key'])
            : $data['url'];

        $this->deleteOldFile($data['key']);
        SiteOverride::updateOrCreate(['type' => 'image', 'key' => $data['key'], 'locale' => ''], ['value' => $value]);
        Overrides::flush();

        return back()->with('success', 'Image mise à jour.');
    }

    public function reset(Request $request): RedirectResponse
    {
        $key = (string) $request->input('key');
        $this->deleteOldFile($key);
        SiteOverride::where(['type' => 'image', 'key' => $key])->delete();
        Overrides::flush();

        return back()->with('success', 'Image d\'origine rétablie.');
    }

    /**
     * Redimensionne (2000 px max) et convertit en WebP pour un site rapide.
     */
    private function store(UploadedFile $file, string $key): string
    {
        $name = 'site/' . Str::slug(str_replace('.', '-', $key)) . '-' . now()->format('YmdHis');
        $source = @imagecreatefromstring(file_get_contents($file->getRealPath()));

        if ($source && function_exists('imagewebp')) {
            $w = imagesx($source);
            $h = imagesy($source);
            $max = 2000;
            if ($w > $max) {
                $resized = imagescale($source, $max, (int) round($h * $max / $w), IMG_BICUBIC);
                imagedestroy($source);
                $source = $resized;
            }
            ob_start();
            imagewebp($source, null, 80);
            Storage::disk('public')->put($name . '.webp', ob_get_clean());
            imagedestroy($source);

            return '/storage/' . $name . '.webp';
        }

        $path = $file->storeAs('site', basename($name) . '.' . $file->extension(), 'public');

        return '/storage/' . $path;
    }

    private function deleteOldFile(string $key): void
    {
        $old = SiteOverride::where(['type' => 'image', 'key' => $key])->value('value');
        if ($old && str_starts_with($old, '/storage/site/')) {
            Storage::disk('public')->delete(Str::after($old, '/storage/'));
        }
    }
}

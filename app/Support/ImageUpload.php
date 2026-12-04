<?php

namespace App\Support;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/**
 * Enregistre une image envoyée depuis l'administration :
 * redimensionnée (2000 px max) et convertie en WebP pour un site rapide.
 * Retourne le chemin public (/storage/…).
 */
class ImageUpload
{
    public static function store(UploadedFile $file, string $folder, string $name, int $max = 2000): string
    {
        $base = trim($folder, '/') . '/' . Str::slug($name) . '-' . now()->format('YmdHis');
        $source = @imagecreatefromstring(file_get_contents($file->getRealPath()));

        if ($source && function_exists('imagewebp')) {
            imagepalettetotruecolor($source);
            imagealphablending($source, true);
            imagesavealpha($source, true);
            $w = imagesx($source);
            $h = imagesy($source);
            if ($w > $max) {
                $resized = imagescale($source, $max, (int) round($h * $max / $w), IMG_BICUBIC);
                imagedestroy($source);
                $source = $resized;
            }
            ob_start();
            imagewebp($source, null, 82);
            Storage::disk('public')->put($base . '.webp', ob_get_clean());
            imagedestroy($source);

            return '/storage/' . $base . '.webp';
        }

        $path = $file->storeAs(trim($folder, '/'), basename($base) . '.' . $file->extension(), 'public');

        return '/storage/' . $path;
    }

    /** Supprime un fichier précédemment envoyé (jamais les images d'origine du site). */
    public static function delete(?string $path, string $folder): void
    {
        $prefix = '/storage/' . trim($folder, '/') . '/';
        if ($path && str_starts_with($path, $prefix)) {
            Storage::disk('public')->delete(Str::after($path, '/storage/'));
        }
    }
}

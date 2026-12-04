<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SiteOverride;
use App\Support\ContentSchema;
use App\Support\Overrides;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ContentController extends Controller
{
    public function index(): View
    {
        $modified = SiteOverride::where('type', 'text')->pluck('key')->unique();
        $groups = [];
        foreach (array_keys(ContentSchema::GROUPS) as $slug) {
            $group = ContentSchema::group($slug);
            $keys = ContentSchema::keys($slug);
            $group['fields'] = count($keys);
            $group['modified'] = $modified->intersect($keys)->count();
            $groups[] = $group;
        }

        return view('admin.content.index', [
            'groups' => $groups,
            'lastUpdate' => SiteOverride::where('type', 'text')->latest('updated_at')->value('updated_at'),
        ]);
    }

    public function edit(string $slug): View
    {
        $group = ContentSchema::group($slug) ?? abort(404);
        $overrides = SiteOverride::where('type', 'text')->get()->groupBy('key');

        $sections = array_map(function ($section) use ($overrides) {
            foreach ($section['fields'] as &$field) {
                foreach (['fr', 'en'] as $locale) {
                    $default = Overrides::defaultText($field['key'], $locale);
                    $custom = $overrides[$field['key']] ?? collect();
                    $field['default'][$locale] = is_string($default) ? $default : '';
                    $field['value'][$locale] = optional($custom->firstWhere('locale', $locale))->value ?? $field['default'][$locale];
                    $field['modified'][$locale] = $custom->contains('locale', $locale);
                }
            }

            return $section;
        }, ContentSchema::sections($slug));

        return view('admin.content.edit', [
            'group' => $group,
            'sections' => $sections,
            'groups' => ContentSchema::GROUPS,
        ]);
    }

    public function update(Request $request, string $slug): RedirectResponse
    {
        ContentSchema::group($slug) ?? abort(404);
        $request->validate(['texts' => 'array', 'texts.*' => 'array', 'texts.*.*' => 'nullable|string|max:5000']);

        $texts = $request->input('texts', []);
        $changed = 0;

        foreach (ContentSchema::keys($slug) as $key) {
            if (!array_key_exists($key, $texts)) {
                continue;
            }
            foreach (['fr', 'en'] as $locale) {
                if (!array_key_exists($locale, $texts[$key])) {
                    continue;
                }
                $value = trim(str_replace("\r\n", "\n", (string) $texts[$key][$locale]));
                $default = trim((string) Overrides::defaultText($key, $locale));
                $existing = SiteOverride::where(['type' => 'text', 'key' => $key, 'locale' => $locale])->first();

                // Vide ou identique à l'origine = retour au texte d'origine.
                if ($value === '' || $value === $default) {
                    if ($existing) {
                        $existing->delete();
                        $changed++;
                    }
                    continue;
                }
                if (!$existing || $existing->value !== $value) {
                    SiteOverride::updateOrCreate(['type' => 'text', 'key' => $key, 'locale' => $locale], ['value' => $value]);
                    $changed++;
                }
            }
        }

        Overrides::flush();

        return back()->with('success', $changed
            ? "{$changed} texte(s) mis à jour. Les modifications sont en ligne."
            : 'Aucune modification à enregistrer.');
    }

    public function reset(string $slug): RedirectResponse
    {
        ContentSchema::group($slug) ?? abort(404);
        $deleted = SiteOverride::where('type', 'text')->whereIn('key', ContentSchema::keys($slug))->delete();
        Overrides::flush();

        return back()->with('success', "{$deleted} texte(s) remis à leur version d'origine.");
    }
}

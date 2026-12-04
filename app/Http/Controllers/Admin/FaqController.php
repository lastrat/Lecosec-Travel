<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Faq;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class FaqController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));
        $faqs = Faq::orderBy('sort')->orderBy('id')->get();

        return view('admin.faqs.index', [
            'faqs' => $search === '' ? $faqs : $faqs->filter(fn (Faq $f) => Str::contains(
                Str::lower($f->t('question', 'fr') . ' ' . $f->t('answer', 'fr')),
                Str::lower($search)
            )),
            'total' => $faqs->count(),
            'online' => $faqs->where('published', true)->count(),
            'home' => $faqs->where('published', true)->where('on_home', true)->count(),
            'search' => $search,
        ]);
    }

    public function create(): View
    {
        return view('admin.faqs.form', ['faq' => new Faq(['published' => true, 'on_home' => false])]);
    }

    public function store(Request $request): RedirectResponse
    {
        $faq = new Faq(['sort' => (int) Faq::max('sort') + 10]);
        $this->fill($faq, $request);

        return redirect()->route('admin.faqs')->with('success', 'Question ajoutée.' . ($faq->published ? ' Elle est visible sur le site et dans l’assistant.' : ''));
    }

    public function edit(int $faq): View
    {
        return view('admin.faqs.form', ['faq' => Faq::findOrFail($faq)]);
    }

    public function update(Request $request, int $faq): RedirectResponse
    {
        $this->fill(Faq::findOrFail($faq), $request);

        return redirect()->route('admin.faqs')->with('success', 'Question enregistrée.');
    }

    public function toggle(int $faq): RedirectResponse
    {
        $model = Faq::findOrFail($faq);
        $model->update(['published' => !$model->published]);

        return back()->with('success', $model->published ? 'Question publiée.' : 'Question masquée du site.');
    }

    /** Monte ou descend une question d'un rang. */
    public function move(int $faq, string $direction): RedirectResponse
    {
        $ordered = Faq::orderBy('sort')->orderBy('id')->get()->values();
        $index = $ordered->search(fn (Faq $f) => $f->id === $faq);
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

    public function destroy(int $faq): RedirectResponse
    {
        Faq::findOrFail($faq)->delete();

        return redirect()->route('admin.faqs')->with('success', 'Question supprimée.');
    }

    private function fill(Faq $faq, Request $request): void
    {
        $data = $request->validate([
            'content.fr.question' => ['required', 'string', 'max:255'],
            'content.fr.answer' => ['required', 'string', 'max:5000'],
            'content.fr.keywords' => ['nullable', 'string', 'max:500'],
            'content.en.question' => ['nullable', 'string', 'max:255'],
            'content.en.answer' => ['nullable', 'string', 'max:5000'],
            'content.en.keywords' => ['nullable', 'string', 'max:500'],
            'action' => ['nullable', Rule::in(array_keys(Faq::ACTIONS))],
        ], [
            'content.fr.question.required' => 'La question en français est obligatoire.',
            'content.fr.answer.required' => 'La réponse en français est obligatoire.',
            'action.in' => 'Choisissez un bouton dans la liste.',
        ]);

        $content = [];
        foreach (['fr', 'en'] as $locale) {
            foreach (['question', 'answer', 'keywords'] as $field) {
                $value = trim(str_replace("\r\n", "\n", (string) data_get($data, "content.$locale.$field", '')));
                $content[$locale][$field] = $value === '' ? null : $value;
            }
        }

        $faq->fill([
            'content' => $content,
            'action' => $data['action'] ?? null,
            'on_home' => $request->boolean('on_home'),
            'published' => $request->boolean('published'),
        ])->save();
    }
}

@extends('layouts.app')

@section('title', $page['meta_title'])
@section('description', $page['meta_description'])

@push('head')
<script type="application/ld+json">{!! json_encode([
    '@context' => 'https://schema.org', '@type' => 'FAQPage',
    'mainEntity' => collect($faq)->map(fn ($f) => ['@type' => 'Question', 'name' => $f['question'], 'acceptedAnswer' => ['@type' => 'Answer', 'text' => $f['answer']]])->values(),
], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG) !!}</script>
@endpush

@section('content')

<x-page-hero :eyebrow="$page['eyebrow']" :title="$page['title']" :lead="$page['lead']"
             :crumbs="[['label' => __('ui.nav.faq')]]">
    @if (count($faq) >= 2)
        <x-slot:aside>
            {{-- Aperçu façon conversation, avec deux vraies questions de la FAQ --}}
            <div class="relative ml-auto w-full max-w-[460px] space-y-4">
                @foreach (array_slice($faq, 0, 2) as $item)
                    <div class="ml-auto w-fit max-w-[85%] rounded-3xl rounded-br-md bg-ink-900 px-5 py-3.5 text-sm font-medium text-white shadow-soft">{{ $item['question'] }}</div>
                    <div class="flex items-end gap-3">
                        <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-accent text-white"><x-icon name="message-circle" :size="17" /></span>
                        <div class="max-w-[85%] rounded-3xl rounded-bl-md border border-line bg-white px-5 py-3.5 text-sm text-ink-600 shadow-soft"><span class="line-clamp-3">{{ $item['answer'] }}</span></div>
                    </div>
                @endforeach
                <div class="flex items-center justify-between rounded-2xl border border-line bg-white px-5 py-3.5 shadow-soft-lg">
                    <p class="font-semibold text-ink-900">{{ trans_choice('ui.hero.faq', count($faq), ['count' => count($faq)]) }}</p>
                    <p class="text-sm text-ink-500">{{ __('ui.hero.faq_sub') }}</p>
                </div>
            </div>
        </x-slot:aside>
    @endif
</x-page-hero>

<section class="section" x-data="{
        q: '',
        norm(s) { return (s || '').toLowerCase().normalize('NFD').replace(/[̀-ͯ]/g, ''); },
        match(text) { const q = this.norm(this.q).trim(); return !q || q.split(/\s+/).every(w => this.norm(text).includes(w)); },
        get count() { return [...this.$root.querySelectorAll('[data-faq]')].filter(el => this.match(el.dataset.faq)).length; }
     }">
    <div class="container grid gap-12 lg:grid-cols-12">
        <div class="lg:col-span-8">
            <label for="faq-search" class="sr-only">{{ $page['search'] }}</label>
            <div class="relative">
                <x-icon name="search" :size="19" class="pointer-events-none absolute left-4 top-1/2 -translate-y-1/2 text-ink-400" />
                <input id="faq-search" type="search" x-model="q" placeholder="{{ $page['search'] }}" autocomplete="off"
                       class="input-field !rounded-full !py-4 !pl-12 text-base">
            </div>

            <div class="mt-8 divide-y divide-line rounded-3xl border border-line bg-white">
                @foreach ($faq as $item)
                    <details class="group px-6 py-5 md:px-8" data-faq="{{ $item['question'] }} {{ $item['answer'] }} {{ implode(' ', $item['keywords'] ?? []) }}"
                             x-show="match($el.dataset.faq)">
                        <summary class="flex cursor-pointer list-none items-start justify-between gap-4 text-[17px] font-semibold text-ink-900">
                            {{ $item['question'] }}
                            <span class="mt-0.5 flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-paper text-ink-700 transition-transform group-open:rotate-45"><x-icon name="plus" :size="16" /></span>
                        </summary>
                        <p class="mt-3 max-w-prose whitespace-pre-line leading-relaxed text-ink-600">{{ $item['answer'] }}</p>
                    </details>
                @endforeach
            </div>
            <p x-cloak x-show="count === 0" class="mt-6 rounded-2xl bg-white p-6 text-center text-ink-500">{{ $page['no_result'] }}</p>
            <p class="mt-6 text-xs text-ink-400">{{ $page['updated'] }} {{ __('ui.labels.general_info') }}</p>
        </div>

        <aside class="lg:col-span-4">
            <div class="space-y-5 lg:sticky lg:top-28">
                <div class="rounded-3xl bg-ink-900 p-7 text-white">
                    <p class="font-display text-xl font-bold text-white">{{ $page['more_title'] }}</p>
                    <p class="mt-2 text-sm text-ink-200">{{ $page['more_text'] }}</p>
                    <div class="mt-6 grid gap-2.5">
                        <a href="{{ Site::whatsapp() }}" target="_blank" rel="noopener" class="btn-whatsapp w-full"><x-icon name="whatsapp" :size="16" /> WhatsApp</a>
                        <a href="{{ route('appointment') }}" class="btn-accent w-full"><x-icon name="calendar" :size="16" /> {{ __('ui.cta.appointment') }}</a>
                        <a href="mailto:{{ config('travel.contact.email') }}" class="btn-outline-light w-full !py-2.5"><x-icon name="mail" :size="15" /> {{ config('travel.contact.email') }}</a>
                    </div>
                </div>
                <a href="{{ route('eligibility') }}" class="group flex items-center gap-4 rounded-3xl border border-accent/30 bg-accent-soft p-5">
                    <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-2xl bg-accent text-white"><x-icon name="target" :size="20" /></span>
                    <span class="font-semibold text-ink-900">{{ __('ui.cta.test') }}</span>
                    <x-icon name="arrow-right" :size="16" class="ml-auto text-ink-900 transition-transform group-hover:translate-x-0.5" />
                </a>
            </div>
        </aside>
    </div>
</section>

@endsection

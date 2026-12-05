@extends('layouts.app')

@section('title', $page['meta_title'])
@section('description', $page['meta_description'])

@php
    // Barème indicatif LECOSEC (sur 100), inspiré des facteurs du Système de classement global.
    // Ce n'est pas le score officiel (SCG, sur 1 200 points) : voir l'outil d'IRCC.
    $points = [
        'age' => ['lt30' => 20, '30-34' => 15, '35-39' => 10, '40+' => 4],
        'education' => ['phd' => 18, 'master' => 17, 'bachelor' => 14, 'two-year' => 10, 'secondary' => 5],
        'french' => ['nclc9' => 22, 'nclc7' => 17, 'nclc5' => 8, 'low' => 2, 'none' => 0],
        'english' => ['clb9' => 12, 'clb7' => 9, 'clb5' => 4, 'low' => 1, 'none' => 0],
        'experience' => ['3+' => 18, '1-2' => 12, 'lt1' => 3, 'none' => 0],
        'offer' => ['yes' => 10, 'no' => 0],
    ];
    $waNumber = Site::whatsappNumber();
    $config = [
        'points' => $points,
        'labels' => collect($page['questions'])->map(fn ($q) => $q['options']),
        'levels' => $page['levels'],
        'tips' => $page['tips'],
        'waBase' => $waNumber ? 'https://wa.me/' . $waNumber . '?text=' : null,
        'waTemplate' => $page['whatsapp'],
    ];
@endphp

@section('content')

<x-page-hero :eyebrow="$page['eyebrow']" :title="$page['title']" :lead="$page['lead']" :image="Site::image('canada')"
             :crumbs="[['label' => __('ui.nav.immigration'), 'url' => route('services') . '#immigration'], ['label' => __('ui.nav.eligibility')]]" />

<section class="section" x-data="eligibility(@js($config))">
    <div class="container grid gap-12 lg:grid-cols-12">
        <form class="space-y-5 lg:col-span-7" @submit.prevent="submit()" novalidate>
            @foreach ($page['questions'] as $key => $question)
                <fieldset class="rounded-3xl border border-line bg-white p-6 md:p-7" :class="missing && !answers.{{ str_replace('-', '_', $key) }} ? 'border-red-300' : ''">
                    <legend class="sr-only">{{ $question['label'] }}</legend>
                    <p class="flex gap-3 font-semibold text-ink-900" aria-hidden="true">
                        <span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-ink-900 text-xs font-bold text-white">{{ $loop->iteration }}</span>
                        {{ $question['label'] }}
                    </p>
                    <div class="mt-5 grid gap-2 sm:grid-cols-2">
                        @foreach ($question['options'] as $value => $label)
                            <label class="cursor-pointer">
                                <input type="radio" name="{{ $key }}" value="{{ $value }}" x-model="answers.{{ str_replace('-', '_', $key) }}" class="peer sr-only">
                                <span class="flex h-full items-center gap-3 rounded-2xl border border-line px-4 py-3 text-sm text-ink-700 transition peer-checked:border-ink-900 peer-checked:bg-ink-900 peer-checked:text-white peer-focus-visible:ring-2 peer-focus-visible:ring-accent hover:border-ink-400">
                                    {{ $label }}
                                </span>
                            </label>
                        @endforeach
                    </div>
                </fieldset>
            @endforeach

            <p x-cloak x-show="missing" class="rounded-2xl bg-red-50 p-4 text-sm font-medium text-red-800" role="alert">{{ $page['missing'] }}</p>

            <div class="flex flex-wrap items-center gap-3">
                <button type="submit" class="btn-accent !px-8 !py-4"><x-icon name="target" :size="17" /> {{ $page['submit'] }}</button>
                <button type="button" x-cloak x-show="result" @click="reset()" class="btn-ghost !px-6 !py-4"><x-icon name="rotate" :size="16" /> {{ $page['restart'] }}</button>
            </div>
        </form>

        <aside class="lg:col-span-5">
            <div class="space-y-5 lg:sticky lg:top-28">
                {{-- Résultat --}}
                <div x-cloak x-show="result" x-ref="result" tabindex="-1" class="scroll-mt-28 rounded-3xl bg-ink-900 p-7 text-white outline-none" aria-live="polite">
                    <p class="text-xs font-semibold uppercase tracking-wider text-ink-300">{{ $page['score_label'] }}</p>
                    <div class="mt-2 flex items-end gap-2">
                        <span class="font-display text-6xl font-extrabold text-white" x-text="score"></span>
                        <span class="mb-2 text-lg text-ink-300">/ 100</span>
                    </div>
                    <div class="mt-4 h-2 overflow-hidden rounded-full bg-white/10">
                        <div class="h-full rounded-full bg-accent transition-all duration-700" :style="`width: ${score}%`"></div>
                    </div>
                    <p class="mt-6 font-display text-xl font-bold text-white" x-text="level ? levels[level].title : ''"></p>
                    <p class="mt-2 text-sm leading-relaxed text-ink-200" x-text="level ? levels[level].text : ''"></p>

                    <template x-if="advice.length">
                        <div class="mt-6 border-t border-white/10 pt-5">
                            <p class="text-sm font-semibold text-white">{{ $page['tips_title'] }}</p>
                            <ul class="mt-3 space-y-2.5">
                                <template x-for="tip in advice" :key="tip">
                                    <li class="flex gap-2.5 text-sm leading-relaxed text-ink-200"><span class="mt-2 h-1.5 w-1.5 shrink-0 rounded-full bg-accent"></span><span x-text="tip"></span></li>
                                </template>
                            </ul>
                        </div>
                    </template>

                    <p class="mt-6 text-xs text-ink-300">{{ $page['score_hint'] }}</p>

                    <div class="mt-6 grid gap-2.5">
                        <a :href="whatsappUrl()" target="_blank" rel="noopener" class="btn-whatsapp w-full"><x-icon name="whatsapp" :size="16" /> {{ $page['cta_whatsapp'] }}</a>
                        <a href="{{ route('appointment', ['service' => 'analyse-et-evaluation-du-profil']) }}" class="btn-accent w-full"><x-icon name="calendar" :size="16" /> {{ $page['cta_appointment'] }}</a>
                    </div>
                </div>

                <div class="rounded-3xl border border-line bg-white p-7">
                    <h2 class="text-lg">{{ $page['how_title'] }}</h2>
                    <p class="mt-2 text-sm leading-relaxed text-ink-600">{{ $page['how'] }}</p>
                    <a href="{{ $page['official_url'] }}" target="_blank" rel="noopener" class="link-arrow mt-4">{{ $page['official_tool'] }} <x-icon name="external-link" :size="14" /></a>
                </div>

                <x-notice>{{ $page['disclaimer'] }}</x-notice>
            </div>
        </aside>
    </div>
</section>

@endsection

@push('scripts')
<script>
    document.addEventListener('alpine:init', () => {
        window.Alpine.data('eligibility', (config) => ({
            answers: { age: '', education: '', french: '', english: '', experience: '', offer: '' },
            result: false,
            missing: false,
            score: 0,
            level: null,
            advice: [],
            ...config,

            submit() {
                const a = this.answers;
                if (Object.values(a).some((v) => !v)) {
                    this.missing = true;
                    return;
                }
                this.missing = false;
                this.score = Object.keys(a).reduce((sum, key) => sum + (this.points[key][a[key]] || 0), 0);
                this.level = this.score >= 65 ? 'strong' : (this.score >= 40 ? 'medium' : 'weak');

                const tips = [];
                if (!['nclc9', 'nclc7'].includes(a.french)) tips.push(this.tips.french);
                if (['none', 'low', 'clb5'].includes(a.english)) tips.push(this.tips.english);
                if (['lt1', 'none'].includes(a.experience)) tips.push(this.tips.experience);
                if (['35-39', '40+'].includes(a.age)) tips.push(this.tips.age);
                tips.push(this.tips.education);
                if (a.offer === 'no') tips.push(this.tips.offer);
                this.advice = tips;

                this.result = true;
                this.$nextTick(() => {
                    this.$refs.result.focus({ preventScroll: true });
                    if (window.innerWidth < 1024) this.$refs.result.scrollIntoView({ behavior: 'smooth' });
                });
            },

            reset() {
                Object.keys(this.answers).forEach((k) => (this.answers[k] = ''));
                this.result = false;
                this.missing = false;
                window.scrollTo({ top: 0, behavior: 'smooth' });
            },

            whatsappUrl() {
                if (!this.waBase) return '{{ route('contact') }}';
                const answers = Object.keys(this.answers).map((k) => this.labels[k][this.answers[k]]).join(' ; ');
                const text = this.waTemplate.replace(':answers', answers).replace(':score', this.score);
                return this.waBase + encodeURIComponent(text);
            },
        }));
    });
</script>
@endpush

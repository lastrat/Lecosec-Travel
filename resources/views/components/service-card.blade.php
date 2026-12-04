@props(['slug', 'service', 'image' => false])
<a href="{{ route('service.show', $slug) }}" {{ $attributes->merge(['class' => 'group flex h-full flex-col overflow-hidden rounded-3xl border border-line bg-white transition duration-300 hover:-translate-y-1 hover:border-ink-200 hover:shadow-soft-lg']) }}>
    @if ($image)
        <div class="relative aspect-[16/10] overflow-hidden bg-ink-100">
            <img src="{{ Site::image('services.' . $slug) }}" alt="" loading="lazy" decoding="async" class="absolute inset-0 h-full w-full object-cover transition duration-500 group-hover:scale-[1.03]">
        </div>
    @endif
    <div class="flex flex-1 flex-col p-6 md:p-7">
        <span class="flex h-12 w-12 items-center justify-center rounded-2xl bg-ink-50 text-ink-900 transition-colors group-hover:bg-accent group-hover:text-white">
            <x-icon :name="$service['icon'] ?? 'arrow-right'" :size="22" />
        </span>
        <h3 class="mt-5 text-lg leading-snug">{{ $service['title'] }}</h3>
        <p class="mt-2 flex-1 text-sm leading-relaxed text-ink-500">{{ $service['short'] }}</p>
        <span class="mt-5 inline-flex items-center gap-1.5 text-sm font-semibold text-ink-900 group-hover:text-accent">
            {{ __('ui.cta.learn_more') }} <x-icon name="arrow-right" :size="15" class="transition-transform group-hover:translate-x-0.5" />
        </span>
    </div>
</a>

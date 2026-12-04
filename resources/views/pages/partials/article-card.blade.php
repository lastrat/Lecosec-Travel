{{-- Carte article : $post (App\Models\Post) --}}
<article class="group flex h-full flex-col overflow-hidden rounded-3xl border border-line bg-white transition duration-300 hover:-translate-y-1 hover:shadow-soft-lg">
    <a href="{{ route('blog.show', $post) }}" class="relative block aspect-[16/10] overflow-hidden bg-ink-100" tabindex="-1" aria-hidden="true">
        @if ($post->imageUrl())
            <img src="{{ $post->imageUrl() }}" alt="" loading="lazy" decoding="async" class="absolute inset-0 h-full w-full object-cover transition duration-500 group-hover:scale-[1.03]">
        @else
            <span class="absolute inset-0 flex items-center justify-center text-ink-300"><x-icon name="book-open" :size="40" /></span>
        @endif
    </a>
    <div class="flex flex-1 flex-col p-6">
        <p class="text-xs font-semibold uppercase tracking-[0.14em] text-accent">
            @if ($post->t('category')) {{ $post->t('category') }} <span class="text-ink-300">·</span> @endif
            <time datetime="{{ $post->published_at->toDateString() }}" class="font-medium text-ink-400">{{ $post->published_at->locale(app()->getLocale())->isoFormat('LL') }}</time>
        </p>
        <h3 class="mt-3 text-lg leading-snug"><a href="{{ route('blog.show', $post) }}" class="hover:text-accent">{{ $post->t('title') }}</a></h3>
        <p class="mt-2 flex-1 text-sm leading-relaxed text-ink-500">{{ $post->t('excerpt') }}</p>
        <a href="{{ route('blog.show', $post) }}" class="link-arrow mt-5">{{ __('ui.cta.read_article') }} <x-icon name="arrow-right" :size="15" /></a>
    </div>
</article>

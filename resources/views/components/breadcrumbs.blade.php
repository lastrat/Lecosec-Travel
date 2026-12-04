@props(['items' => [], 'light' => false])
{{-- $items : [['label' => '…', 'url' => '…'], …] ; le dernier élément est la page courante --}}
<nav aria-label="{{ __('ui.breadcrumb') }}" {{ $attributes }}>
    <ol @class(['flex flex-wrap items-center gap-x-2 gap-y-1 text-sm', 'text-white/70' => $light, 'text-ink-500' => !$light])>
        <li><a href="{{ route('home') }}" @class(['hover:text-white' => $light, 'hover:text-ink-900' => !$light])>{{ __('ui.home') }}</a></li>
        @foreach ($items as $item)
            <li aria-hidden="true">/</li>
            <li>
                @if (!$loop->last && !empty($item['url']))
                    <a href="{{ $item['url'] }}" @class(['hover:text-white' => $light, 'hover:text-ink-900' => !$light])>{{ $item['label'] }}</a>
                @else
                    <span aria-current="page" @class(['text-white' => $light, 'text-ink-900' => !$light])>{{ $item['label'] }}</span>
                @endif
            </li>
        @endforeach
    </ol>
</nav>

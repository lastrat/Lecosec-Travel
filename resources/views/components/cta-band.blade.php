@props(['title' => null, 'lead' => null, 'whatsapp' => null])
{{-- Bandeau de contact : formulaire + WhatsApp --}}
<section class="bg-ink-900 text-white">
    <div class="container grid gap-10 py-20 md:py-24 lg:grid-cols-12 lg:items-end">
        <div class="lg:col-span-7">
            <h2 class="text-display-lg text-balance text-white">{{ $title ?? __('content.home.contact_title') }}</h2>
            <p class="mt-5 max-w-xl text-lg leading-relaxed text-ink-300">{{ $lead ?? __('content.home.contact_lead') }}</p>
        </div>
        <div class="flex flex-col gap-3 sm:flex-row lg:col-span-5 lg:justify-end">
            <a href="{{ Site::whatsapp($whatsapp) }}" target="_blank" rel="noopener" class="btn-whatsapp !px-7 !py-4">
                <x-icon name="whatsapp" :size="18" /> {{ __('ui.cta.whatsapp') }}
            </a>
            <a href="{{ route('appointment') }}" class="btn-accent !px-7 !py-4">
                <x-icon name="calendar" :size="16" /> {{ __('ui.cta.appointment') }}
            </a>
        </div>
    </div>
</section>

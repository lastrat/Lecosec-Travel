{{-- Bouton WhatsApp flottant, discret (bas à gauche pour ne pas gêner le chatbot) --}}
<a href="{{ Site::whatsapp() }}" target="_blank" rel="noopener"
   class="group fixed bottom-5 left-5 z-40 flex h-12 items-center gap-2 rounded-full bg-whatsapp pl-3.5 pr-3.5 text-white shadow-soft-lg transition-all duration-200 hover:pr-5 sm:bottom-6 sm:left-6"
   aria-label="{{ __('ui.whatsapp.float') }}">
    <x-icon name="whatsapp" :size="21" />
    <span class="max-w-0 overflow-hidden whitespace-nowrap text-sm font-medium transition-all duration-200 group-hover:max-w-[12rem] group-focus-visible:max-w-[12rem]">{{ __('ui.whatsapp.float') }}</span>
</a>

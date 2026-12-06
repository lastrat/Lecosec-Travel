import './bootstrap';
import Alpine from 'alpinejs';
import chatbot from './chatbot';
import initReveal from './reveal';

Alpine.data('chatbot', chatbot);

window.Alpine = Alpine;
Alpine.start();

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initReveal);
} else {
    initReveal();
}

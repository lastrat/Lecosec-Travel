import './bootstrap';
import Alpine from 'alpinejs';
import chatbot from './chatbot';

Alpine.data('chatbot', chatbot);

window.Alpine = Alpine;
Alpine.start();

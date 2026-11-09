import Alpine from 'alpinejs';
import collapse from '@alpinejs/collapse';
import { initSpotlight } from './modules/spotlight';
import { initRevealAndWorkflow } from './modules/reveal';
import { registerNavigationAndForm } from './modules/navigation';
import { initPreloader } from './modules/preloader';

initPreloader();

Alpine.plugin(collapse);
registerNavigationAndForm(Alpine);

window.Alpine = Alpine;
Alpine.start();

const bootEnhancements = () => {
    initSpotlight();
    initRevealAndWorkflow();
};

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', bootEnhancements);
} else {
    bootEnhancements();
}

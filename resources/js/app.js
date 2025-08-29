import './bootstrap';

import Alpine from 'alpinejs';

window.Alpine = Alpine;

Alpine.start();

const hideElement = (element) => {
    element.classList.toggle('hidden');
}

window.hideElement = hideElement;
import 'flowbite';
import mask from '@alpinejs/mask'
import Alpine from 'alpinejs';

import.meta.glob([
    '../images/**',
])

Alpine.plugin(mask);
window.Alpine = Alpine;

Alpine.start();

const selectElements = document.querySelectorAll('.status-form #status_id');
for (let elem of selectElements) {
    elem.addEventListener('change', function() {
        this.form.submit();
    });
}
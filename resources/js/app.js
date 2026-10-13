

import Alpine from 'alpinejs';

window.Alpine = Alpine;

Alpine.start();
// Editor artikel (Quill) hanya dimuat di halaman yang punya #editor
if (document.getElementById('editor')) {
    import('./artikel-editor');
}

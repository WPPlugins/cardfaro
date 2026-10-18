'use strict';
document.querySelectorAll('.cardfaro-media-choose').forEach(button => {
    button.addEventListener('click', () => {
        const field = button.dataset.field;
        const picker = wp.media({multiple: false, library: {type: 'image'}});
        picker.on('select', () => {
            const image = picker.state().get('selection').first().toJSON();
            document.getElementById('cardfaro-' + field).value = String(image.id);
            document.querySelector('[data-cardfaro-media-status="' + field + '"]').textContent = image.title || image.filename;
        });
        picker.open();
    });
});
document.querySelectorAll('.cardfaro-media-clear').forEach(button => {
    button.addEventListener('click', () => {
        document.getElementById('cardfaro-' + button.dataset.field).value = '0';
        document.querySelector('[data-cardfaro-media-status="' + button.dataset.field + '"]').textContent = '—';
    });
});

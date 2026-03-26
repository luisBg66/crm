// CRM app.js — confirmaciones y pequeñas utilidades

document.addEventListener('DOMContentLoaded', () => {

    // Confirmación en botones/forms de eliminar
    document.querySelectorAll('[data-confirm]').forEach(el => {
        el.addEventListener('click', e => {
            if (!confirm(el.dataset.confirm || '¿Confirmas esta acción?')) {
                e.preventDefault();
            }
        });
    });

    // Auto-ocultar flash messages después de 4s
    document.querySelectorAll('.flash').forEach(el => {
        setTimeout(() => {
            el.style.transition = 'opacity 0.4s';
            el.style.opacity = '0';
            setTimeout(() => el.remove(), 400);
        }, 4000);
    });
});

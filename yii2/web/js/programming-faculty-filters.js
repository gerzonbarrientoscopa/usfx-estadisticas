'use strict';

document.addEventListener('change', (event) => {
    const field = event.target;
    if (!(field instanceof HTMLSelectElement) || !field.matches('[data-submit-on-change]')) {
        return;
    }

    const form = field.form;
    if (!form || !form.matches('[data-programming-filters]')) {
        return;
    }

    if (typeof form.requestSubmit === 'function') {
        form.requestSubmit();
    } else {
        form.submit();
    }
});

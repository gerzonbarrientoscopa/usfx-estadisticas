'use strict';

document.addEventListener('change', (event) => {
    const control = event.target;
    if (!(control instanceof HTMLElement) || !control.dataset.admissionsFilter) {
        return;
    }

    const form = control.form;
    if (!form || !form.matches('[data-admissions-filters]')) {
        return;
    }

    if (control.dataset.admissionsFilter === 'career') {
        const year = form.querySelector('[name="gestion"]');
        if (year) {
            year.value = '';
        }
    } else if (control.dataset.admissionsFilter === 'year') {
        const type = form.querySelector('[name="tipoCurso"]');
        if (type) {
            type.value = '';
        }
    }

    if (typeof form.requestSubmit === 'function') {
        form.requestSubmit();
    } else {
        form.submit();
    }
});

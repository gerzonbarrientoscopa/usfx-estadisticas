'use strict';

document.addEventListener('change', (event) => {
    const select = event.target;
    if (!(select instanceof HTMLSelectElement) || !select.dataset.courseReportFilter) {
        return;
    }

    const form = select.form;
    if (!form || !form.matches('[data-course-report-filters]')) {
        return;
    }

    if (select.dataset.courseReportFilter === 'career') {
        form.querySelector('[name="gestionacademica"]').value = '';
        form.querySelector('[name="codigomodalidadcurso"]').value = '';
    } else if (select.dataset.courseReportFilter === 'year') {
        form.querySelector('[name="codigomodalidadcurso"]').value = '';
    }

    if (typeof form.requestSubmit === 'function') {
        form.requestSubmit();
    } else {
        form.submit();
    }
});

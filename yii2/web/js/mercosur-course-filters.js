'use strict';

document.addEventListener('change', (event) => {
    const select = event.target;
    if (!(select instanceof HTMLSelectElement) || !select.dataset.mercosurCourseFilter) {
        return;
    }

    const form = select.form;
    if (!form || !form.matches('[data-mercosur-course-filters]')) {
        return;
    }

    if (select.dataset.mercosurCourseFilter === 'career') {
        form.querySelector('[name="codigoModalidadCurso"]').value = '';
        form.querySelector('[name="gestionAcademica"]').value = '';
    } else if (select.dataset.mercosurCourseFilter === 'modality') {
        form.querySelector('[name="gestionAcademica"]').value = '';
    }

    if (typeof form.requestSubmit === 'function') {
        form.requestSubmit();
    } else {
        form.submit();
    }
});

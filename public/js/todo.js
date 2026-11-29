document.addEventListener('DOMContentLoaded', () => {
    document.querySelectorAll('[data-task-item]').forEach((item) => {
        const viewEl = item.querySelector('[data-task-view]');
        const editForm = item.querySelector('[data-task-edit-form]');
        const editInput = item.querySelector('[data-task-edit-input]');
        const editBtn = item.querySelector('[data-task-edit]');
        const cancelBtn = item.querySelector('[data-task-cancel]');
        const originalValue = editInput ? editInput.value : '';

        if (editBtn && viewEl && editForm && editInput) {
            editBtn.addEventListener('click', () => {
                viewEl.classList.add('is-hidden');
                editForm.classList.remove('is-hidden');
                editInput.focus();
                editInput.setSelectionRange(editInput.value.length, editInput.value.length);
            });
        }

        if (cancelBtn && viewEl && editForm && editInput) {
            cancelBtn.addEventListener('click', () => {
                editInput.value = originalValue;
                editForm.classList.add('is-hidden');
                viewEl.classList.remove('is-hidden');
            });
        }
    });
});
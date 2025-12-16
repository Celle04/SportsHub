// public/js/events.js

document.addEventListener('DOMContentLoaded', () => {
    // Confirm delete (for index page)
    document.querySelectorAll('form').forEach(form => {
        const submitButton = form.querySelector('button[type="submit"]');
        if (submitButton && submitButton.textContent.includes('Delete')) {
            form.addEventListener('submit', e => {
                if (!confirm('Are you sure you want to delete this event?')) {
                    e.preventDefault();
                }
            });
        }
    });

    // Example: add confirmation for save button in create/edit pages
    const saveButton = document.querySelector('button[type="submit"]');
    if (saveButton && saveButton.textContent.includes('Save')) {
        saveButton.addEventListener('click', e => {
            // Optional: you can add extra validation or confirmation here
            // e.g., confirm('Are you sure you want to save this event?');
        });
    }

    // Future behaviors:
    // - Dynamic search/filter for events
    // - Modal add/edit forms
    // - Auto-format date/time fields
});

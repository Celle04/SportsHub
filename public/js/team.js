// teams.js

document.addEventListener('DOMContentLoaded', () => {
    const imageInput = document.querySelector('input[name="image"]');
    if (!imageInput) return;

    // Create a preview element
    const preview = document.createElement('img');
    preview.classList.add('h-20', 'w-20', 'mt-2', 'object-cover', 'rounded-lg');
    imageInput.parentNode.appendChild(preview);

    // Hide preview if no initial image
    preview.style.display = 'none';

    imageInput.addEventListener('change', (event) => {
        const file = event.target.files[0];
        if (!file) {
            preview.style.display = 'none';
            return;
        }

        const reader = new FileReader();
        reader.onload = (e) => {
            preview.src = e.target.result;
            preview.style.display = 'block';
        };
        reader.readAsDataURL(file);
    });
});

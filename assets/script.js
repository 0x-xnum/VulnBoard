'use strict';

document.addEventListener('DOMContentLoaded', () => {
    const output = document.getElementById('secured-greeting-output');
    if (!output) {
        return;
    }

    const params = new URLSearchParams(window.location.search);
    const userName = params.get('name');

    if (userName) {
        // Safe sink: textContent treats input strictly as text, never HTML
        output.textContent = 'Hello, ' + userName;
    }
});

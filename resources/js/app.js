import 'bootstrap';
import hljs from 'highlight.js';

// Auto syntax highlight semua elemen <code>
document.addEventListener('DOMContentLoaded', () => {
    document.querySelectorAll('pre code').forEach((el) => {
        hljs.highlightElement(el);
    });
});
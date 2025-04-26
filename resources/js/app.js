import './bootstrap';
import { initAnimations, initCursorTrail } from './animation.js';
import { splitText } from './splitText.js';
import { initThemeToggle } from './themeToggle.js';

window.addEventListener("DOMContentLoaded", () => {
    initAnimations();
    splitText("nome", 0);
    splitText("cargo", 1);
    initThemeToggle();
    initCursorTrail();
});

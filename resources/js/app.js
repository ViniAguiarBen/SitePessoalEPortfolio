import './bootstrap';
import { initAnimations, initCursorTrail, initStarsBackground} from './animation.js';
import { splitText } from './splitText.js';
import { initThemeToggle } from './themeToggle.js';
import './languageToggle.js';
import { initMiniGame } from './miniGame.js';

window.addEventListener("DOMContentLoaded", () => {
    initStarsBackground();
    initAnimations();
    splitText("nome", 0);
    splitText("cargo", 1);
    initThemeToggle();
    initCursorTrail();
    initMiniGame('mini-game');
});

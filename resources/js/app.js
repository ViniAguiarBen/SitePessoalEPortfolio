import './bootstrap';
import { animate, inView, hover, stagger } from "motion";

function initAnimations() {
    animate(".motion-logo", { opacity: [0, 1], y: [-30, 0] }, {
        duration: 0.6,
        easing: "ease-out",
    });

    animate("h2[data-motion='transition:fade']", { opacity: [0, 1], y: [-50, 0] }, { duration: 1 });

    const cards = document.querySelectorAll(".motion-card");
    cards.forEach((el, i) => {
        inView(el, () => {
            animate(el, { opacity: [0, 1], y: [30, 0] }, {
                delay: i * 0.2,
                duration: 0.6,
                easing: "ease-out"
            });
        });
    });

    hover("p, h1, h2, h3, h4, h5, h6, .social-icon, .photo, .motion-logo", (element) => {
        animate(element, { scale: 1.05 });
        return () => animate(element, { scale: 1 });
    });
}

function splitText(id, startDelay = 0) {
    const element = document.getElementById(id);
    if (!element) return;

    const text = element.textContent.trim();
    element.innerHTML = "";

    [...text].forEach((char) => {
        const span = document.createElement("span");
        span.textContent = char === " " ? "\u00A0" : char;
        span.style.display = "inline-block";
        span.style.opacity = 0;
        element.appendChild(span);
    });

    animate(
        element.querySelectorAll("span"),
        { opacity: [0, 1], y: [20, 0] },
        {
            delay: stagger(0.05, { start: startDelay }),
            duration: 0.4,
            easing: "ease-out"
        }
    );
}

window.addEventListener("DOMContentLoaded", () => {
    initAnimations();
    splitText("nome", 0);
    splitText("cargo", 1);

    const toggleButton = document.getElementById('toggle-theme');
    const body = document.getElementById('main-body');
    const themeIcon = document.getElementById('theme-icon');

    const icons = {
        dark: `
        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-6 h-6">
            <path stroke-linecap="round" stroke-linejoin="round" d="M12 3v2.25m6.364.386-1.591 1.591M21 12h-2.25m-.386 6.364-1.591-1.591M12 18.75V21m-4.773-4.227-1.591 1.591M5.25 12H3m4.227-4.773L5.636 5.636M15.75 12a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0Z" />
        </svg>
    `,
        light: `
        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-6 h-6">
            <path stroke-linecap="round" stroke-linejoin="round" d="M21.752 15.002A9.72 9.72 0 0 1 18 15.75c-5.385 0-9.75-4.365-9.75-9.75 0-1.33.266-2.597.748-3.752A9.753 9.753 0 0 0 3 11.25C3 16.635 7.365 21 12.75 21a9.753 9.753 0 0 0 9.002-5.998Z" />
        </svg>
    `
    };

    function updateThemeIcon() {
        if (body.classList.contains('dark')) {
            themeIcon.innerHTML = icons.dark;
        } else {
            themeIcon.innerHTML = icons.light;
        }
    }

    toggleButton.addEventListener('click', () => {
        body.classList.toggle('dark');

        if (body.classList.contains('dark')) {
            localStorage.setItem('theme', 'dark');
        } else {
            localStorage.setItem('theme', 'light');
        }

        updateThemeIcon();
    });
// Carrega ícone correto baseado na preferência salva
    if (localStorage.getItem('theme') === 'dark') {
        body.classList.add('dark');
    }
    updateThemeIcon();

});

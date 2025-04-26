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

    toggleButton.addEventListener('click', () => {
        body.classList.toggle('dark');

        // Armazenar a preferência do usuário no navegador
        if (body.classList.contains('dark')) {
            localStorage.setItem('theme', 'dark');
        } else {
            localStorage.setItem('theme', 'light');
        }
    });

// Se o usuário já tiver uma preferência salva
    if (localStorage.getItem('theme') === 'dark') {
        body.classList.add('dark');
    }

});

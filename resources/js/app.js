import './bootstrap';
import { animate, inView, hover, stagger } from "motion";

// Anima o título principal ao carregar
animate("h2[data-motion='transition:fade']", { opacity: [0, 1], y: [-50, 0] }, { duration: 1 });

// Anima os três blocos principais com delay em cascata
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

// Loop suave nos quadradinhos
const icons = document.querySelectorAll(".social-icon");
icons.forEach((icon, i) => {
    animate(
        icon,
        { scale: [1, 1.1, 1] },
        {
            duration: 1.6,
            delay: i * 0.2,
            repeat: Infinity,
            easing: "ease-in-out"
        }
    );
});
hover(".photo", (element) => {
    animate(element, { scale: 1.1 })

    return () => animate(element, { scale: 1 })
});
hover("p, h1, h2, h3, h4, h5, h6", (element) => {
    animate(element, { scale: 1.05 });

    return () => animate(element, { scale: 1 });
});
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
    splitText("nome", 0);     // começa imediatamente
    splitText("cargo", 1);  // espera mais tempo para começar
});

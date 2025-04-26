import { animate, stagger } from "motion";

export function splitText(id, startDelay = 0) {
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

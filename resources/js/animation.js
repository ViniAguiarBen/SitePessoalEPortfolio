// File: animations.js

import { animate, inView, hover } from "motion";

const SELECTORS = {
    motionLogo: ".motion-logo",
    motionCard: ".motion-card",
    motionFadeHeading: "h2[data-motion='transition:fade']",
    hoverTargets: "p, h1, h2, h3, h4, h5, h6, .social-icon, .photo, .motion-logo",
    trailsContainer: "#cursor-trails",
    starsContainer: "#stars-container"
};

const CONFIG = {
    numTrails: 12,
    trailInitialOpacity: 0.5,
    numStars: 50,
    starMoveFactor: 30
};

export function initAnimations() {
    if (!document.querySelector(SELECTORS.motionLogo)) return;

    animate(SELECTORS.motionLogo, {
        opacity: [0, 1],
        transform: ["translateY(-200px)", "translateY(0px)"]
    }, {
        duration: 1.05,
        easing: "ease-out",
    });

    animate(SELECTORS.motionFadeHeading, { opacity: [0, 1], y: [-50, 0] }, { duration: 1 });

    const cards = document.querySelectorAll(SELECTORS.motionCard);
    cards.forEach((el, i) => {
        inView(el, () => {
            animate(el, { opacity: [0, 1], y: [30, 0] }, {
                delay: i * 0.2,
                duration: 0.6,
                easing: "ease-out"
            });
        });
    });

    hover(SELECTORS.hoverTargets, (element) => {
        animate(element, { scale: 1.05 });
        return () => animate(element, { scale: 1 });
    });
}

export function initCursorTrail() {
    const trailsContainer = document.querySelector(SELECTORS.trailsContainer);
    if (!trailsContainer) return;

    const trails = [];
    let mouseMoved = false;

    for (let i = 0; i < CONFIG.numTrails; i++) {
        const el = document.createElement('div');
        el.className = 'trail bg-black dark:bg-white rounded-full opacity-0 w-4 h-4 absolute top-0 left-0 transform -translate-x-1/2 -translate-y-1/2 transition-opacity duration-300';
        trailsContainer.appendChild(el);
        trails.push({
            el,
            x: window.innerWidth / 2,
            y: window.innerHeight / 2
        });
    }

    let mouseX = window.innerWidth / 2;
    let mouseY = window.innerHeight / 2;

    const mouseMoveHandler = (e) => {
        mouseX = e.clientX;
        mouseY = e.clientY;

        if (!mouseMoved) {
            trails.forEach(trail => {
                trail.el.style.opacity = CONFIG.trailInitialOpacity.toString();
            });
            mouseMoved = true;
        }
    };

    window.addEventListener('mousemove', mouseMoveHandler);

    function animateTrails() {
        let prevX = mouseX;
        let prevY = mouseY;

        trails.forEach((trail, index) => {
            trail.x += (prevX - trail.x) * 0.4;
            trail.y += (prevY - trail.y) * 0.4;

            trail.el.style.transform = `translate3d(${trail.x}px, ${trail.y}px, 0) scale(${(CONFIG.numTrails - index) / CONFIG.numTrails})`;

            prevX = trail.x;
            prevY = trail.y;
        });

        requestAnimationFrame(animateTrails);
    }

    animateTrails();

    // Return a destroy function
    return () => {
        window.removeEventListener('mousemove', mouseMoveHandler);
    };
}

export function initStarsBackground() {
    const container = document.querySelector(SELECTORS.starsContainer);
    if (!container) return;

    const stars = [];

    for (let i = 0; i < CONFIG.numStars; i++) {
        const star = document.createElement('div');
        const size = Math.random() * 2 + 1;

        star.style.width = `${size}px`;
        star.style.height = `${size}px`;
        star.style.top = `${Math.random() * 100}%`;
        star.style.left = `${Math.random() * 100}%`;

        star.className = 'absolute bg-black dark:bg-white rounded-full opacity-70';
        container.appendChild(star);

        stars.push({ el: star, x: parseFloat(star.style.left), y: parseFloat(star.style.top) });
    }

    const mouseMoveHandler = (e) => {
        const percentX = e.clientX / window.innerWidth - 0.5;
        const percentY = e.clientY / window.innerHeight - 0.5;

        stars.forEach((star, index) => {
            const moveX = percentX * (index / CONFIG.numStars) * CONFIG.starMoveFactor;
            const moveY = percentY * (index / CONFIG.numStars) * CONFIG.starMoveFactor;

            star.el.style.transform = `translate(${moveX}px, ${moveY}px)`;
        });
    };

    window.addEventListener('mousemove', mouseMoveHandler);

    // Return a destroy function
    return () => {
        window.removeEventListener('mousemove', mouseMoveHandler);
    };
}

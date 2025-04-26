import { animate, inView, hover } from "motion";

export function initAnimations() {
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
export function initCursorTrail() {
    const trailsContainer = document.getElementById('cursor-trails');

    const NUM_TRAILS = 12; // quantidade de bolinhas
    const trails = [];

    for (let i = 0; i < NUM_TRAILS; i++) {
        const el = document.createElement('div');
        el.className = 'trail bg-black dark:bg-white rounded-full opacity-50 w-4 h-4 absolute top-0 left-0 transform -translate-x-1/2 -translate-y-1/2';
        trailsContainer.appendChild(el);
        trails.push({
            el,
            x: window.innerWidth / 2,
            y: window.innerHeight / 2
        });
    }

    let mouseX = window.innerWidth / 2;
    let mouseY = window.innerHeight / 2;

    window.addEventListener('mousemove', (e) => {
        mouseX = e.clientX;
        mouseY = e.clientY;
    });

    function animateTrails() {
        let prevX = mouseX;
        let prevY = mouseY;

        trails.forEach((trail, index) => {
            trail.x += (prevX - trail.x) * 0.4;
            trail.y += (prevY - trail.y) * 0.4;

            trail.el.style.transform = `translate3d(${trail.x}px, ${trail.y}px, 0) scale(${(NUM_TRAILS - index) / NUM_TRAILS})`;

            prevX = trail.x;
            prevY = trail.y;
        });

        requestAnimationFrame(animateTrails);
    }

    animateTrails();
}

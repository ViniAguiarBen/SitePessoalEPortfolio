import { animate, inView, hover } from "motion";

export function initAnimations() {
    animate(".motion-logo", {
        opacity: [0, 1],
        transform: ["translateY(-200px)", "translateY(0px)"]
    }, {
        duration: 1.05,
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

    const NUM_TRAILS = 12;
    const trails = [];

    let mouseMoved = false; // NOVO: controla se o mouse já foi mexido

    for (let i = 0; i < NUM_TRAILS; i++) {
        const el = document.createElement('div');
        el.className = 'trail bg-black dark:bg-white rounded-full opacity-0 w-4 h-4 absolute top-0 left-0 transform -translate-x-1/2 -translate-y-1/2 transition-opacity duration-300'; // opacity inicial 0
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

        if (!mouseMoved) {
            // Primeira vez que o mouse mexeu, mostrar as bolinhas
            trails.forEach(trail => {
                trail.el.style.opacity = '0.5';
            });
            mouseMoved = true;
        }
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
export function initStarsBackground() {
    const container = document.getElementById('stars-container');
    const NUM_STARS = 50;
    const stars = [];

    for (let i = 0; i < NUM_STARS; i++) {
        const star = document.createElement('div');
        const size = Math.random() * 2 + 1; // tamanho entre 1px e 3px

        star.style.width = `${size}px`;
        star.style.height = `${size}px`;
        star.style.top = `${Math.random() * 100}%`;
        star.style.left = `${Math.random() * 100}%`;

        star.className = 'absolute bg-black dark:bg-white rounded-full opacity-70';
        container.appendChild(star);

        stars.push({ el: star, x: parseFloat(star.style.left), y: parseFloat(star.style.top) });
    }

    window.addEventListener('mousemove', (e) => {
        const percentX = e.clientX / window.innerWidth - 0.5; // -0.5 até 0.5
        const percentY = e.clientY / window.innerHeight - 0.5;

        stars.forEach((star, index) => {
            const moveX = percentX * (index / NUM_STARS) * 30; // movimento sutil
            const moveY = percentY * (index / NUM_STARS) * 30;

            star.el.style.transform = `translate(${moveX}px, ${moveY}px)`;
        });
    });
}

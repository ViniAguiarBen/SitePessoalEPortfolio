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


document.addEventListener("DOMContentLoaded", () => {
    // Typing animation
    const typingElement = document.getElementById("typing");

    if (typingElement) {
        const roles = [
            "Software Developer",
            "Python Developer",
            "Web Developer",
            "Problem Solver"
        ];

        let roleIndex = 0;
        let charIndex = 0;
        let deleting = false;

        function typeEffect() {
            const currentRole = roles[roleIndex];

            if (deleting) {
                charIndex--;
            } else {
                charIndex++;
            }

            typingElement.textContent = currentRole.substring(0, charIndex);

            let delay = deleting ? 60 : 100;

            if (!deleting && charIndex === currentRole.length) {
                deleting = true;
                delay = 1200;
            } else if (deleting && charIndex === 0) {
                deleting = false;
                roleIndex = (roleIndex + 1) % roles.length;
                delay = 400;
            }

            setTimeout(typeEffect, delay);
        }

        typeEffect();
    }
});
// Scroll reveal animation
const revealElements = document.querySelectorAll(
    ".section, .project-card, .skill-card, .info-card"
);

const observer = new IntersectionObserver((entries, observer) => {
    entries.forEach(entry => {
        if (entry.isIntersecting) {
            entry.target.classList.add("visible");
            observer.unobserve(entry.target);
        }
    });
}, {
    threshold: 0.15
});

revealElements.forEach(element => {
    element.classList.add("reveal");
    observer.observe(element);


    // Animated skill indicators
    const skillBars = document.querySelectorAll(".skill-progress");

    const skillObserver = new IntersectionObserver((entries, observer) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                const bar = entry.target;
                const width = bar.dataset.width;

                if (width) {
                    bar.style.width = width;
                }

                observer.unobserve(bar);
            }
        });
    }, {
        threshold: 0.1
    });

    skillBars.forEach(bar => {
        skillObserver.observe(bar);
    });


});

document.addEventListener('DOMContentLoaded', () => {
    // Intersection Observer for Scroll-Triggered Animations
    const revealCallback = (entries, observer) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('active');
                // Once animated, we don't need to observe it anymore
                observer.unobserve(entry.target);
            }
        });
    };

    const revealOptions = {
        threshold: 0.1,
        rootMargin: '0px 0px -20px 0px'
    };


    const observer = new IntersectionObserver(revealCallback, revealOptions);

    // Target all elements with the 'reveal' class
    const revealElements = document.querySelectorAll('.reveal');
    revealElements.forEach(el => observer.observe(el));

    // Handle Hero animation immediately if it's already in view
    const hero = document.querySelector('.hero-reveal');
    if (hero) {
        setTimeout(() => {
            hero.classList.add('active');
        }, 100);
    }
});

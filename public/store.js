document.addEventListener('DOMContentLoaded', () => {
    const revealItems = document.querySelectorAll('[data-reveal]');
    if ('IntersectionObserver' in window && !window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
        const observer = new IntersectionObserver((entries, instance) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('is-visible');
                    instance.unobserve(entry.target);
                }
            });
        }, { threshold: 0.08, rootMargin: '0px 0px 35px 0px' });
        revealItems.forEach(item => observer.observe(item));
    }
    const carousel = document.querySelector('[data-carousel]');
    if (!carousel) return;
    const track = carousel.querySelector('[data-carousel-track]');
    const slides = [...carousel.querySelectorAll('[data-carousel-slide]')];
    const dots = [...carousel.querySelectorAll('[data-carousel-dot]')];
    const activate = index => dots.forEach((dot, i) => {
        if (i === index) dot.setAttribute('aria-current', 'true');
        else dot.removeAttribute('aria-current');
    });
    dots.forEach((dot, index) => dot.addEventListener('click', () => {
        const target = slides[index];
        if (!target) return;
        track.scrollTo({ left: target.getBoundingClientRect().left - track.getBoundingClientRect().left + track.scrollLeft, behavior: window.matchMedia('(prefers-reduced-motion: reduce)').matches ? 'auto' : 'smooth' });
        activate(index);
    }));
    let ticking = false;
    track.addEventListener('scroll', () => {
        if (ticking) return;
        ticking = true;
        requestAnimationFrame(() => {
            const current = slides.reduce((closest, slide, i) => Math.abs(slide.getBoundingClientRect().left - track.getBoundingClientRect().left) < Math.abs(slides[closest].getBoundingClientRect().left - track.getBoundingClientRect().left) ? i : closest, 0);
            activate(current);
            ticking = false;
        });
    }, { passive: true });
});

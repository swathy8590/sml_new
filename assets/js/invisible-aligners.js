// FAQ accordion functionality

(function () {
    const wrapper = document.querySelector('.faq-wrapper');
    if (!wrapper) return;

    const items = Array.from(wrapper.querySelectorAll('.faq-item'));
    items.forEach((item, idx) => {
        const btn = item.querySelector('.faq-question');
        const panel = item.querySelector('.faq-answer');

        // setup accessible collapsed state
        if (!item.classList.contains('active')) {
            panel.style.maxHeight = '0px';
            btn.setAttribute('aria-expanded', 'false');
        } else {
            panel.style.maxHeight = panel.scrollHeight + 'px';
            btn.setAttribute('aria-expanded', 'true');
            const toggle = btn.querySelector('.faq-toggle');
            if (toggle) toggle.textContent = '−';
        }

        btn.addEventListener('click', () => {
            const opened = item.classList.contains('active');
            // close all
            items.forEach(it => {
                it.classList.remove('active');
                const p = it.querySelector('.faq-answer');
                const b = it.querySelector('.faq-question');
                if (p) p.style.maxHeight = '0px';
                if (b) b.setAttribute('aria-expanded', 'false');
                const t = b.querySelector('.faq-toggle'); if (t) t.textContent = '+';
            });

            // open selected if it was closed
            if (!opened) {
                item.classList.add('active');
                panel.style.maxHeight = panel.scrollHeight + 'px';
                btn.setAttribute('aria-expanded', 'true');
                const toggle = btn.querySelector('.faq-toggle');
                if (toggle) toggle.textContent = '−';
                // smooth scroll to item on small screens
                if (window.innerWidth < 800) {
                    item.scrollIntoView({ behavior: 'smooth', block: 'center' });
                }
            }
        });
    });

    // on resize recompute open panel heights
    window.addEventListener('resize', () => {
        items.forEach(it => {
            const p = it.querySelector('.faq-answer');
            if (it.classList.contains('active')) p.style.maxHeight = p.scrollHeight + 'px';
        });
    });
})();

// scroll helpers
function scrollToContent() {
    const el = document.getElementById('main-content');
    if (el) el.scrollIntoView({ behavior: 'smooth' });
}
function scrollToSection(id) {
    const el = document.getElementById(id);
    if (el) el.scrollIntoView({ behavior: 'smooth' });
}

// reveal on scroll with staggered delays
document.addEventListener('DOMContentLoaded', function () {
    // apply simple stagger per section
    document.querySelectorAll('section, .container, .row').forEach(container => {
        const items = Array.from(container.querySelectorAll('.fade-in-element'));
        items.forEach((el, i) => el.style.setProperty('--delay', `${i * 90}ms`));
    });

    const io = new IntersectionObserver((entries, obs) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('fade-in-visible');
                obs.unobserve(entry.target);
            }
        });
    }, { threshold: 0.12 });

    document.querySelectorAll('.fade-in-element').forEach(el => io.observe(el));
});

// carousel.js

let currentSlide = 0;
const slides = document.querySelectorAll('.carousel-slide');
const totalSlides = slides.length;
const slidesPerView = 2; // show 2 images at a time
const track = document.querySelector('.carousel-track');

function updateCarousel() {
    const slideWidth = 100 / slidesPerView;
    track.style.transform = `translateX(-${currentSlide * slideWidth}%)`;
}

function moveCarousel(direction) {
    currentSlide += direction;

    // loop slides
    if (currentSlide > totalSlides - slidesPerView) {
        currentSlide = 0;
    } else if (currentSlide < 0) {
        currentSlide = totalSlides - slidesPerView;
    }

    updateCarousel();
}

// auto move every 5s
setInterval(() => moveCarousel(1), 5000);

updateCarousel();

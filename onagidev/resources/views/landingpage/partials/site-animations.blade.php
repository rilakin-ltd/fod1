<style>
    /* Staggered children when parent scrolls into view */
    .reveal-stagger > * {
        opacity: 0;
        transform: translateY(22px);
        transition: opacity 0.55s cubic-bezier(0.4, 0, 0.2, 1),
                    transform 0.55s cubic-bezier(0.4, 0, 0.2, 1);
    }
    .reveal-stagger.active > * {
        opacity: 1;
        transform: translateY(0);
    }
    .reveal-stagger.active > *:nth-child(1) { transition-delay: 0.04s; }
    .reveal-stagger.active > *:nth-child(2) { transition-delay: 0.1s; }
    .reveal-stagger.active > *:nth-child(3) { transition-delay: 0.16s; }
    .reveal-stagger.active > *:nth-child(4) { transition-delay: 0.22s; }
    .reveal-stagger.active > *:nth-child(5) { transition-delay: 0.28s; }
    .reveal-stagger.active > *:nth-child(6) { transition-delay: 0.34s; }
    .reveal-stagger.active > *:nth-child(7) { transition-delay: 0.4s; }
    .reveal-stagger.active > *:nth-child(8) { transition-delay: 0.46s; }
    .reveal-stagger.active > *:nth-child(9) { transition-delay: 0.52s; }
    .reveal-stagger.active > *:nth-child(10) { transition-delay: 0.58s; }
    .reveal-stagger.active > *:nth-child(11) { transition-delay: 0.64s; }

    .hero-stats-wrap {
        opacity: 0;
        transform: translateY(16px);
        transition: opacity 0.7s ease 0.2s, transform 0.7s ease 0.2s;
    }
    .hero-stats-wrap.is-animated {
        opacity: 1;
        transform: translateY(0);
    }

    .js-count {
        display: inline-block;
        font-variant-numeric: tabular-nums;
    }

    @media (prefers-reduced-motion: reduce) {
        .reveal-stagger > *,
        .hero-stats-wrap {
            opacity: 1;
            transform: none;
            transition: none;
        }
    }
</style>
<script{!! $cspScriptAttr ?? '' !!}>
(function () {
    const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    function restartHeroContentAnimation(content) {
        if (!content || prefersReducedMotion) return;
        content.classList.remove('is-visible');
        void content.offsetWidth;
        content.classList.add('is-visible');
    }

    function animateCount(el, target, duration) {
        if (prefersReducedMotion) {
            el.textContent = String(target);
            return;
        }
        const start = performance.now();
        const step = (now) => {
            const progress = Math.min((now - start) / duration, 1);
            const eased = 1 - Math.pow(1 - progress, 3);
            el.textContent = String(Math.round(target * eased));
            if (progress < 1) {
                requestAnimationFrame(step);
            } else {
                el.textContent = String(target);
            }
        };
        requestAnimationFrame(step);
    }

  // Navbar scroll state (home + about)
    const navbar = document.getElementById('navbar');
    if (navbar) {
        const onNavScroll = () => navbar.classList.toggle('scrolled', window.scrollY > 60);
        window.addEventListener('scroll', onNavScroll, { passive: true });
        onNavScroll();
    }

    // Scroll reveal (Intersection Observer)
    const revealElements = document.querySelectorAll('.reveal');
    if (revealElements.length && 'IntersectionObserver' in window) {
        const revealObserver = new IntersectionObserver(
            (entries) => {
                entries.forEach((entry) => {
                    if (!entry.isIntersecting) return;
                    entry.target.classList.add('active');
                    revealObserver.unobserve(entry.target);
                });
            },
            { root: null, rootMargin: '0px 0px -8% 0px', threshold: 0.12 }
        );
        revealElements.forEach((el) => revealObserver.observe(el));
    } else {
        const revealOnScroll = () => {
            revealElements.forEach((el) => {
                if (el.getBoundingClientRect().top < window.innerHeight - 80) {
                    el.classList.add('active');
                }
            });
        };
        window.addEventListener('scroll', revealOnScroll, { passive: true });
        window.addEventListener('load', revealOnScroll);
        revealOnScroll();
    }

    // Hero stats: fade in + count-up
    const heroStatsWrap = document.querySelector('.hero-stats-wrap');
    if (heroStatsWrap) {
        const runHeroStats = () => {
            heroStatsWrap.classList.add('is-animated');
            heroStatsWrap.querySelectorAll('.js-count').forEach((el) => {
                const target = parseInt(el.getAttribute('data-count') || el.textContent, 10);
                if (!Number.isNaN(target)) {
                    animateCount(el, target, 1200);
                }
            });
        };
        if (prefersReducedMotion) {
            runHeroStats();
        } else if ('IntersectionObserver' in window) {
            const statsObserver = new IntersectionObserver(
                (entries) => {
                    entries.forEach((entry) => {
                        if (!entry.isIntersecting) return;
                        runHeroStats();
                        statsObserver.disconnect();
                    });
                },
                { threshold: 0.3 }
            );
            statsObserver.observe(heroStatsWrap);
        } else {
            runHeroStats();
        }
        if (!prefersReducedMotion && document.getElementById('heroCarousel')) {
            setTimeout(() => {
                if (!heroStatsWrap.classList.contains('is-animated')) {
                    runHeroStats();
                }
            }, 500);
        }
    }

    // Hero carousel
    const heroCarousel = document.getElementById('heroCarousel');
    if (heroCarousel) {
        const slides = heroCarousel.querySelectorAll('.hero-slide');
        const indicators = heroCarousel.querySelectorAll('.hero-indicator');
        const slideInterval = 6000;
        let currentSlide = 0;
        let slideTimer;

        const showSlide = (index) => {
            slides.forEach((slide, i) => {
                const isActive = i === index;
                slide.classList.toggle('active', isActive);
                const content = slide.querySelector('.hero-content');
                if (content) {
                    if (isActive) {
                        restartHeroContentAnimation(content);
                    } else {
                        content.classList.remove('is-visible');
                    }
                }
            });
            indicators.forEach((indicator, i) => {
                indicator.classList.toggle('active', i === index);
            });
            currentSlide = index;
        };

        const nextSlide = () => showSlide((currentSlide + 1) % slides.length);

        const startAutoplay = () => {
            clearInterval(slideTimer);
            slideTimer = setInterval(nextSlide, slideInterval);
        };

        indicators.forEach((indicator) => {
            indicator.addEventListener('click', () => {
                showSlide(Number(indicator.dataset.slideTo));
                startAutoplay();
            });
        });

        heroCarousel.addEventListener('mouseenter', () => clearInterval(slideTimer));
        heroCarousel.addEventListener('mouseleave', startAutoplay);

        let touchStartX = 0;
        heroCarousel.addEventListener(
            'touchstart',
            (e) => {
                touchStartX = e.changedTouches[0].screenX;
            },
            { passive: true }
        );
        heroCarousel.addEventListener(
            'touchend',
            (e) => {
                const diff = e.changedTouches[0].screenX - touchStartX;
                if (Math.abs(diff) < 50) return;
                if (diff < 0) {
                    nextSlide();
                } else {
                    showSlide((currentSlide - 1 + slides.length) % slides.length);
                }
                startAutoplay();
            },
            { passive: true }
        );

        showSlide(0);
        startAutoplay();
    }
})();
</script>
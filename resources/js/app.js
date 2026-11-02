require('./bootstrap');

import Vue from 'vue';
import Lenis from '@studio-freight/lenis';

Vue.component('cek-persyaratan', require('./components/CekPersyaratan.vue').default);
Vue.component('peta-potensi', require('./components/PetaPotensi.vue').default);

/**
 * 1. Preloader Dismiss & Hero Staggered Entrance Trigger
 */
function initPreloaderAndEntrance() {
    const preloader = document.getElementById('pagePreloader');
    const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    const revealPage = function () {
        if (preloader && !preloader.classList.contains('is-hidden')) {
            preloader.classList.add('is-hidden');
        }
        document.body.classList.add('is-page-ready');
    };

    if (prefersReducedMotion) {
        revealPage();
        return;
    }

    // Beri waktu singkat untuk animasi bar preloader (~360ms), lalu buka tirai halaman
    setTimeout(revealPage, 360);

    // Safety fallback jika ada aset eksternal yang lambat
    window.addEventListener('load', function () {
        setTimeout(revealPage, 150);
    });
}

/**
 * 2. Lenis Inertial Smooth Scroll + Anchor Link Interceptor
 */
function initSmoothScroll(onScrollCallback) {
    const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    let lenis = null;

    if (!prefersReducedMotion) {
        lenis = new Lenis({
            duration: 1.15,
            easing: function (t) {
                return Math.min(1, 1.001 - Math.pow(2, -10 * t));
            },
            direction: 'vertical',
            gestureDirection: 'vertical',
            smooth: true,
            mouseMultiplier: 1,
            smoothTouch: false,
            touchMultiplier: 2,
        });

        window.lenis = lenis;

        lenis.on('scroll', function () {
            if (typeof onScrollCallback === 'function') {
                onScrollCallback();
            }
        });

        function raf(time) {
            lenis.raf(time);
            requestAnimationFrame(raf);
        }
        requestAnimationFrame(raf);
    } else {
        window.addEventListener('scroll', function () {
            if (typeof onScrollCallback === 'function') {
                onScrollCallback();
            }
        }, { passive: true });
    }

    // Intercept semua tautan anchor (#...) di halaman yang sama agar meluncur mulus
    document.querySelectorAll('a[href^="#"]').forEach(function (anchor) {
        anchor.addEventListener('click', function (e) {
            const targetId = anchor.getAttribute('href');
            if (!targetId || targetId === '#') return;

            const targetEl = document.querySelector(targetId);
            if (!targetEl) return;

            e.preventDefault();
            const offset = targetId === '#mainHeader' ? 0 : -84;

            if (lenis) {
                lenis.scrollTo(targetId === '#mainHeader' ? 0 : targetEl, {
                    offset: offset,
                    duration: 1.2,
                });
            } else {
                const top = targetId === '#mainHeader'
                    ? 0
                    : targetEl.getBoundingClientRect().top + window.pageYOffset + offset;
                window.scrollTo({ top: top, behavior: 'smooth' });
            }
        });
    });
}

/**
 * 3. Top Scroll Progress Bar, Hero Parallax & Floating Back-to-Top Ring
 */
function createScrollEffectsHandler() {
    const progressBar = document.getElementById('scrollProgressBar');
    const floatingGroup = document.getElementById('floatingActionGroup');
    const progressRing = document.getElementById('backToTopRing');
    const heroParallaxLayer = document.querySelector('[data-hero-parallax]');
    const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    const ringCircumference = 113.1; // 2 * PI * r (r = 18)

    return function handleScrollFrame() {
        const scrollY = window.scrollY || window.pageYOffset;
        const docHeight = document.documentElement.scrollHeight - window.innerHeight;
        const progress = docHeight > 0 ? Math.min(Math.max(scrollY / docHeight, 0), 1) : 0;

        // 3.1 Update Top Scroll Progress Bar (Compositor-friendly scaleX)
        if (progressBar) {
            progressBar.style.transform = 'scaleX(' + progress.toFixed(4) + ')';
        }

        // 3.2 Update Floating Back-to-Top Visibility & Circular Ring
        if (floatingGroup) {
            if (scrollY > 320) {
                floatingGroup.classList.remove('opacity-0', 'translate-y-4', 'pointer-events-none');
                floatingGroup.classList.add('opacity-100', 'translate-y-0');
            } else {
                floatingGroup.classList.add('opacity-0', 'translate-y-4', 'pointer-events-none');
                floatingGroup.classList.remove('opacity-100', 'translate-y-0');
            }
        }

        if (progressRing) {
            const dashOffset = ringCircumference - (progress * ringCircumference);
            progressRing.style.strokeDashoffset = dashOffset.toFixed(2);
        }

        // 3.3 Subtle Hero Background Parallax (Saat masih di area Hero)
        if (heroParallaxLayer && !prefersReducedMotion && scrollY < window.innerHeight * 1.2) {
            const factor = parseFloat(heroParallaxLayer.getAttribute('data-hero-parallax')) || 0.18;
            const translateY = scrollY * factor;
            heroParallaxLayer.style.transform = 'translate3d(0, ' + translateY.toFixed(1) + 'px, 0)';
        }
    };
}

/**
 * 4. Universal Scroll Reveal ([data-reveal]) & Progressive Stepper Line
 */
function initScrollReveal() {
    const revealElements = document.querySelectorAll('[data-reveal], .stepper-line-fill');
    if (!revealElements.length) return;

    if (!('IntersectionObserver' in window)) {
        revealElements.forEach(function (el) {
            el.classList.add('is-revealed');
        });
        return;
    }

    const observer = new IntersectionObserver(function (entries, obs) {
        entries.forEach(function (entry) {
            if (entry.isIntersecting) {
                const el = entry.target;
                const delay = el.getAttribute('data-reveal-delay');
                if (delay) {
                    el.style.setProperty('--reveal-delay', delay + 'ms');
                }
                el.classList.add('is-revealed');
                obs.unobserve(el);
            }
        });
    }, {
        threshold: 0.12,
        rootMargin: '0px 0px -36px 0px',
    });

    revealElements.forEach(function (el) {
        observer.observe(el);
    });
}

/**
 * 5. Interactive Card Spotlight (Radial Glow mengikuti posisi kursor)
 */
function initCardSpotlight() {
    const cards = document.querySelectorAll('.spotlight-card');
    cards.forEach(function (card) {
        card.addEventListener('mousemove', function (e) {
            const rect = card.getBoundingClientRect();
            const x = e.clientX - rect.left;
            const y = e.clientY - rect.top;
            card.style.setProperty('--mouse-x', x + 'px');
            card.style.setProperty('--mouse-y', y + 'px');
        });
    });
}

document.addEventListener('DOMContentLoaded', function () {
    // Mount Vue 2 terlebih dahulu agar DOM komponen reaktif siap
    const appEl = document.getElementById('app');
    if (appEl) {
        new Vue({
            el: '#app',
        });
    }

    // Inisialisasi efek visual & scroll setelah Vue selesai merender DOM
    initPreloaderAndEntrance();
    const onScrollHandler = createScrollEffectsHandler();
    initSmoothScroll(onScrollHandler);
    onScrollHandler();
    initScrollReveal();
    initCardSpotlight();
});

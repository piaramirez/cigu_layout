document.addEventListener('DOMContentLoaded', function () {
    /* ============ MENÚ ============ */
    const menuToggle = document.querySelector('.menu-toggle');
    const mainNav = document.getElementById('mainNav');
    const dropdownToggles = document.querySelectorAll('.has-dropdown > .dropdown-toggle');
    const subdropdownToggles = document.querySelectorAll('.has-subdropdown > .subdropdown-toggle');
    const isMobile = () => window.innerWidth <= 1180;

    function closeAllDropdowns() {
        document.querySelectorAll('.has-dropdown.open').forEach(function (li) {
            li.classList.remove('open');
            const toggle = li.querySelector('.dropdown-toggle');
            if (toggle) toggle.setAttribute('aria-expanded', 'false');
        });
        document.querySelectorAll('.has-subdropdown.open').forEach(function (li) {
            li.classList.remove('open');
            const toggle = li.querySelector('.subdropdown-toggle');
            if (toggle) toggle.setAttribute('aria-expanded', 'false');
        });
    }

    function closeMobileMenu() {
        if (!mainNav || !menuToggle) return;
        mainNav.classList.remove('open');
        menuToggle.setAttribute('aria-expanded', 'false');
        menuToggle.setAttribute('aria-label', 'Abrir menú principal');
        document.body.style.overflow = '';
    }

    if (menuToggle && mainNav) {
        menuToggle.addEventListener('click', function () {
            const isOpen = mainNav.classList.toggle('open');
            menuToggle.setAttribute('aria-expanded', String(isOpen));
            menuToggle.setAttribute('aria-label', isOpen ? 'Cerrar menú principal' : 'Abrir menú principal');
            if (isOpen && isMobile()) document.body.style.overflow = 'hidden';
            else document.body.style.overflow = '';
        });

        dropdownToggles.forEach(function (toggle) {
            toggle.addEventListener('click', function (e) {
                e.preventDefault();
                const parent = this.parentElement;

                document.querySelectorAll('.has-dropdown.open').forEach(function (other) {
                    if (other !== parent) {
                        other.classList.remove('open');
                        const otherToggle = other.querySelector('.dropdown-toggle');
                        if (otherToggle) otherToggle.setAttribute('aria-expanded', 'false');
                    }
                });
                const nowOpen = parent.classList.toggle('open');
                this.setAttribute('aria-expanded', String(nowOpen));
            });
        });

        subdropdownToggles.forEach(function (toggle) {
            toggle.addEventListener('click', function (e) {
                e.preventDefault();
                e.stopPropagation();
                const parent = this.parentElement;

                parent.parentElement.querySelectorAll(':scope > .has-subdropdown.open').forEach(function (other) {
                    if (other !== parent) {
                        other.classList.remove('open');
                        const otherToggle = other.querySelector('.subdropdown-toggle');
                        if (otherToggle) otherToggle.setAttribute('aria-expanded', 'false');
                    }
                });
                const nowOpen = parent.classList.toggle('open');
                this.setAttribute('aria-expanded', String(nowOpen));
            });
        });

        document.querySelectorAll('.nav-list a:not(.dropdown-toggle):not(.subdropdown-toggle)').forEach(function (link) {
            link.addEventListener('click', function () {
                if (isMobile()) closeMobileMenu();
            });
        });

        document.addEventListener('click', function (e) {
            if (!mainNav.contains(e.target) && !menuToggle.contains(e.target)) {
                closeAllDropdowns();
                if (isMobile() && mainNav.classList.contains('open')) {
                    closeMobileMenu();
                }
            }
        });

        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape') {
                closeAllDropdowns();
                if (mainNav.classList.contains('open')) closeMobileMenu();
            }
        });

        window.addEventListener('resize', function () {
            if (!isMobile()) {
                closeMobileMenu();
            }
        });
    }

    /* ============ CARRUSEL ACCESIBLE ============ */
    (function initCarousel() {
        const track = document.getElementById('carouselTrack');
        if (!track) return;

        const slides = Array.from(track.querySelectorAll('.carousel-slide'));
        if (slides.length === 0) return;

        const dots = Array.from(document.querySelectorAll('#carouselDots .dot'));
        const prevBtn = document.querySelector('.carousel-btn.prev');
        const nextBtn = document.querySelector('.carousel-btn.next');
        const pauseBtn = document.getElementById('carouselPauseBtn');
        const carousel = document.getElementById('newsCarousel');
        const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

        let current = 0;
        let autoplay = null;
        let isPaused = reduceMotion;

        function updatePauseBtn() {
            if (!pauseBtn) return;
            pauseBtn.setAttribute('aria-pressed', String(isPaused));
            pauseBtn.setAttribute('aria-label', isPaused ? 'Reanudar carrusel' : 'Pausar carrusel');
            const icon = pauseBtn.querySelector('i');
            const label = pauseBtn.querySelector('span');
            if (icon) {
                icon.classList.toggle('fa-pause', !isPaused);
                icon.classList.toggle('fa-play', isPaused);
            }
            if (label) {
                label.textContent = isPaused ? 'Reanudar' : 'Pausar';
            }
        }

        function updateA11y() {
            slides.forEach((slide, i) => {
                const isActive = i === current;
                slide.setAttribute('aria-hidden', !isActive);
                if (isActive) {
                    slide.removeAttribute('inert');
                } else {
                    slide.setAttribute('inert', '');
                }
            });
            dots.forEach((dot, i) => {
                const isActive = i === current;
                dot.classList.toggle('active', isActive);
                dot.setAttribute('aria-selected', String(isActive));
                if (isActive) dot.setAttribute('aria-current', 'true');
                else dot.removeAttribute('aria-current');
            });
        }

        function goTo(index) {
            current = (index + slides.length) % slides.length;
            track.style.transform = `translateX(-${current * 100}%)`;
            updateA11y();
        }

        function next() { goTo(current + 1); }
        function prev() { goTo(current - 1); }

        function startAutoplay() {
            clearInterval(autoplay);
            if (reduceMotion || isPaused || slides.length <= 1) return;
            autoplay = setInterval(next, 7000);
        }

        function restartAutoplay() {
            clearInterval(autoplay);
            startAutoplay();
        }

        if (nextBtn) {
            nextBtn.addEventListener('click', () => { next(); restartAutoplay(); });
        }
        if (prevBtn) {
            prevBtn.addEventListener('click', () => { prev(); restartAutoplay(); });
        }

        dots.forEach((dot, i) => {
            dot.addEventListener('click', () => { goTo(i); restartAutoplay(); });
        });

        if (pauseBtn) {
            pauseBtn.addEventListener('click', () => {
                isPaused = !isPaused;
                if (isPaused) clearInterval(autoplay);
                else startAutoplay();
                updatePauseBtn();
            });
            updatePauseBtn();
        }

        if (carousel) {
            carousel.addEventListener('mouseenter', () => clearInterval(autoplay));
            carousel.addEventListener('mouseleave', startAutoplay);
            carousel.addEventListener('focusin', () => clearInterval(autoplay));
            carousel.addEventListener('focusout', () => startAutoplay());

            carousel.addEventListener('keydown', e => {
                if (e.key === 'ArrowRight') { e.preventDefault(); next(); restartAutoplay(); }
                if (e.key === 'ArrowLeft') { e.preventDefault(); prev(); restartAutoplay(); }
            });
        }

        if (slides.length > 1) {
            let startX = 0;
            track.addEventListener('touchstart', e => { startX = e.touches[0].clientX; }, { passive: true });
            track.addEventListener('touchend', e => {
                const diff = startX - e.changedTouches[0].clientX;
                if (Math.abs(diff) > 50) {
                    diff > 0 ? next() : prev();
                    restartAutoplay();
                }
            }, { passive: true });
        }

        goTo(0);
        startAutoplay();
    })();

    /* ============ BUSCADOR ============ */
    const searchToggle = document.getElementById('searchToggle');
    const searchForm = document.getElementById('searchForm');
    const searchInput = document.getElementById('searchInput');
    const searchClose = document.getElementById('searchClose');
    const searchWrapper = document.getElementById('searchWrapper');

    if (searchToggle && searchForm) {
        searchToggle.addEventListener('click', function () {
            const isOpen = searchForm.classList.toggle('open');
            searchToggle.setAttribute('aria-expanded', String(isOpen));
            if (isOpen && searchInput) {
                searchInput.focus();
            }
        });

        if (searchClose) {
            searchClose.addEventListener('click', function () {
                searchForm.classList.remove('open');
                searchToggle.setAttribute('aria-expanded', 'false');
                searchToggle.focus();
            });
        }

        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape' && searchForm.classList.contains('open')) {
                searchForm.classList.remove('open');
                searchToggle.setAttribute('aria-expanded', 'false');
                searchToggle.focus();
            }
        });

        document.addEventListener('click', function (e) {
            if (searchWrapper && !searchWrapper.contains(e.target) && searchForm.classList.contains('open')) {
                searchForm.classList.remove('open');
                searchToggle.setAttribute('aria-expanded', 'false');
            }
        });

        window.addEventListener('resize', function () {
            if (window.innerWidth > 1180 && searchForm.classList.contains('open')) {
                searchForm.classList.remove('open');
                searchToggle.setAttribute('aria-expanded', 'false');
            }
        });
    }

    /* ============ BANNER DINÁMICO PODCAST (DOMINGOS 11:00 AM) ============ */
    (function initPodcastBanner() {
        const strip = document.getElementById('podcastStrip');
        const stripText = document.getElementById('podcastStripText');
        const stripCta = document.getElementById('podcastStripCta');
        const stripSr = document.getElementById('podcastSrText');
        const elDays = document.getElementById('cd-days');
        const elHours = document.getElementById('cd-hours');
        const elMins = document.getElementById('cd-mins');
        const elSecs = document.getElementById('cd-secs');
        if (!strip || !elDays) return;

        // Día y hora fijos: Domingos a las 11:00 AM (hora local)
        function getNextEpisodeDate(now) {
            const target = new Date(now);
            const day = now.getDay(); // 0 = Domingo
            const daysUntilSunday = (7 - day) % 7;
            target.setDate(now.getDate() + daysUntilSunday);
            target.setHours(11, 0, 0, 0);
            if (target <= now) {
                target.setDate(target.getDate() + 7);
            }
            return target;
        }

        const pad = n => String(n).padStart(2, '0');

        function tick() {
            const now = new Date();
            // Estado Día de Estreno: Domingo a partir de las 11:00 AM
            const isPremiereDay = now.getDay() === 0 && now.getHours() >= 11;

            if (isPremiereDay) {
                if (!strip.classList.contains('is-premiere')) {
                    strip.classList.add('is-premiere');
                    if (stripText) stripText.innerHTML = '<strong>Escucha el último podcast</strong> — Violeta y Oro';
                    if (stripCta) {
                        stripCta.textContent = 'Escuchar episodio →';
                        stripCta.setAttribute('href', '#actividades-podcast');
                    }
                    if (stripSr) stripSr.textContent = 'Nuevo episodio disponible de Violeta y Oro.';
                }
                return;
            }

            // Estado Cuenta Regresiva
            if (strip.classList.contains('is-premiere')) {
                strip.classList.remove('is-premiere');
                if (stripText) stripText.innerHTML = 'Próximo episodio de <strong>Violeta y Oro</strong> (Domingos 11:00 AM):';
                if (stripCta) {
                    stripCta.textContent = 'Ver episodios';
                    stripCta.setAttribute('href', '#actividades-podcast');
                }
                if (stripSr) stripSr.textContent = 'Próximo episodio de Violeta y Oro: domingo a las 11:00 horas.';
            }

            const targetDate = getNextEpisodeDate(now);
            const diff = Math.max(0, targetDate - now);

            const days = Math.floor(diff / (1000 * 60 * 60 * 24));
            const hours = Math.floor((diff / (1000 * 60 * 60)) % 24);
            const mins = Math.floor((diff / (1000 * 60)) % 60);
            const secs = Math.floor((diff / 1000) % 60);

            elDays.textContent = pad(days);
            elHours.textContent = pad(hours);
            elMins.textContent = pad(mins);
            elSecs.textContent = pad(secs);
        }

        tick();
        setInterval(tick, 1000);
    })();
});

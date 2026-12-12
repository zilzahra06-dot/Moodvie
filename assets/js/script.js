/**
 * Moodvie — presentation only.
 *
 * Recommendation, validation and rendering all happen in PHP. This file adds
 * the small interactions around it: scroll position after submitting, active
 * navigation, poster fallbacks and the "full details" modal.
 */
(function () {
    'use strict';

    var reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    /* Post-submit scroll: results -> watchlist, error/empty -> mood picker. */
    function restoreScrollPosition() {
        var targetSelector = document.body.getAttribute('data-scroll-target');

        if (!targetSelector) {
            return;
        }

        var target = document.querySelector(targetSelector);

        if (!target) {
            return;
        }

        window.requestAnimationFrame(function () {
            target.scrollIntoView({
                behavior: reduceMotion ? 'auto' : 'smooth',
                block: 'start'
            });
        });
    }

    /* Header shadow once the page is scrolled. */
    function setupHeader() {
        var header = document.querySelector('.site-header');

        if (!header) {
            return;
        }

        var update = function () {
            header.classList.toggle('is-scrolled', window.scrollY > 8);
        };

        update();
        window.addEventListener('scroll', update, { passive: true });
    }

    /* Highlight the navigation item of the section in view. */
    function setupActiveNavigation() {
        var links = Array.prototype.slice.call(document.querySelectorAll('.site-nav a[href^="#"]'));
        var sections = links
            .map(function (link) {
                return document.querySelector(link.getAttribute('href'));
            })
            .filter(Boolean);

        if (sections.length === 0 || typeof IntersectionObserver === 'undefined') {
            return;
        }

        var setActive = function (id) {
            links.forEach(function (link) {
                link.classList.toggle('is-active', link.getAttribute('href') === '#' + id);
            });
        };

        var observer = new IntersectionObserver(function (entries) {
            entries.forEach(function (entry) {
                if (entry.isIntersecting) {
                    setActive(entry.target.id);
                }
            });
        }, { rootMargin: '-40% 0px -50% 0px', threshold: 0 });

        sections.forEach(function (section) {
            observer.observe(section);
        });
    }

    /* Replace broken posters with the local placeholder. */
    function applyFallback(image) {
        var fallback = image.getAttribute('data-fallback');

        if (!fallback || image.getAttribute('data-fallback-applied') === 'true') {
            return;
        }

        image.setAttribute('data-fallback-applied', 'true');
        image.src = fallback;
    }

    function setupPosterFallbacks() {
        var images = document.querySelectorAll('img[data-fallback]');

        Array.prototype.forEach.call(images, function (image) {
            image.addEventListener('error', function () {
                applyFallback(image);
            });

            if (image.complete && image.naturalWidth === 0) {
                applyFallback(image);
            }
        });
    }

    /* Movie detail dialogs. */
    function setupModals() {
        var dialogs = document.querySelectorAll('dialog.movie-modal');

        if (dialogs.length === 0) {
            return;
        }

        Array.prototype.forEach.call(document.querySelectorAll('[data-modal-target]'), function (trigger) {
            trigger.addEventListener('click', function () {
                var dialog = document.getElementById(trigger.getAttribute('data-modal-target'));

                if (!dialog) {
                    return;
                }

                if (typeof dialog.showModal === 'function') {
                    dialog.showModal();
                } else {
                    dialog.setAttribute('open', 'open');
                }

                document.body.classList.add('modal-open');
            });
        });

        Array.prototype.forEach.call(dialogs, function (dialog) {
            var close = function () {
                if (typeof dialog.close === 'function') {
                    dialog.close();
                } else {
                    dialog.removeAttribute('open');
                }

                document.body.classList.remove('modal-open');
            };

            Array.prototype.forEach.call(dialog.querySelectorAll('[data-modal-close]'), function (button) {
                button.addEventListener('click', close);
            });

            dialog.addEventListener('close', function () {
                document.body.classList.remove('modal-open');
            });

            /* Clicking the dimmed backdrop closes the dialog. */
            dialog.addEventListener('click', function (event) {
                if (event.target !== dialog) {
                    return;
                }

                var box = dialog.getBoundingClientRect();
                var inside = event.clientX >= box.left &&
                    event.clientX <= box.right &&
                    event.clientY >= box.top &&
                    event.clientY <= box.bottom;

                if (!inside) {
                    close();
                }
            });
        });
    }

    document.addEventListener('DOMContentLoaded', function () {
        restoreScrollPosition();
        setupHeader();
        setupActiveNavigation();
        setupPosterFallbacks();
        setupModals();
    });
})();

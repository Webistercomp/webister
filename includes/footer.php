<?php

declare(strict_types=1);
?>
<footer class="mt-12 border-t border-slate-200/80 pt-8 md:mt-16 lg:mt-20">
    <div class="grid gap-6 lg:grid-cols-[minmax(0,1.3fr)_repeat(3,minmax(180px,1fr))]">
        <div class="grid items-start gap-4 md:grid-cols-[auto_1fr]">
            <img src="/assets/img/webister-logo.png" alt="<?= h($company['name']) ?> logo" class="block h-auto w-[72px] rounded-[24px]">
            <div>
                <h2 class="mb-2 font-serif text-sm font-bold uppercase tracking-[0.08em] text-heading"><?= h($company['short_name']) ?></h2>
                <p class="m-0 text-sm leading-7 text-muted"><?= h($company['description']) ?></p>
            </div>
        </div>

        <div>
            <h3 class="mb-3 font-serif text-sm font-bold uppercase tracking-[0.08em] text-heading"><?= h($copy['footer']['contact']) ?></h3>
            <ul class="grid gap-3">
                <li class="grid gap-1">
                    <span class="text-[0.72rem] font-bold uppercase tracking-[0.08em] text-primary"><?= h($copy['footer']['address']) ?></span>
                    <a href="<?= h(localized_href('#contact', $locale)) ?>" class="text-sm leading-7 text-muted transition hover:text-primary-deep focus:outline-none"><?= h($company['location']) ?></a>
                </li>
                <li class="grid gap-1">
                    <span class="text-[0.72rem] font-bold uppercase tracking-[0.08em] text-primary"><?= h($copy['footer']['email']) ?></span>
                    <a href="mailto:<?= h($company['email']) ?>" class="text-sm leading-7 text-muted transition hover:text-primary-deep focus:outline-none"><?= h($company['email']) ?></a>
                </li>
                <li class="grid gap-1">
                    <span class="text-[0.72rem] font-bold uppercase tracking-[0.08em] text-primary"><?= h($copy['footer']['whatsapp']) ?></span>
                    <a href="<?= h($whatsappLink) ?>" class="text-sm font-bold leading-7 text-green-700 transition hover:text-green-600 focus:outline-none" target="_blank" rel="noopener"><?= h($company['phone']) ?></a>
                </li>
            </ul>
        </div>

        <div>
            <h3 class="mb-3 font-serif text-sm font-bold uppercase tracking-[0.08em] text-heading"><?= h($copy['footer']['links']) ?></h3>
            <ul class="grid gap-3">
                <li><a href="<?= h(localized_href('#expertise', $locale)) ?>" class="text-sm leading-7 text-muted transition hover:text-primary-deep focus:outline-none"><?= h($copy['footer']['services']) ?></a></li>
                <li><a href="<?= h(localized_href('#projects', $locale)) ?>" class="text-sm leading-7 text-muted transition hover:text-primary-deep focus:outline-none"><?= h($copy['footer']['project']) ?></a></li>
                <li><a href="<?= h(localized_href('#faq', $locale)) ?>" class="text-sm leading-7 text-muted transition hover:text-primary-deep focus:outline-none"><?= h($copy['footer']['faq']) ?></a></li>
                <li><a href="<?= h(localized_href('#contact', $locale)) ?>" class="text-sm leading-7 text-muted transition hover:text-primary-deep focus:outline-none"><?= h($copy['footer']['contact_us']) ?></a></li>
            </ul>
        </div>

        <div>
            <h3 class="mb-3 font-serif text-sm font-bold uppercase tracking-[0.08em] text-heading"><?= h($copy['footer']['legal']) ?></h3>
            <ul class="grid gap-3">
                <li><a href="<?= h(localized_href('#top', $locale)) ?>" class="text-sm leading-7 text-muted transition hover:text-primary-deep focus:outline-none"><?= h($copy['footer']['terms']) ?></a></li>
                <li><a href="<?= h(localized_href('#top', $locale)) ?>" class="text-sm leading-7 text-muted transition hover:text-primary-deep focus:outline-none"><?= h($copy['footer']['privacy']) ?></a></li>
                <li><a href="<?= h(localized_href('#top', $locale)) ?>" class="text-sm leading-7 text-muted transition hover:text-primary-deep focus:outline-none"><?= h($copy['footer']['cookie']) ?></a></li>
                <li><a href="<?= h(localized_href('#top', $locale)) ?>" class="text-sm leading-7 text-muted transition hover:text-primary-deep focus:outline-none"><?= h($copy['footer']['sitemap']) ?></a></li>
            </ul>
        </div>
    </div>

    <div class="mt-6 flex flex-col gap-3 border-t border-slate-200/80 pt-5 text-sm leading-7 text-muted md:flex-row md:justify-between md:gap-4">
        <p>&copy; <?= h((string) date('Y')) ?> <?= h($company['name']) ?>. <?= h($copy['footer']['copyright']) ?></p>
        <p><?= h($copy['footer']['summary']) ?></p>
    </div>
</footer>
<a
    href="<?= h($whatsappLink) ?>"
    class="fixed bottom-4 right-4 z-20 inline-flex h-16 w-16 items-center justify-center rounded-full border border-green-700/20 bg-green-800 text-white shadow-whatsapp transition hover:-translate-y-0.5 focus:outline-none md:bottom-6 md:right-6"
    target="_blank"
    rel="noopener"
    aria-label="<?= h($copy['footer']['wa_aria']) ?>"
>
    <span class="inline-flex h-10 w-10 items-center justify-center rounded-full bg-green-500" aria-hidden="true">
        <svg viewBox="0 0 24 24" fill="currentColor" role="presentation" class="h-5 w-5">
            <path d="M19.05 4.91A9.82 9.82 0 0 0 12.03 2C6.6 2 2.17 6.41 2.17 11.84c0 1.74.45 3.45 1.31 4.96L2 22l5.36-1.41a9.9 9.9 0 0 0 4.67 1.19h.01c5.43 0 9.86-4.42 9.86-9.85a9.8 9.8 0 0 0-2.85-7.02Zm-7.01 15.2h-.01a8.2 8.2 0 0 1-4.17-1.14l-.3-.18-3.18.84.85-3.1-.2-.32a8.16 8.16 0 0 1-1.27-4.37c0-4.53 3.69-8.22 8.24-8.22 2.2 0 4.26.85 5.82 2.4a8.14 8.14 0 0 1 2.41 5.82c0 4.54-3.7 8.23-8.19 8.23Zm4.51-6.16c-.25-.12-1.47-.73-1.7-.81-.23-.08-.39-.12-.56.12-.17.24-.64.81-.79.97-.15.16-.29.18-.54.06-.25-.12-1.05-.39-2-1.25-.74-.66-1.25-1.48-1.4-1.72-.15-.24-.02-.37.1-.49.11-.11.25-.29.37-.43.12-.14.17-.24.25-.41.08-.16.04-.31-.02-.43-.06-.12-.56-1.34-.76-1.84-.2-.47-.41-.41-.56-.42h-.48c-.16 0-.43.06-.66.31-.23.24-.87.85-.87 2.08 0 1.22.89 2.41 1.01 2.57.12.16 1.75 2.67 4.23 3.74.59.25 1.05.4 1.41.51.59.19 1.13.16 1.56.1.48-.07 1.47-.6 1.68-1.18.21-.58.21-1.08.15-1.18-.06-.1-.23-.16-.48-.28Z"/>
        </svg>
    </span>
</a>
<script>
    (() => {
        const mobileMenuToggle = document.querySelector('[data-mobile-menu-toggle]');
        const mobileMenuPanel = document.querySelector('[data-mobile-menu-panel]');
        const mobileMenuLinks = document.querySelectorAll('[data-mobile-menu-link]');
        const projectLoadMoreButton = document.querySelector('[data-project-load-more]');
        const hiddenProjectItems = document.querySelectorAll('[data-project-hidden]');
        const projectCarousels = document.querySelectorAll('[data-project-carousel]');
        const modalBodies = document.querySelectorAll('.project-modal');
        const openButtons = document.querySelectorAll('[data-project-modal-open]');
        const closeButtons = document.querySelectorAll('[data-project-modal-close]');
        const desktopNavQuery = window.matchMedia('(min-width: 992px)');

        const syncMobileMenu = (expanded) => {
            if (!(mobileMenuToggle instanceof HTMLElement) || !(mobileMenuPanel instanceof HTMLElement)) {
                return;
            }

            mobileMenuToggle.setAttribute('aria-expanded', expanded ? 'true' : 'false');
            mobileMenuPanel.classList.toggle('hidden', !expanded);
        };

        if (mobileMenuToggle instanceof HTMLElement && mobileMenuPanel instanceof HTMLElement) {
            mobileMenuToggle.addEventListener('click', () => {
                const expanded = mobileMenuToggle.getAttribute('aria-expanded') === 'true';
                syncMobileMenu(!expanded);
            });

            mobileMenuLinks.forEach((link) => {
                link.addEventListener('click', () => {
                    syncMobileMenu(false);
                });
            });

            const handleDesktopNav = (event) => {
                if (event.matches) {
                    syncMobileMenu(false);
                }
            };

            handleDesktopNav(desktopNavQuery);
            desktopNavQuery.addEventListener('change', handleDesktopNav);
        }

        if (projectLoadMoreButton instanceof HTMLElement && hiddenProjectItems.length > 0) {
            projectLoadMoreButton.addEventListener('click', () => {
                hiddenProjectItems.forEach((item) => {
                    item.classList.remove('hidden');
                    item.removeAttribute('data-project-hidden');
                });

                projectLoadMoreButton.classList.add('hidden');
            });
        }

        projectCarousels.forEach((carousel) => {
            const track = carousel.querySelector('[data-project-carousel-track]');
            const slides = carousel.querySelectorAll('[data-project-carousel-slide]');
            const prevButton = carousel.querySelector('[data-project-carousel-prev]');
            const nextButton = carousel.querySelector('[data-project-carousel-next]');
            const dots = carousel.querySelectorAll('[data-project-carousel-dot]');

            if (!(track instanceof HTMLElement) || slides.length === 0) {
                return;
            }

            let activeIndex = 0;

            const renderCarousel = () => {
                track.style.transform = `translateX(-${activeIndex * 100}%)`;

                dots.forEach((dot, index) => {
                    if (!(dot instanceof HTMLElement)) {
                        return;
                    }

                    dot.classList.toggle('bg-white', index === activeIndex);
                    dot.classList.toggle('bg-white/65', index !== activeIndex);
                    dot.setAttribute('aria-current', index === activeIndex ? 'true' : 'false');
                });
            };

            prevButton?.addEventListener('click', () => {
                activeIndex = activeIndex === 0 ? slides.length - 1 : activeIndex - 1;
                renderCarousel();
            });

            nextButton?.addEventListener('click', () => {
                activeIndex = activeIndex === slides.length - 1 ? 0 : activeIndex + 1;
                renderCarousel();
            });

            dots.forEach((dot, index) => {
                dot.addEventListener('click', () => {
                    activeIndex = index;
                    renderCarousel();
                });
            });

            carousel.addEventListener('project-carousel-reset', () => {
                activeIndex = 0;
                renderCarousel();
            });

            renderCarousel();
        });

        const closeModal = (modal) => {
            if (!(modal instanceof HTMLElement)) {
                return;
            }

            modal.classList.add('hidden');
            document.body.classList.remove('overflow-hidden');
        };

        const openModal = (modalId) => {
            const modal = document.getElementById(modalId);

            if (!(modal instanceof HTMLElement)) {
                return;
            }

            modal.querySelectorAll('[data-project-carousel]').forEach((carousel) => {
                carousel.dispatchEvent(new CustomEvent('project-carousel-reset'));
            });
            modal.classList.remove('hidden');
            document.body.classList.add('overflow-hidden');
        };

        openButtons.forEach((button) => {
            button.addEventListener('click', () => {
                openModal(button.getAttribute('data-project-modal-open'));
            });
        });

        closeButtons.forEach((button) => {
            button.addEventListener('click', () => {
                closeModal(button.closest('.project-modal'));
            });
        });

        modalBodies.forEach((modal) => {
            modal.addEventListener('click', (event) => {
                const modalContent = modal.querySelector('[data-project-modal-content]');

                if (modalContent instanceof HTMLElement && !modalContent.contains(event.target)) {
                    closeModal(modal);
                }
            });
        });

        document.addEventListener('keydown', (event) => {
            if (event.key === 'Escape') {
                syncMobileMenu(false);
            }

            modalBodies.forEach((modal) => {
                if (event.key === 'Escape' && !modal.classList.contains('hidden')) {
                    closeModal(modal);
                }
            });
        });
    })();
</script>
</main>
</body>
</html>

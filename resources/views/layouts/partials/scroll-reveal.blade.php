<style>
    html.has-scroll-reveal main > *,
    html.has-scroll-reveal main section,
    html.has-scroll-reveal main article,
    html.has-scroll-reveal main .grid > *,
    html.has-scroll-reveal main [class*="rounded-2xl"][class*="bg-white"],
    html.has-scroll-reveal main [class*="rounded-xl"][class*="bg-white"],
    html.has-scroll-reveal main .product-card,
    html.has-scroll-reveal main button,
    html.has-scroll-reveal main a[class*="rounded-"],
    html.has-scroll-reveal main tbody tr,
    html.has-scroll-reveal [data-scroll-reveal] {
        opacity: 0;
        visibility: hidden;
        scale: 1;
        transform: translate3d(0, 28px, 0);
        transition:
            opacity 850ms cubic-bezier(0.16, 1, 0.3, 1) var(--reveal-delay, 0ms),
            transform 850ms cubic-bezier(0.16, 1, 0.3, 1) var(--reveal-delay, 0ms),
            visibility 0s linear 850ms,
            scale 260ms cubic-bezier(0.2, 0.65, 0.3, 1);
    }

    html.has-scroll-reveal main > *.scroll-reveal-visible,
    html.has-scroll-reveal main section.scroll-reveal-visible,
    html.has-scroll-reveal main article.scroll-reveal-visible,
    html.has-scroll-reveal main .grid > *.scroll-reveal-visible,
    html.has-scroll-reveal main [class*="rounded-2xl"][class*="bg-white"].scroll-reveal-visible,
    html.has-scroll-reveal main [class*="rounded-xl"][class*="bg-white"].scroll-reveal-visible,
    html.has-scroll-reveal main .product-card.scroll-reveal-visible,
    html.has-scroll-reveal main button.scroll-reveal-visible,
    html.has-scroll-reveal main a[class*="rounded-"].scroll-reveal-visible,
    html.has-scroll-reveal main tbody tr.scroll-reveal-visible,
    html.has-scroll-reveal [data-scroll-reveal].scroll-reveal-visible {
        opacity: 1;
        visibility: visible;
        transform: translate3d(0, 0, 0);
        transition:
            opacity 850ms cubic-bezier(0.16, 1, 0.3, 1) var(--reveal-delay, 0ms),
            transform 850ms cubic-bezier(0.16, 1, 0.3, 1) var(--reveal-delay, 0ms),
            visibility 0s,
            scale 260ms cubic-bezier(0.2, 0.65, 0.3, 1);
    }

    @media (prefers-reduced-motion: reduce) {
        html.has-scroll-reveal main > *,
        html.has-scroll-reveal main section,
        html.has-scroll-reveal main article,
        html.has-scroll-reveal main .grid > *,
        html.has-scroll-reveal main [class*="rounded-2xl"][class*="bg-white"],
        html.has-scroll-reveal main [class*="rounded-xl"][class*="bg-white"],
        html.has-scroll-reveal main .product-card,
        html.has-scroll-reveal main button,
        html.has-scroll-reveal main a[class*="rounded-"],
        html.has-scroll-reveal main tbody tr,
        html.has-scroll-reveal [data-scroll-reveal] {
            opacity: 1;
            visibility: visible;
            scale: 1;
            transform: none;
            transition: none;
        }
    }

    @media (hover: hover) and (pointer: fine) and (prefers-reduced-motion: no-preference) {
        html.has-scroll-reveal main article:hover,
        html.has-scroll-reveal main .product-card:hover,
        html.has-scroll-reveal main [class*="rounded-2xl"][class*="bg-white"]:hover,
        html.has-scroll-reveal main [class*="rounded-xl"][class*="bg-white"]:hover,
        html.has-scroll-reveal main button:hover,
        html.has-scroll-reveal main a[class*="rounded-"]:hover,
        html.has-scroll-reveal .admin-login-card:hover {
            scale: 1.035;
        }

        html.has-scroll-reveal header a,
        html.has-scroll-reveal header button,
        html.has-scroll-reveal aside nav a,
        html.has-scroll-reveal aside form button {
            scale: 1;
            transition:
                color 200ms ease,
                background-color 200ms ease,
                border-color 200ms ease,
                box-shadow 200ms ease,
                scale 260ms cubic-bezier(0.2, 0.65, 0.3, 1);
        }

        html.has-scroll-reveal header a:hover,
        html.has-scroll-reveal header button:hover,
        html.has-scroll-reveal aside nav a:hover,
        html.has-scroll-reveal aside form button:hover {
            scale: 1.035;
        }
    }
</style>

<script>
    (() => {
        const prefersReducedMotion = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        if (!('IntersectionObserver' in window) || prefersReducedMotion) return;

        document.documentElement.classList.add('has-scroll-reveal');

        document.addEventListener('DOMContentLoaded', () => {
            const selector = [
                'main > *',
                'main section',
                'main article',
                'main .grid > *',
                'main [class*="rounded-2xl"][class*="bg-white"]',
                'main [class*="rounded-xl"][class*="bg-white"]',
                'main .product-card',
                'main button',
                'main a[class*="rounded-"]',
                'main tbody tr',
                '[data-scroll-reveal]',
            ].join(', ');
            const targets = document.querySelectorAll(selector);
            const observer = new IntersectionObserver((entries) => {
                entries.forEach((entry) => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('scroll-reveal-visible');
                    } else {
                        entry.target.classList.remove('scroll-reveal-visible');
                    }
                });
            }, {
                threshold: 0.1,
                rootMargin: '0px 0px -48px 0px',
            });

            targets.forEach((element) => {
                const delay = Number(element.dataset.revealDelay || 0);
                if (delay > 0) element.style.setProperty('--reveal-delay', `${delay}ms`);
                observer.observe(element);
            });
        });
    })();
</script>

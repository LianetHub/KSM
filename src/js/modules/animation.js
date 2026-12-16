
export const animation = () => {

    const mobile = window.matchMedia('(max-width: 1023.98px)');
    const wide = window.matchMedia('(min-width: 1440px)');
    const logos = document.querySelectorAll('.header__logo');
    const headerLogo = document.querySelector('.header .header__logo');
    const smallHeader = headerLogo?.closest('.header_sm');
    const triggers = [];
    let hasGsap = false;

    function syncHeader() {
        if (!headerLogo || (!mobile.matches && hasGsap)) return;

        const maxScroll = wide.matches ? 80 : 50;
        headerLogo.classList.toggle('at-top', window.scrollY <= 0);
        headerLogo.classList.toggle('clip-logo', window.scrollY >= (smallHeader ? maxScroll / 3 : maxScroll));
    }

    function initAnimation(logo) {
        const hasParentSm = !!logo.closest('.header_sm');

        const maxScroll = wide.matches ? 80 : 50;
        const popup = logo.closest('.popup');
        const scroller = popup ? popup : window;

        const logoCurrent = logo.querySelector('.header__logo-current');
        const oneThirdScroll = maxScroll / 3;

        gsap.set(logo, { scale: 1 });
        gsap.set(logoCurrent, { autoAlpha: 1 });

        const scaleReductionFactor = wide.matches ? 0.465 : 0;

        triggers.push(ScrollTrigger.create({
            trigger: logo,
            scroller: scroller,
            start: 0,
            end: hasParentSm ? 0 : 3 * oneThirdScroll,
            scrub: true,
            onUpdate: self => {
                const progress = self.progress;
                const scale = 1 - (scaleReductionFactor * progress);
                gsap.to(logo, {
                    scale: scale,
                    duration: 0
                });
            },
            onEnter: () => {
                logo.classList.add('init-animation');
            },
            onLeaveBack: () => {
                logo.classList.remove('init-animation');
            }
        }));

        triggers.push(ScrollTrigger.create({
            trigger: logo,
            scroller: scroller,
            start: hasParentSm ? 0 : 3 * oneThirdScroll,
            end: hasParentSm ? oneThirdScroll : maxScroll,
            scrub: true,
            onUpdate: self => {
                gsap.to(logoCurrent, {
                    autoAlpha: 1,
                    duration: 0,
                });

                gsap.to(logo, {
                    scale: 1 - scaleReductionFactor,
                    duration: 0
                });
            },
            onLeave: () => {
                logo.classList.add('clip-logo');
            },
            onEnterBack: () => {
                logo.classList.remove('clip-logo');

                setTimeout(() => {
                    logoCurrent.style = ""
                }, 0)

            }
        }));

        triggers.push(ScrollTrigger.create({
            trigger: logo,
            scroller: scroller,
            start: maxScroll,
            end: "+=300",
            scrub: true,
            onUpdate: self => {
                gsap.to(logoCurrent, {
                    autoAlpha: 0,
                    duration: 0,
                });

                gsap.to(logo, {
                    scale: 1 - scaleReductionFactor,
                    duration: 0
                });
            }
        }));
    }


    function setup() {
        triggers.splice(0).forEach(trigger => trigger.kill());
        logos.forEach(logo => {
            logo.classList.remove('clip-logo', 'init-animation', 'at-top');
            if (mobile.matches && logo === headerLogo) {
                logo.style.removeProperty('transform');
                const current = logo.querySelector('.header__logo-current');
                current?.style.removeProperty('opacity');
                current?.style.removeProperty('visibility');
                return;
            }
            if (hasGsap) initAnimation(logo);
        });
        syncHeader();
    }

    function enableGsap() {
        if (!window.gsap || !window.ScrollTrigger) return;
        gsap.registerPlugin(ScrollTrigger);
        hasGsap = true;
        setup();
    }

    syncHeader();
    window.addEventListener('scroll', syncHeader, { passive: true });
    window.addEventListener('pageshow', syncHeader);
    // Скрытие адресной строки на телефоне меняет высоту, но не режим логотипа.
    mobile.addEventListener('change', setup);
    wide.addEventListener('change', setup);

    enableGsap();
    if (!hasGsap) window.addEventListener('load', enableGsap, { once: true });
};

import { useEffect } from 'react';

const selectors = '.anim-fade-up, .anim-fade-left, .anim-fade-right, .anim-scale-in, .anim-fade-in';

export default function useHomeAnimations(contentRef, progressRef, backToTopRef) {
    useEffect(() => {
        const content = contentRef.current;
        const observer = new IntersectionObserver(entries => {
            entries.filter(entry => entry.isIntersecting).forEach(({ target }) => {
                target.classList.add('is-visible');
                observer.unobserve(target);
            });
        }, { threshold: 0.12, rootMargin: '0px 0px -40px 0px' });

        for (const gridId of ['stats-grid', 'catalog-grid', 'bento-grid']) {
            const grid = content.querySelector('#' + gridId);
            [...grid.children].forEach((child, index) => {
                if (child.matches(selectors)) child.style.animationDelay = (0.05 + index * 0.1) + 's';
            });
        }

        content.querySelectorAll(selectors).forEach(element => observer.observe(element));
        const timers = [
            setTimeout(() => content.querySelector('#hero-left-col')?.classList.add('is-visible'), 80),
            setTimeout(() => content.querySelector('#hero-right-col')?.classList.add('is-visible'), 260),
        ];

        const onScroll = () => {
            const height = document.documentElement.scrollHeight - document.documentElement.clientHeight;
            progressRef.current.style.width = (height > 0 ? window.scrollY / height * 100 : 0) + '%';
            backToTopRef.current.classList.toggle('is-visible', window.scrollY > 400);
        };
        const cards = content.querySelectorAll('#stats-grid > div');
        const tilt = event => {
            const bounds = event.currentTarget.getBoundingClientRect();
            const x = (event.clientX - bounds.left) / bounds.width - 0.5;
            const y = (event.clientY - bounds.top) / bounds.height - 0.5;
            event.currentTarget.style.transform = `perspective(600px) rotateY(${x * 6}deg) rotateX(${-y * 6}deg) translateY(-4px)`;
        };
        const resetTilt = event => { event.currentTarget.style.transform = ''; };

        cards.forEach(card => {
            card.addEventListener('mousemove', tilt);
            card.addEventListener('mouseleave', resetTilt);
        });
        window.addEventListener('scroll', onScroll, { passive: true });
        onScroll();

        // On a direct visit the browser may look for the hash before React mounts the section.
        if (window.location.hash) document.getElementById(window.location.hash.slice(1))?.scrollIntoView();

        return () => {
            observer.disconnect();
            timers.forEach(clearTimeout);
            window.removeEventListener('scroll', onScroll);
            cards.forEach(card => {
                card.removeEventListener('mousemove', tilt);
                card.removeEventListener('mouseleave', resetTilt);
            });
        };
    }, [contentRef, progressRef, backToTopRef]);
}

import { onBeforeUnmount, onMounted } from 'vue';

/**
 * Adds `.is-visible` to every `.reveal` element inside the given root ref once it scrolls into view.
 */
export function useReveal(rootRef) {
    let observer;

    onMounted(() => {
        const elements = rootRef.value?.querySelectorAll('.reveal') ?? [];
        if (!('IntersectionObserver' in window)) {
            elements.forEach((el) => el.classList.add('is-visible'));
            return;
        }
        observer = new IntersectionObserver(
            (entries) => {
                for (const entry of entries) {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('is-visible');
                        observer.unobserve(entry.target);
                    }
                }
            },
            { rootMargin: '0px 0px -10% 0px' },
        );
        elements.forEach((el) => observer.observe(el));
    });

    onBeforeUnmount(() => observer?.disconnect());
}

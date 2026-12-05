import { usePage } from '@inertiajs/vue3';
import { computed } from 'vue';

/**
 * Bilingual (ID/EN) helper backed by lang/{locale}.json shared via HandleInertiaRequests.
 */
export function useTranslation() {
    const page = usePage();
    const locale = computed(() => page.props.locale ?? 'id');

    const t = (key, replacements = {}) => {
        let text = page.props.translations?.[key] ?? key;
        for (const [name, value] of Object.entries(replacements)) {
            text = text.replaceAll(`:${name}`, value);
        }
        return text;
    };

    return { t, locale };
}

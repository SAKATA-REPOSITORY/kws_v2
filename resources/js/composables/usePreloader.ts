import { ref } from 'vue';

const isPreloaderActive = ref(true);

export function usePreloader() {
    function setPreloaderActive(val: boolean) {
        isPreloaderActive.value = val;
        if (typeof document !== 'undefined') {
            if (val) {
                document.body.classList.add('kws-preloader-active');
            } else {
                document.body.classList.remove('kws-preloader-active');
            }
        }
        if (typeof window !== 'undefined') {
            window.dispatchEvent(
                new CustomEvent('kws-preloader-change', { detail: { active: val } }),
            );
        }
    }

    return {
        isPreloaderActive,
        setPreloaderActive,
    };
}

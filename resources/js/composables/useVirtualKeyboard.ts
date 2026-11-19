import { onMounted, onUnmounted, ref } from 'vue';

const isKeyboardOpen = ref(false);
let activeListenerCount = 0;
let focusTimer: ReturnType<typeof setTimeout> | null = null;

function isEditableElement(el: Element | null): boolean {
    if (!el) return false;
    const tag = el.tagName?.toLowerCase();
    if (tag === 'textarea') return true;
    if (tag === 'input') {
        const type = (el as HTMLInputElement).type?.toLowerCase() || 'text';
        return [
            'text',
            'search',
            'email',
            'password',
            'tel',
            'url',
            'number',
        ].includes(type);
    }
    return (el as HTMLElement).isContentEditable || false;
}

function updateKeyboardState(open: boolean) {
    if (isKeyboardOpen.value === open) return;
    isKeyboardOpen.value = open;

    if (typeof document !== 'undefined') {
        if (open) {
            document.body.classList.add('kws-keyboard-active');
        } else {
            document.body.classList.remove('kws-keyboard-active');
        }
    }

    if (typeof window !== 'undefined') {
        window.dispatchEvent(
            new CustomEvent('kws-keyboard-change', { detail: { open } }),
        );
    }
}

function checkKeyboard() {
    if (typeof window === 'undefined') return;

    // Only active on mobile / small screens or touch devices (< 768px)
    const isMobileViewport =
        window.innerWidth < 768 ||
        (window.matchMedia &&
            window.matchMedia('(pointer: coarse)').matches &&
            window.innerWidth < 1024);

    if (!isMobileViewport) {
        updateKeyboardState(false);
        return;
    }

    const activeEl = document.activeElement;
    const isEditing = isEditableElement(activeEl);

    if (window.visualViewport) {
        // When virtual keyboard opens on mobile, visualViewport height shrinks significantly
        const viewportHeightDiff = window.innerHeight - window.visualViewport.height;
        const isViewportCompressed = viewportHeightDiff > 140;

        if (isEditing || isViewportCompressed) {
            updateKeyboardState(true);
            return;
        }
    } else if (isEditing) {
        updateKeyboardState(true);
        return;
    }

    updateKeyboardState(false);
}

function handleFocusIn(e: FocusEvent) {
    if (focusTimer) {
        clearTimeout(focusTimer);
        focusTimer = null;
    }
    const target = e.target as Element | null;
    if (isEditableElement(target)) {
        checkKeyboard();
    }
}

function handleFocusOut() {
    if (focusTimer) clearTimeout(focusTimer);
    // Debounce blur by 100ms so tabbing/tapping to another input field doesn't flicker
    focusTimer = setTimeout(() => {
        checkKeyboard();
    }, 100);
}

function handleViewportResize() {
    checkKeyboard();
}

function setupGlobalListeners() {
    if (typeof window === 'undefined') return;

    document.addEventListener('focusin', handleFocusIn, { passive: true });
    document.addEventListener('focusout', handleFocusOut, { passive: true });

    if (window.visualViewport) {
        window.visualViewport.addEventListener('resize', handleViewportResize, {
            passive: true,
        });
    }

    // Support navigator.virtualKeyboard if available (modern Chromium on Android)
    const nav = navigator as any;
    if (nav?.virtualKeyboard) {
        nav.virtualKeyboard.addEventListener(
            'geometrychange',
            handleViewportResize,
        );
    }

    window.addEventListener('resize', handleViewportResize, { passive: true });
}

function teardownGlobalListeners() {
    if (typeof window === 'undefined') return;

    document.removeEventListener('focusin', handleFocusIn);
    document.removeEventListener('focusout', handleFocusOut);

    if (window.visualViewport) {
        window.visualViewport.removeEventListener('resize', handleViewportResize);
    }

    const nav = navigator as any;
    if (nav?.virtualKeyboard) {
        nav.virtualKeyboard.removeEventListener(
            'geometrychange',
            handleViewportResize,
        );
    }

    window.removeEventListener('resize', handleViewportResize);

    if (focusTimer) {
        clearTimeout(focusTimer);
        focusTimer = null;
    }
}

export function useVirtualKeyboard() {
    onMounted(() => {
        if (activeListenerCount === 0) {
            setupGlobalListeners();
        }
        activeListenerCount++;
        checkKeyboard();
    });

    onUnmounted(() => {
        activeListenerCount--;
        if (activeListenerCount <= 0) {
            activeListenerCount = 0;
            teardownGlobalListeners();
            updateKeyboardState(false);
        }
    });

    return {
        isKeyboardOpen,
        checkKeyboard,
    };
}

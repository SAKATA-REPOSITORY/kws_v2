import '../css/app.css';
import './bootstrap';

import en from '../../lang/en.json';
import id from '../../lang/id.json';
import su from '../../lang/su.json';

import { createInertiaApp, router } from '@inertiajs/vue3';
import { resolvePageComponent } from 'laravel-vite-plugin/inertia-helpers';
import { i18nVue } from 'laravel-vue-i18n';
import { createApp, DefineComponent, h } from 'vue';
import { ZiggyVue } from '../../vendor/tightenco/ziggy';
import AdminFooter from './Components/AdminFooter.vue';
import AdminNavbar from './Components/AdminNavbar.vue';
import AdminSidebar from './Components/AdminSidebar.vue';

const appName = import.meta.env.VITE_APP_NAME || 'KWS';
const siteSuffix = 'KWS';

const dictionaries: Record<string, any> = {
    id,
    en,
    su,
};

const initialLang =
    typeof window !== 'undefined'
        ? localStorage.getItem('kws-locale') || 'id'
        : 'id';

createInertiaApp({
    title: (title) => {
        if (!title || !title.trim()) {
            return `Beranda - ${siteSuffix}`;
        }

        let cleanTitle = title
            .replace(/\s*-\s*Superadmin\s*KWS/i, '')
            .replace(/\s*-\s*Superadmin/i, '')
            .replace(/\s*-\s*Kumpulan Wargi Sukapura\s*(\(KWS\))?$/i, '')
            .replace(/\s*-\s*KWS\s*(\(1920\))?$/i, '')
            .replace(/\s*\(1920\)$/i, '')
            .trim();

        // Shorten long dashboard titles so they fit cleanly in browser tabs without truncation
        if (
            cleanTitle === 'Ringkasan & Analisis Website' ||
            cleanTitle === 'Ringkasan & Analisis'
        ) {
            cleanTitle = 'Dashboard';
        }

        if (!cleanTitle || cleanTitle === 'Silsilah Kumpulan Wargi Sukapura') {
            return `Beranda - ${siteSuffix}`;
        }

        return `${cleanTitle} - ${siteSuffix}`;
    },
    resolve: (name) =>
        resolvePageComponent(
            `./Pages/${name}.vue`,
            import.meta.glob<DefineComponent>('./Pages/**/*.vue'),
        ),
    setup({ el, App, props, plugin }) {
        const app = createApp({ render: () => h(App, props) });
        app.component('AdminSidebar', AdminSidebar);
        app.component('SuperadminSidebar', AdminSidebar);
        app.component('AdminNavbar', AdminNavbar);
        app.component('AdminHeader', AdminNavbar);
        app.component('AdminFooter', AdminFooter);
        app.use(plugin)
            .use(ZiggyVue)
            .use(i18nVue, {
                lang: initialLang,
                resolve: (lang: string) => {
                    return dictionaries[lang] || dictionaries['id'];
                },
            })
            .mount(el);
    },
    progress: {
        color: '#4B5563',
    },
});

// Synchronize preview route changes with parent CMS Live Customizer if running inside an iframe
if (
    typeof window !== 'undefined' &&
    window.parent &&
    window.parent !== window
) {
    const notifyParentRoute = (targetUrl?: string) => {
        try {
            const currentUrl =
                targetUrl || window.location.pathname + window.location.search;
            const parsedUrl = new URL(currentUrl, window.location.origin);
            window.parent.postMessage(
                {
                    type: 'KWS_CMS_ROUTE_CHANGED',
                    pathname: parsedUrl.pathname,
                    search: parsedUrl.search,
                    url: parsedUrl.pathname + parsedUrl.search,
                },
                '*',
            );
        } catch {
            window.parent.postMessage(
                {
                    type: 'KWS_CMS_ROUTE_CHANGED',
                    pathname: window.location.pathname,
                    search: window.location.search,
                    url: window.location.pathname + window.location.search,
                },
                '*',
            );
        }
    };

    notifyParentRoute();
    router.on('navigate', (event: any) => {
        notifyParentRoute(event?.detail?.page?.url);
    });
    window.addEventListener('popstate', () => {
        notifyParentRoute();
    });
}

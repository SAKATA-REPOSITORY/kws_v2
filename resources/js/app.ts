import '../css/app.css';
import './bootstrap';

import en from '../../lang/en.json';
import id from '../../lang/id.json';
import su from '../../lang/su.json';

import { createInertiaApp } from '@inertiajs/vue3';
import { resolvePageComponent } from 'laravel-vite-plugin/inertia-helpers';
import { i18nVue } from 'laravel-vue-i18n';
import { createApp, DefineComponent, h } from 'vue';
import AdminFooter from './Components/AdminFooter.vue';
import AdminNavbar from './Components/AdminNavbar.vue';
import AdminSidebar from './Components/AdminSidebar.vue';
import { ZiggyVue } from '../../vendor/tightenco/ziggy';

const appName = import.meta.env.VITE_APP_NAME || 'Kumpulan Wargi Sukapura';
const siteSuffix = appName.includes('KWS') ? appName : `${appName} (KWS)`;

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

        const cleanTitle = title
            .replace(/\s*-\s*Kumpulan Wargi Sukapura\s*(\(KWS\))?$/i, '')
            .replace(/\s*-\s*KWS\s*(\(1920\))?$/i, '')
            .replace(/\s*\(1920\)$/i, '')
            .trim();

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

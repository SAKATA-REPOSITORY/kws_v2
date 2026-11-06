import '../css/app.css';
import './bootstrap';

import en from '../../lang/en.json';
import id from '../../lang/id.json';
import su from '../../lang/su.json';

import { createInertiaApp } from '@inertiajs/vue3';
import { resolvePageComponent } from 'laravel-vite-plugin/inertia-helpers';
import { i18nVue } from 'laravel-vue-i18n';
import { createApp, DefineComponent, h } from 'vue';
import { ZiggyVue } from '../../vendor/tightenco/ziggy';

const appName = import.meta.env.VITE_APP_NAME || 'KWS';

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
        if (!title) {
            return appName;
        }
        if (title.includes(appName) || title.includes('KWS')) {
            return title;
        }
        return `${title} - ${appName}`;
    },
    resolve: (name) =>
        resolvePageComponent(
            `./Pages/${name}.vue`,
            import.meta.glob<DefineComponent>('./Pages/**/*.vue'),
        ),
    setup({ el, App, props, plugin }) {
        createApp({ render: () => h(App, props) })
            .use(plugin)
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

import '../css/app.css';
import '../css/findme.css';


import { createInertiaApp } from '@inertiajs/vue3';
import { resolvePageComponent } from 'laravel-vite-plugin/inertia-helpers';
import { createApp, DefineComponent, h } from 'vue';
import { ZiggyVue } from '../../vendor/tightenco/ziggy';
import ActionPreloader from './Components/ActionPreloader.vue';
import ToastHost from './Components/FindMe/ToastHost.vue';

const appName = import.meta.env.VITE_APP_NAME || 'Laravel';

createInertiaApp({
    title: (title) => `${title} - ${appName}`,
    resolve: (name) =>
        resolvePageComponent(
            `./Pages/${name}.vue`,
            import.meta.glob<DefineComponent>('./Pages/**/*.vue'),
        ),
    setup({ el, App, props, plugin }) {
        createApp({ render: () => [h(App, props), h(ActionPreloader), h(ToastHost)] })
            .use(plugin)
            .use(ZiggyVue)
            .mount(el);

        const preloader = document.getElementById('findme-preloader');
        if (preloader) {
            requestAnimationFrame(() => {
                preloader.classList.add('gone');
                window.setTimeout(() => preloader.remove(), 500);
            });
        }
    },
    progress: {
        color: '#25D366',
    },
});

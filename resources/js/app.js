import '@fortawesome/fontawesome-free/css/all.min.css';
import { createApp, h } from 'vue';
import { createInertiaApp, Link } from '@inertiajs/vue3';
import { route as routeFn } from 'ziggy-js';
import AppLayout from './Layouts/AppLayout.vue';
import PublicLayout from './Layouts/PublicLayout.vue';
import ClientLayout from './Layouts/ClientLayout.vue';
import BranchLayout from './Layouts/BranchLayout.vue';

createInertiaApp({
    resolve: name => {
        const pages = import.meta.glob('./Pages/**/*.vue', { eager: true });
        const page = pages[`./Pages/${name}.vue`];
        if (!page) throw new Error(`Page not found: ${name}`);
        page.default.transition = page.default.transition || { name: 'page', mode: 'out-in' };
        if (name.startsWith('Auth/')) {
            page.default.layout = undefined;
        } else if (name.startsWith('Public/')) {
            page.default.layout = page.default.layout || PublicLayout;
        } else if (name.startsWith('Client/')) {
            page.default.layout = page.default.layout || ClientLayout;
        } else if (name.startsWith('Branch/')) {
            page.default.layout = page.default.layout || BranchLayout;
        } else {
            page.default.layout = page.default.layout || AppLayout;
        }
        return page;
    },
    setup({ el, App, props, plugin }) {
        const app = createApp({ render: () => h(App, props) });
        app.use(plugin);
        app.component('Link', Link);
        app.mixin({ methods: { route: routeFn } });
        app.mount(el);
    },
    progress: {
        color: '#D4A853',
    },
});

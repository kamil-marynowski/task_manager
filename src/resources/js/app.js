import '../css/app.css';
import '@tailwindplus/elements';
import { createInertiaApp } from '@inertiajs/vue3';
import { ZiggyVue } from '../../vendor/tightenco/ziggy';

createInertiaApp({
    withApp(app) {
        app.use(ZiggyVue);
    },
});

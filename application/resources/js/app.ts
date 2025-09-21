import '../css/app.css'; // <-- ADD THIS LINE
import './bootstrap';

import { createApp, h, ref, computed, provide } from 'vue';
import { createInertiaApp } from '@inertiajs/vue3';
import { resolvePageComponent } from 'laravel-vite-plugin/inertia-helpers';

import {
    create,
    NConfigProvider,
    NGlobalStyle,
    NMessageProvider,
    NDialogProvider,
    NNotificationProvider,
    NLoadingBarProvider,
    lightTheme,
    darkTheme,
    useOsTheme,
} from 'naive-ui';

import AppLayout from '@/Layouts/AppLayout.vue';

const appName = import.meta.env.VITE_APP_NAME || 'DocuSphere';

createInertiaApp({
    title: (title) => `${title} - ${appName}`,

    resolve: async (name) => {
        const page = await resolvePageComponent(`./Pages/${name}.vue`, import.meta.glob('./Pages/**/*.vue'));
        if (page.default.layout === undefined) {
            page.default.layout = AppLayout;
        }
        return page;
    },

    setup({ el, App, props, plugin }) {
        const app = createApp({
            setup() {
                const osThemeRef = useOsTheme();
                const currentTheme = ref<'light' | 'dark' | 'system'>('system');

                const naiveTheme = computed(() => {
                    if (currentTheme.value === 'dark') return darkTheme;
                    if (currentTheme.value === 'light') return lightTheme;
                    return osThemeRef.value === 'dark' ? darkTheme : lightTheme;
                });

                provide('theme-changer', currentTheme);

                const getThemeOverrides = () => {
                    return {
                        common: {
                            primaryColor: '#8b5cf6',
                            primaryColorHover: '#7c3aed',
                            primaryColorPressed: '#6d28d9',
                            primaryColorSuppl: '#7c3aed',
                            infoColor: '#8b5cf6',
                            infoColorHover: '#7c3aed',
                            infoColorPressed: '#6d28d9',
                            infoColorSuppl: '#7c3aed',
                            successColor: '#16a34a',
                            successColorHover: '#15803d',
                            successColorPressed: '#166534',
                            successColorSuppl: '#15803d',
                            warningColor: '#d97706',
                            warningColorHover: '#b45309',
                            warningColorPressed: '#92400e',
                            warningColorSuppl: '#b45309',
                            errorColor: '#dc2626',
                            errorColorHover: '#b91c1c',
                            errorColorPressed: '#991b1b',
                            errorColorSuppl: '#b91c1c',
                        },
                        Button: {
                            fontWeight: '600',
                        },
                    };
                };

                return () => h(NConfigProvider, {
                    theme: naiveTheme.value,
                    themeOverrides: getThemeOverrides(),
                }, {
                    default: () => [
                        h(NGlobalStyle),
                        h(NMessageProvider, null, {
                            default: () => h(NDialogProvider, null, {
                                default: () => h(NNotificationProvider, null, {
                                    default: () => h(NLoadingBarProvider, null, {
                                        default: () => h(App, props)
                                    })
                                })
                            })
                        })
                    ]
                });
            },
        });

        app.use(plugin);
        app.use(create());
        app.mount(el);
    },

    progress: {
        delay: 250,
        color: '#8b5cf6',
        includeCSS: true,
        showSpinner: false,
    },
});
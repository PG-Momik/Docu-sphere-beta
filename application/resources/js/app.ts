import './bootstrap';

import { createApp, h } from 'vue';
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
                            primaryColor: '#00bcd4',
                            primaryColorHover: '#00acc1',
                            primaryColorPressed: '#0097a7',
                            borderRadius: '8px',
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
        color: '#29d',
        includeCSS: true,
        showSpinner: false,
    },
});
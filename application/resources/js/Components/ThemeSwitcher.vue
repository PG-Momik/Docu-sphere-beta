<script setup lang="ts">
import { ref, inject, watch, onMounted, computed, h } from 'vue';
import { NButton, NIcon, NDropdown, NText } from 'naive-ui';
import { useOsTheme } from 'naive-ui';

type ThemeOption = 'light' | 'dark' | 'system';

// Inject the currentTheme ref
const currentTheme = inject<Ref<ThemeOption>>('theme-changer')!;
const osThemeRef = useOsTheme();

// Initialize theme on mount
onMounted(() => {
  const savedTheme = localStorage.getItem('theme') as ThemeOption;
  if (savedTheme) {
    currentTheme.value = savedTheme;
  }
  updateHtmlClass(currentTheme.value);
});

// Watch for theme changes
watch(currentTheme, (newTheme) => {
  localStorage.setItem('theme', newTheme);
  updateHtmlClass(newTheme);
});

// Watch for OS theme changes
watch(osThemeRef, () => {
  if (currentTheme.value === 'system') {
    updateHtmlClass('system');
  }
});

const updateHtmlClass = (theme: ThemeOption) => {
  const htmlEl = document.documentElement;
  const isDark = theme === 'dark' || (theme === 'system' && osThemeRef.value === 'dark');

  if (isDark) {
    htmlEl.classList.add('dark');
    htmlEl.classList.remove('light');
  } else {
    htmlEl.classList.add('light');
    htmlEl.classList.remove('dark');
  }
};

const dropdownOptions = [
  { label: 'Light', key: 'light' },
  { label: 'Dark', key: 'dark' },
  { label: 'System', key: 'system' },
];

const handleSelect = (key: string) => {
  currentTheme.value = key as ThemeOption;
};

const displayTheme = computed(() => {
  if (currentTheme.value === 'system') {
    return osThemeRef.value === 'dark' ? 'System (Dark)' : 'System (Light)';
  }
  return currentTheme.value.charAt(0).toUpperCase() + currentTheme.value.slice(1);
});

// Fixed icon rendering
const currentThemeIcon = computed(() => {
  let path = '';
  if (currentTheme.value === 'dark') {
    path = 'M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z';
  } else if (currentTheme.value === 'system') {
    path = 'M12 5V2M12 22V19M5 12H2M22 12H19M19.78 4.22L17.54 6.46M6.46 17.54L4.22 19.78M4.22 4.22L6.46 6.46M17.54 17.54L19.78 19.78M12 18A6 6 0 1 0 12 6A6 6 0 0 0 12 18z';
  } else {
    path = 'M12 16a4 4 0 1 0 0-8 4 4 0 0 0 0 8zM12 3v1M12 20v1M3 12h1M20 12h1M18.364 5.636l-.707.707M5.636 18.364l-.707.707M18.364 18.364l-.707-.707M5.636 5.636l-.707-.707';
  }

  return () => h(NIcon, null, {
    default: () => h('svg', {
      fill: 'none',
      stroke: 'currentColor',
      'stroke-width': '2',
      'stroke-linecap': 'round',
      'stroke-linejoin': 'round',
      viewBox: '0 0 24 24',
      width: '20',
      height: '20'
    }, [h('path', { d: path })])
  });
});
</script>

<template>
  <n-dropdown trigger="click" :options="dropdownOptions" @select="handleSelect">
    <n-button text>
      <template #icon>
        <component :is="currentThemeIcon()" />
      </template>
      <NText>{{ displayTheme }}</NText>
    </n-button>
  </n-dropdown>
</template>
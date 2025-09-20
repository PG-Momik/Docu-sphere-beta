<!-- resources/js/Components/TheHeader.vue -->
<script setup lang="ts">
import { ref, computed, inject, h } from 'vue';
import { usePage } from '@inertiajs/vue3';

import {
  NLayoutHeader,
  NSpace,
  NInput,
  NButton,
  NAvatar,
  NDropdown,
  NText,
  NIcon,
  useMessage,
  // Import ThemeSwitcher here if it's used in the header
  // ThemeSwitcher,
} from 'naive-ui';

// Import custom components used within the header
import ThemeSwitcher from '@/Components/ThemeSwitcher.vue'; // Ensure this path is correct

// Define props and emits for communication with AppLayout
const props = defineProps<{
  collapsed: boolean;
  sidebarWidth: number;
  collapseThreshold: number;
}>();

const emit = defineEmits(['toggle-collapse', 'new-document']);

// Inject Naive UI services if needed directly here
const message = useMessage();

// Get user data from page props
const page = usePage();
const user = computed(() => page.props.auth?.user);

// User dropdown options and handler
const userDropdownOptions = [
  { label: 'Profile', key: 'profile' },
  { label: 'Settings', key: 'settings' },
  { type: 'divider', key: 'divider-1' },
  { label: 'Logout', key: 'logout' },
];

function handleUserDropdownSelect(key: string) {
  if (key === 'logout') {
    message.info('Logging out...');
    // Example: router.post(route('logout'));
  } else {
    message.info(`Selected: ${key}`);
  }
}
</script>

<template>
  <n-layout-header bordered
                   class="h-16 flex items-center justify-between px-6 shadow-sm border-b border-border-gray
               bg-white dark:bg-gray-800 dark:border-gray-700 dark:text-gray-200"
  >
    <n-space align="center">
      <!-- Toggle Collapse Button - Emits event to parent -->
      <n-button text @click="emit('toggle-collapse')" class="mr-2">
        <n-icon size="20">
          <svg v-if="collapsed" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <path d="M4 6h16M4 12h16M4 18h16"/>
          </svg>
          <svg v-else xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <path d="M18 6L6 18M6 6l12 12"/>
          </svg>
        </n-icon>
      </n-button>
      <!-- Search Input -->
      <n-input placeholder="Search all docs..." size="small" style="width: 300px;" clearable class="rounded-md" />
    </n-space>

    <n-space align="center">
      <!-- New Document Button - Emits event to parent -->
      <n-button type="primary" size="small" class="rounded-md px-4 py-2" @click="emit('new-document')">
        New Document
      </n-button>

      <!-- Theme Switcher -->
      <ThemeSwitcher />

      <!-- User Dropdown -->
      <n-dropdown trigger="hover" :options="userDropdownOptions" @select="handleUserDropdownSelect">
        <n-avatar round size="small" src="https://07akioni.oss-cn-beijing.aliyuncs.com/07akioni.jpeg" class="cursor-pointer" />
      </n-dropdown>
      <NText strong class="text-gray-800 dark:text-gray-200">{{ user?.name || 'Guest' }}</NText>
    </n-space>
  </n-layout-header>
</template>

<style scoped>
/* Any specific header styles not easily done with Naive UI or utility classes */
</style>
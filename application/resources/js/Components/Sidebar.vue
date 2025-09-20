<!-- resources/js/Components/Sidebar.vue -->
<script setup lang="ts">
// Vue and Inertia imports
import { ref, computed, inject, h, PropType, VNode } from 'vue';
import { Link, usePage } from '@inertiajs/vue3';

// Naive UI Components
import {
  NLayoutSider,
  NMenu,
  NSpace,
  NInput,
  NText,
  NIcon,
  NBadge,
  NDivider,
  NButton,
  NLayout, // Used for overall layout structure
  NLayoutHeader, // Used for header structure
  NLayoutContent, // Used for main content area
  NLayoutFooter, // If you use it
  useMessage,
  useDialog,
  useNotification,
  useLoadingBar
} from 'naive-ui';

const props = defineProps<{
  collapsed: boolean;
  sidebarWidth: number;
  minWidth: number;
  maxWidth: number;
  collapseThreshold: number;
  menuOptions: MenuOption[]; // Receive menu options
}>();

// Emits to communicate state changes back up to AppLayout
const emit = defineEmits([
  'update:collapsed',
  'update:sidebarWidth',
  'start-resize',
  'stop-resize',
  'resize-sidebar'
]);

// --- Sidebar State Management ---
const isResizing = ref(false);

// Computed props for reactive binding with parent props
const currentCollapsedState = computed({
  get: () => props.collapsed,
  set: (value) => emit('update:collapsed', value)
});

const currentSidebarWidth = computed({
  get: () => props.sidebarWidth,
  set: (value) => emit('update:sidebarWidth', value)
});

// Auto-collapse logic derived from props
const autoCollapseActive = computed(() => currentSidebarWidth.value <= props.collapseThreshold);

// Resize Handlers
function startResize(e: MouseEvent) {
  isResizing.value = true;
  document.addEventListener('mousemove', resizeSidebar);
  document.addEventListener('mouseup', stopResize);
  e.preventDefault();
}

function resizeSidebar(e: MouseEvent) {
  if (!isResizing.value) return;

  let newWidth = e.clientX;
  if (newWidth < props.minWidth) newWidth = props.minWidth;

  currentSidebarWidth.value = newWidth;
  // Auto-collapse if width goes below the threshold
  currentCollapsedState.value = newWidth <= props.collapseThreshold;
}

function stopResize() {
  isResizing.value = false;
  document.removeEventListener('mousemove', resizeSidebar);
  document.removeEventListener('mouseup', stopResize);
}

// --- Menu and User Interaction Handlers ---
const handleMenuUpdate = (key: string, item: MenuOption) => {
  if (item.url) {
    console.log(`Navigating to: ${item.url}`);
    // Implement actual navigation logic here if needed
    // For example, if you inject the router: router.push(item.url);
  }
};

// Note: User dropdown handler is in AppLayout as it's in the header.
</script>

<template>
  <!-- NLayoutSider is the core container for the sidebar -->
  <n-layout-sider
      bordered
      class="shadow-sm border-r border-border-gray bg-white dark:bg-gray-800 dark:border-gray-700 dark:text-gray-200 relative transition-all duration-150"
      :style="{ width: collapsed ? minWidth + 'px' : sidebarWidth + 'px' }"
      :collapsed="collapsed"
      :collapsed-width="minWidth"
      :native-scrollbar="false"
      collapse-mode="width"
      @update:collapsed="currentCollapsedState = $event"
      :width="Math.min(currentSidebarWidth, maxWidth)"
  >
    <div class="flex items-center justify-between h-16 p-4 border-b border-border-gray dark:border-gray-700">
      <div class="flex items-center">
        <img v-if="!collapsed" src="/img/logo-full.svg" alt="DocuSphere Logo" class="h-8 flex-shrink-0 cursor-pointer"/>
        <img v-else src="/img/logo.svg" alt="DocuSphere Logo" class="h-8 flex-shrink-0 cursor-pointer"/>
      </div>
    </div>

    <!-- Search -->
    <div class="px-4 py-2" v-if="!collapsed">
      <n-input placeholder="Search Docs..." size="small" clearable class="rounded-md" />
    </div>

    <!-- Menu -->
    <n-menu
        :collapsed="collapsed"
        :collapsed-width="minWidth"
        :collapsed-icon-size="22"
        :options="menuOptions"
        :default-expanded-keys="['project-phoenix']"
        @update:value="handleMenuUpdate"
        class="pt-2"
        key-field="key"
        label-field="label"
        children-field="children"
    >
      <!-- Customizing Menu Item Rendering -->
      <template #option="{ node: item }">
        <template v-if="item.type === 'divider'">
          <n-divider class="my-2" />
        </template>
        <template v-else-if="!item.children">
          <!-- Leaf node: a direct link -->
          <Link
              :href="item.url || '#'"
              class="flex items-center gap-3 px-4 py-2 rounded-md transition-colors duration-150
                               text-text-muted dark:text-gray-300
                               hover:bg-primary-50 dark:hover:bg-gray-700
                               hover:text-primary-600 dark:hover:text-primary-400"
              :class="{
                            'bg-primary-50 text-primary-600 font-medium dark:bg-gray-700 dark:text-primary-400': item.url && $page.url === item.url,
                            'opacity-50 cursor-not-allowed': item.disabled
                        }"
              :disabled="item.disabled"
          >
            <component :is="item.icon" />
            <!-- Show label only if not collapsed AND sidebar is wide enough -->
            <span v-if="!collapsed && sidebarWidth > collapseThreshold">{{ item.label }}</span>
          </Link>
        </template>
        <template v-else>
          <!-- Parent node: just shows label (or label + icon if not collapsed) -->
          <div class="flex items-center gap-3 px-4 py-2"
               :class="{ 'hover:bg-primary-50 dark:hover:bg-gray-700 rounded-md': !collapsed && sidebarWidth > collapseThreshold }"
          >
            <component :is="item.icon" />
            <!-- Show label only if not collapsed AND sidebar is wide enough -->
            <span v-if="!collapsed && sidebarWidth > collapseThreshold" class="font-medium text-gray-800 dark:text-gray-100">{{ item.label }}</span>
          </div>
        </template>
      </template>
    </n-menu>

    <!-- Drag handle for resizing -->
    <div
        class="absolute top-0 right-0 h-full w-1 cursor-ew-resize z-50 hover:bg-gray-300 dark:hover:bg-gray-600"
        @mousedown="startResize"
    >
    </div>

  </n-layout-sider>
</template>

<style scoped>
/* Specific styles for the sidebar component */
/* The drag handle's positioning is handled by absolute positioning relative to the NLayoutSider */
</style>
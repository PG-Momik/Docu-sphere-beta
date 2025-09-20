<!-- resources/js/Components/Sidebar.vue -->
<script setup lang="ts">
import { ref, computed, h } from 'vue';
import { Link } from '@inertiajs/vue3';
import { NLayoutSider, NMenu, NDivider, NInput } from 'naive-ui';
import {MenuOption} from "@/Types";

const props = defineProps<{
  collapsed: boolean;
  sidebarWidth: number;
  minWidth: number;
  maxWidth: number;
  collapseThreshold: number;
  menuOptions: MenuOption[];
}>();

const emit = defineEmits([
  'update-collapsed',
  'update-sidebarWidth',
  'start-resize',
  'stop-resize'
]);

const currentCollapsedState = computed({
  get: () => props.collapsed,
  set: (val) => emit('update-collapsed', val)
});

const currentSidebarWidth = computed({
  get: () => props.sidebarWidth,
  set: (val) => emit('update-sidebarWidth', val)
});

const isResizing = ref(false);

function startResize(e: MouseEvent) {
  isResizing.value = true;
  emit('start-resize', e);
}
</script>

<template>
  <n-layout-sider
      bordered
      class="shadow-sm border-r border-border-gray bg-white dark:bg-gray-800 dark:border-gray-700 dark:text-gray-200 relative transition-all duration-150"
      :style="{ width: collapsed ? minWidth + 'px' : sidebarWidth + 'px' }"
      :collapsed="collapsed"
      :collapsed-width="minWidth"
      :native-scrollbar="false"
      collapse-mode="width"
      @update-collapsed="currentCollapsedState = $event"
      :width="Math.min(currentSidebarWidth, maxWidth)"
  >
    <!-- Logo -->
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
        key-field="key"
        label-field="label"
        children-field="children"
        class="pt-2"
    >
      <template #option="{ node: item }">
        <!-- Divider -->
        <template v-if="item.type === 'divider'">
          <n-divider class="my-2" />
        </template>

        <!-- Leaf (clickable link) -->
        <template v-else-if="!item.children">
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
          >
            <component :is="item.icon" />
            <span v-if="!collapsed && sidebarWidth > collapseThreshold">{{ item.label }}</span>
          </Link>
        </template>

        <!-- Parent (folder/group) -->
        <template v-else>
          <div class="flex items-center gap-3 px-4 py-2"
               :class="{ 'hover:bg-primary-50 dark:hover:bg-gray-700 rounded-md': !collapsed && sidebarWidth > collapseThreshold }">
            <component :is="item.icon" />
            <span v-if="!collapsed && sidebarWidth > collapseThreshold" class="font-medium text-gray-800 dark:text-gray-100">{{ item.label }}</span>
          </div>
        </template>
      </template>
    </n-menu>

    <!-- Resize handle -->
    <div
        class="absolute top-0 right-0 h-full w-1 cursor-ew-resize z-50 hover:bg-gray-300 dark:hover:bg-gray-600"
        @mousedown="startResize"
    />
  </n-layout-sider>
</template>

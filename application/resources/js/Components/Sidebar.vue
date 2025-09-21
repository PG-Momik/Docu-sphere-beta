<!-- resources/js/Components/Sidebar.vue -->
<script setup lang="ts">
import { ref, computed, h } from 'vue';
import { Link, usePage } from '@inertiajs/vue3';
import { NLayoutSider, NMenu, NDivider, NInput } from 'naive-ui';
import {MenuOption} from "@/Types";
import NewDocumentModal from '@/Components/App/NewDocumentModal.vue';
import {Add as AddIcon} from '@vicons/ionicons5'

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

const page = usePage(); // <-- 2. Get page instance
const showNewDocumentModal = ref(false); // <-- 3. Add state for the modal
const searchQuery = ref('');

const activeKey = computed(() => {
  const currentUrl = page.url;
  if (currentUrl.startsWith('/documents/')) {
    const docId = currentUrl.split('/')[2];
    return `doc-${docId}`;
  }
  const matchedOption = props.menuOptions.find(opt => opt.url === currentUrl);
  return matchedOption ? matchedOption.key : '';
});


function renderMenuLabel(option: MenuOption) {
  if (option.url) {
    return h(Link, { href: option.url }, { default: () => option.label });
  }
  // For non-clickable items (folders), just render the label
  return option.label;
}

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

function filterDocumentsAndFolders(items: MenuOption[], query: string): MenuOption[] {
  const lowerCaseQuery = query.toLowerCase();

  return items.reduce((acc, item) => {
    if (item.type !== 'document' && item.type !== 'folder') {
      return acc;
    }

    const labelMatches = item.label.toLowerCase().includes(lowerCaseQuery);
    const filteredChildren = item.children ? filterDocumentsAndFolders(item.children, query) : [];

    if (labelMatches || filteredChildren.length > 0) {
      acc.push({
        ...item,
        // --- THE FIX IS HERE ---
        // Only add a `children` property if the item is a folder.
        // For documents, it will be `undefined`, which is correct.
        children: item.type === 'folder' ? filteredChildren : undefined,
      });
    }

    return acc;
  }, [] as MenuOption[]);
}

const filteredMenuOptions = computed(() => {
  const query = searchQuery.value.trim();
  if (!query) {
    return props.menuOptions;
  }

  const specialViewsTop = props.menuOptions.filter(item => item.type === 'special-view' && ['recent-docs', 'my-drafts', 'starred-items'].includes(item.key));
  const specialViewsBottom = props.menuOptions.filter(item => item.type === 'special-view' && ['all-tags', 'trash', 'settings'].includes(item.key));
  const documentsAndFolders = props.menuOptions.filter(item => item.type === 'document' || item.type === 'folder');

  const filteredDocs = filterDocumentsAndFolders(documentsAndFolders, query);

  // 3. Reconstruct the full menu, keeping the static items and adding the filtered results.
  return [
    ...specialViewsTop,
    { type: 'divider', key: 'divider-1' },
    ...filteredDocs,
    { type: 'divider', key: 'divider-2' },
    ...specialViewsBottom,
  ];
});

</script>

<template>
  <n-layout-sider
      bordered
      class="shadow-sm border-r border-border-gray bg-light-bg dark:bg-gray-800 dark:border-gray-700 dark:text-gray-200 relative transition-all duration-150"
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

    <div class="p-2 bt-3">
    <NButton
        strong
        secondary
        type="primary"
        class="w-full"
        @click="showNewDocumentModal = true"
    >
      <template #icon>
        <NIcon :component="AddIcon" />
      </template>
      <span v-if="!collapsed">New Document</span>
    </NButton>
    </div>


    <!-- Search -->
    <div class="px-2" v-if="!collapsed">
      <n-input
          v-model:value="searchQuery"
          placeholder="Search..."
          size="small"
          clearable
      />
    </div>

    <!-- Menu -->
    <n-menu
        :collapsed="collapsed"
        :collapsed-width="minWidth"
        :collapsed-icon-size="22"
        :options="filteredMenuOptions"
        :value="activeKey"
        :render-label="renderMenuLabel"
        :default-expanded-keys="['project-iati']"
        key-field="key"
        label-field="label"
        children-field="children"
        class="pt-2"
    />

    <!-- Resize handle -->
    <div
        class="absolute top-0 right-0 h-full w-1 cursor-ew-resize z-50 hover:bg-gray-300 dark:hover:bg-gray-600"
        @mousedown="startResize"
    />

    <NewDocumentModal v-model:show="showNewDocumentModal" />
  </n-layout-sider>
</template>

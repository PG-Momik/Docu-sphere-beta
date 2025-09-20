<!-- resources/js/Layouts/AppLayout.vue -->
<script setup lang="ts">
// Vue and Inertia imports
import { ref, computed, h, VNode } from 'vue';
import { Head, usePage } from '@inertiajs/vue3';

// Naive UI Components
import {
  NLayout,
  NLayoutContent,
  NLayoutFooter,
  NSpace,
  NInput,
  NText,
  NIcon,
  useMessage,
  useDialog,
  useNotification,
  useLoadingBar, NBadge
} from 'naive-ui';


import {
  FolderOutline as FolderIcon,
  DocumentTextOutline as DocumentIcon,
  SettingsOutline as SettingsIcon,
  StarOutline as StarIcon,
  TrashOutline as TrashIcon,
  PencilOutline as DraftIcon,
  ShuffleOutline as RecentIcon,
  Pricetag as TagsIcon
} from '@vicons/ionicons5';

import Sidebar from '@/Components/Sidebar.vue';
import TheHeader from '@/Components/TheHeader.vue';

// --- AppLayout State Management ---
const sidebarCollapsed = ref(false);
const sidebarWidth = ref(260);
const minWidth = 72;
const maxWidth = 800;
const collapseThreshold = 120;
const isResizing = ref(false);

// User data from Inertia props
const page = usePage();
const user = computed(() => page.props.auth?.user);

interface MenuOption {
  label: string;
  key: string;
  url?: string;
  children?: MenuOption[];
  icon?: () => VNode;
  disabled?: boolean;
  badge?: number;
  type?: 'folder' | 'document' | 'special-view' | 'external-link' | 'divider';
}

function renderIcon(iconComponent: Component, badge?: number) {
  return () => h(NBadge, { value: badge, 'show-zero': false, dot: false, max: 99, offset: [10, -5] }, {
    default: () => h(NIcon, { size: 20 }, { default: () => h(iconComponent) })
  });
}

const menuOptionsData = [
  { label: 'Recent Documents', key: 'recent-docs', url: '/dashboard/recent', icon: renderIcon(RecentIcon), type: 'special-view' },
  { label: 'My Drafts', key: 'my-drafts', url: '/dashboard/drafts', icon: renderIcon(DraftIcon, 3), type: 'special-view', badge: 3 },
  { label: 'Starred Items', key: 'starred-items', url: '/dashboard/starred', icon: renderIcon(StarIcon), type: 'special-view' },
  { type: 'divider', key: 'divider-1' },
  {
    label: 'Project Phoenix (Active)', key: 'project-phoenix',
    icon: renderIcon(FolderIcon), type: 'folder',
    children: [
      { label: 'Requirements', key: 'project-phoenix-requirements', icon: renderIcon(FolderIcon), type: 'folder',
        children: [
          { label: 'User Stories', key: 'user-stories', url: '/project/phoenix/requirements/user-stories', icon: renderIcon(DocumentIcon) },
          { label: 'Functional Specs V1', key: 'functional-specs-v1', url: '/project/phoenix/requirements/functional-specs-v1', icon: renderIcon(DocumentIcon) },
          { label: 'Design Mockups', key: 'design-mockups', url: '/project/phoenix/requirements/design-mockups', icon: renderIcon(DocumentIcon) },
        ]
      },
      { label: 'Backend Architecture', key: 'backend-architecture', icon: renderIcon(FolderIcon), type: 'folder',
        children: [
          { label: 'DB Schema v2.1', key: 'db-schema-v2-1', url: '/project/phoenix/backend/db-schema', icon: renderIcon(DocumentIcon) },
          { label: 'API Endpoints', key: 'api-endpoints', url: '/project/phoenix/api-endpoints', icon: renderIcon(DocumentIcon) },
        ]
      },
      { label: 'Frontend Integration Guide', key: 'frontend-integration', url: '/project/phoenix/frontend-guide', icon: renderIcon(DocumentIcon), disabled: true },
    ]
  },
  {
    label: 'Project Hydra (Archived)', key: 'project-hydra',
    icon: renderIcon(FolderIcon), type: 'folder',
    children: [
      { label: 'Final Report Q2 2024', key: 'hydra-report', url: '/project/hydra/report', icon: renderIcon(DocumentIcon) },
    ]
  },
  { type: 'divider', key: 'divider-2' },
  {
    label: 'Company Knowledge Base', key: 'company-kb-category',
    icon: renderIcon(FolderIcon), type: 'folder',
    children: [
      { label: 'Internal Handbook', key: 'internal-handbook', icon: renderIcon(FolderIcon), type: 'folder',
        children: [
          { label: 'HR Policies', key: 'hr-policies', url: '/company/handbook/hr', icon: renderIcon(DocumentIcon) },
          { label: 'IT Support Guides', key: 'it-guides', url: '/company/handbook/it', icon: renderIcon(DocumentIcon) },
        ]
      },
    ]
  },
  { type: 'divider', key: 'divider-3' },
  { label: 'All Tags', key: 'all-tags', url: '/tags', icon: renderIcon(TagsIcon), type: 'special-view' },
  { label: 'Trash', key: 'trash', url: '/trash', icon: renderIcon(TrashIcon), type: 'special-view' },
  { label: 'Settings', key: 'settings', url: '/settings', icon: renderIcon(SettingsIcon), type: 'special-view' },
];

// --- Event Handlers from Child Components ---

// Handles collapse/expand state changes from Sidebar or Header
function handleToggleCollapse() {
  sidebarCollapsed.value = !sidebarCollapsed.value;
  if (!sidebarCollapsed.value && sidebarWidth.value <= collapseThreshold) {
    sidebarWidth.value = 260;
  }
}

// Handles resize start/stop events from Sidebar
function handleStartResize(e: MouseEvent) {
  isResizing.value = true;
  document.addEventListener('mousemove', resizeSidebar);
  document.addEventListener('mouseup', stopResize);
  e.preventDefault();
}

function resizeSidebar(e: MouseEvent) {
  if (!isResizing.value) return;

  let newWidth = e.clientX;
  if (newWidth < minWidth) newWidth = minWidth;

  sidebarWidth.value = newWidth;
  sidebarCollapsed.value = sidebarWidth.value <= collapseThreshold;
}

function stopResize() {
  isResizing.value = false;
  document.removeEventListener('mousemove', resizeSidebar);
  document.removeEventListener('mouseup', stopResize);
}

// Handler for the header's "New Document" button
function handleNewDocument() {
  alert('New Document clicked!');
  // Logic to open a modal or navigate to a new document page
}

</script>

<template>
  <Head :title="page.props.title || 'DocuSphere'" />

  <!-- Overall Layout -->
  <n-layout has-sider class="bg-light-gray dark:bg-gray-900 min-h-screen" style="height: 100vh">
    <!-- Left Sidebar Component -->
    <Sidebar
        :collapsed="sidebarCollapsed"
        :sidebarWidth="sidebarWidth"
        :minWidth="minWidth"
        :maxWidth="maxWidth"
        :collapseThreshold="collapseThreshold"
        :menuOptions="menuOptionsData"
        @update:collapsed="sidebarCollapsed = $event"
        @update:sidebarWidth="sidebarWidth = $event"
        @start-resize="handleStartResize"
        @stop-resize="stopResize"
    />

    <n-layout>
      <!-- Top Header Component -->
      <TheHeader
          :collapsed="sidebarCollapsed"
          :sidebarWidth="sidebarWidth"
          :collapseThreshold="collapseThreshold"
          @toggle-collapse="handleToggleCollapse"
          @new-document="handleNewDocument"
      />

      <!-- Main Content Area -->
      <n-layout-content :native-scrollbar="false" content-style="padding: 24px;" class="bg-light-gray dark:bg-gray-900 dark:text-gray-100">
        <slot />
      </n-layout-content>
    </n-layout>
  </n-layout>
</template>

<style scoped>
/* No specific AppLayout styles needed here if everything is in Sidebar and Header */
</style>
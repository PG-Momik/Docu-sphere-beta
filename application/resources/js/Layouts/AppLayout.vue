<script setup lang="ts">
import { NBadge, NIcon, NLayout, NLayoutContent } from 'naive-ui';
import {
  DocumentTextOutline as DocumentIcon,
  FolderOutline as FolderIcon,
  PencilOutline as DraftIcon,
  Pricetag as TagsIcon,
  SettingsOutline as SettingsIcon,
  ShuffleOutline as RecentIcon,
  StarOutline as StarIcon,
  TrashOutline as TrashIcon
} from '@vicons/ionicons5';
import Sidebar from '@/Components/Sidebar.vue';
import TheHeader from '@/Components/TheHeader.vue';
import {Head, usePage} from '@inertiajs/vue3';
import {computed, h, ref, Component} from 'vue';
import {Document} from "@/Types";


const page = usePage();


const sidebarCollapsed = ref(false);
const sidebarWidth = ref(260);
const isResizing = ref(false);

const minWidth = 72;
const maxWidth = 500;
const collapseThreshold = 120;

// --- EVENT HANDLERS: All logic now lives here ---
function handleToggleCollapse() {
  sidebarCollapsed.value = !sidebarCollapsed.value;
  // If we un-collapse, and it's too small, reset to a sensible default.
  if (!sidebarCollapsed.value && sidebarWidth.value < collapseThreshold) {
    sidebarWidth.value = 260;
  }
}

function startResize(e: MouseEvent) {
  isResizing.value = true;
  document.body.style.cursor = 'col-resize';
  document.body.style.userSelect = 'none';
  window.addEventListener('mousemove', handleResize);
  window.addEventListener('mouseup', stopResize);
}

function handleResize(e: MouseEvent) {
  if (!isResizing.value) return;

  let newWidth = e.clientX;
  if (newWidth < minWidth) newWidth = minWidth;
  if (newWidth > maxWidth) newWidth = maxWidth;

  sidebarWidth.value = newWidth;
  sidebarCollapsed.value = newWidth <= collapseThreshold;
}

function stopResize() {
  isResizing.value = false;
  document.body.style.cursor = '';
  document.body.style.userSelect = '';
  window.removeEventListener('mousemove', handleResize);
  window.removeEventListener('mouseup', stopResize);
}

// Clean up event listeners when the component is unmounted
onUnmounted(() => {
  window.removeEventListener('mousemove', handleResize);
  window.removeEventListener('mouseup', stopResize);
});

// --- MENU GENERATION LOGIC (Your existing code is perfect) ---
function renderIcon(iconComponent: Component) {
  return () => h(NIcon, { size: 20 }, { default: () => h(iconComponent) });
}

function transformDocumentsToMenuOptions(documents: Document[]): MenuOption[] {
  return documents.map(doc => {
    const isFolder = doc.is_folder;
    const children = doc.recursive_children;
    return {
      label: doc.title,
      key: `doc-${doc.id}`,
      url: `/documents/${doc.id}`,
      icon: renderIcon(isFolder ? FolderIcon : DocumentIcon),
      type: isFolder ? 'folder' : 'document',
      disabled: doc.disabled,
      children: children && children.length > 0 ? transformDocumentsToMenuOptions(children) : undefined,
    };
  });
}

const menuOptions = computed(() => {
  const documentTree = (page.props.documentTree || []) as Document[];
  const draftCount = (page.props.draftCount || 0) as number;

  const specialViewsTop = [
    {label: 'Recent Documents', key: 'recent-docs', url: '/dashboard/recent', icon: renderIcon(RecentIcon), type: 'special-view'},
    {label: 'Starred Items', key: 'starred-items', url: '/dashboard/starred', icon: renderIcon(StarIcon), type: 'special-view'},
  ];
  const specialViewsBottom = [
    {label: 'All Tags', key: 'all-tags', url: '/tags', icon: renderIcon(TagsIcon), type: 'special-view'},
    {label: 'Trash', key: 'trash', url: '/trash', icon: renderIcon(TrashIcon), type: 'special-view'},
    {label: 'Settings', key: 'settings', url: '/settings', icon: renderIcon(SettingsIcon), type: 'special-view'},
  ];
  const dynamicDocumentItems = transformDocumentsToMenuOptions(documentTree);
  return [
    ...specialViewsTop,
    { type: 'divider', key: 'divider-1' },
    ...dynamicDocumentItems,
    { type: 'divider', key: 'divider-2' },
    ...specialViewsBottom,
  ];
});
</script>

<template>
  <Head :title="page.props.title || 'DocuSphere'" />
  <n-layout has-sider class="bg-light-bg dark:bg-dark-bg min-h-screen" style="height: 100vh;">
    <Sidebar
        :collapsed="sidebarCollapsed"
        :width="sidebarWidth"
        :minWidth="minWidth"
        :menuOptions="menuOptions"
        @start-resize="startResize"
     :collapse-threshold="collapseThreshold" :max-width="maxWidth" :sidebar-width="sidebarWidth"/>
    <n-layout>
      <TheHeader
          :collapsed="sidebarCollapsed"
          @toggle-collapse="handleToggleCollapse"
       :collapse-threshold="collapseThreshold" :sidebar-width="sidebarWidth"/>
      <n-layout-content :native-scrollbar="false" content-style="padding: 24px;">
        <slot />
      </n-layout-content>
    </n-layout>
  </n-layout>
</template>
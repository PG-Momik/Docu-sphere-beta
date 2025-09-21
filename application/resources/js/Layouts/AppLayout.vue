<script setup lang="ts">
import {NBadge, NIcon, NLayout, NLayoutContent} from 'naive-ui'; // Minimal Naive UI needed here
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

console.log('page.props.documentTree')
console.log(page.props.documentTree)
const sidebarCollapsed = ref(false);
const sidebarWidth = ref(260);
const isResizing = ref(false);

const minWidth = 72;
const maxWidth = 800;
const collapseThreshold = 120;


function renderIcon(iconComponent: Component, badge?: number) {
  return () => h(NBadge, {value: badge, 'show-zero': false, dot: false, max: 99, offset: [10, -5]}, {
    default: () => h(NIcon, {size: 20}, {default: () => h(iconComponent)})
  });
}

function transformDocumentsToMenuOptions(documents: Document[]): any[] {
  return documents.map(doc => {
    const isFolder = doc.is_folder;
    // NOTE: When Laravel eager-loads relationships and serializes to JSON,
    // it converts camelCase (recursiveChildren) to snake_case (recursive_children).
    const children = doc.recursive_children; // <-- THE FIX IS HERE

    return {
      label: doc.title,
      key: `doc-${doc.id}`,
      url: `/documents/${doc.id}`,
      icon: renderIcon(isFolder ? FolderIcon : DocumentIcon),
      type: isFolder ? 'folder' : 'document',
      disabled: doc.disabled,
      // Recursively call the function with the correct children array
      children: children && children.length > 0 ? transformDocumentsToMenuOptions(children) : undefined,
    };
  });
}


const menuOptions = computed(() => {
  const documentTree = (page.props.documentTree || []) as Document[];
  const draftCount = (page.props.draftCount || 0) as number;

  const specialViewsTop = [
    {label: 'Recent Documents', key: 'recent-docs', url: '/dashboard/recent', icon: renderIcon(RecentIcon), type: 'special-view'},
    {label: 'My Drafts', key: 'my-drafts', url: '/dashboard/drafts', icon: () => h(NBadge, { value: draftCount, max: 99, offset: [10, -5] }, { default: () => h(NIcon, { size: 20 }, { default: () => h(DraftIcon) }) }), type: 'special-view'},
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
    {type: 'divider', key: 'divider-1'},
    ...dynamicDocumentItems,
    {type: 'divider', key: 'divider-2'},
    ...specialViewsBottom,
  ];
});


console.log('menuOptions', menuOptions);
// --- Event Handlers from Child Components ---
function handleToggleCollapse() {
  sidebarCollapsed.value = !sidebarCollapsed.value;
  if (!sidebarCollapsed.value && sidebarWidth.value <= collapseThreshold) {
    sidebarWidth.value = 260;
  }
}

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
  // Apply max width limit if you defined one
  if (newWidth > maxWidth) newWidth = maxWidth;

  sidebarWidth.value = newWidth;
  sidebarCollapsed.value = sidebarWidth.value <= collapseThreshold;
}

function stopResize() {
  isResizing.value = false;
  document.removeEventListener('mousemove', resizeSidebar);
  document.removeEventListener('mouseup', stopResize);
}

function handleNewDocument() {
  alert('New Document clicked!');
}

</script>
<template>
  <Head :title="page.props.title || 'DocuSphere'"/>
  <n-layout has-sider class="bg-light-bg dark:bg-gray-900 min-h-screen" style="height: 100vh">
    <!-- Left Sidebar Component -->
    <Sidebar
        :collapsed="sidebarCollapsed"
        :sidebarWidth="sidebarWidth"
        :minWidth="minWidth"
        :maxWidth="maxWidth"
        :collapseThreshold="collapseThreshold"
        :menuOptions="menuOptions"
        @update-collapsed="sidebarCollapsed = $event"
        @update-sidebarWidth="sidebarWidth = $event"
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
      <n-layout-content :native-scrollbar="false" content-style="padding: 24px;"  class="bg-light-bg dark:bg-gray-900 dark:text-gray-100">
        <slot/>
      </n-layout-content>
    </n-layout>

  </n-layout>
</template>


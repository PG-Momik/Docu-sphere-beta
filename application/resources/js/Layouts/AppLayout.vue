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
import {computed, h, ref} from 'vue';


const page = usePage();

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


const menuOptionsData = [
  {
    label: 'Recent Documents',
    key: 'recent-docs',
    url: '/dashboard/recent',
    icon: renderIcon(RecentIcon),
    type: 'special-view'
  },
  {
    label: 'My Drafts',
    key: 'my-drafts',
    url: '/dashboard/drafts',
    icon: renderIcon(DraftIcon, page.props.draftCount),
    type: 'special-view',
    badge: page.props.draftCount
  },
  {
    label: 'Starred Items',
    key: 'starred-items',
    url: '/dashboard/starred',
    icon: renderIcon(StarIcon),
    type: 'special-view'
  },
  {type: 'divider', key: 'divider-1'},
  {
    label: 'Project IATI (Active)', key: 'project-iati',
    icon: renderIcon(FolderIcon), type: 'folder',
    children: [
      {
        label: 'Requirements', key: 'project-iati-requirements', icon: renderIcon(FolderIcon), type: 'folder',
        children: [
          {
            label: 'User Stories',
            key: 'user-stories',
            url: '/project/iati/requirements/user-stories',
            icon: renderIcon(DocumentIcon)
          },
          {
            label: 'Functional Specs V1',
            key: 'functional-specs-v1',
            url: '/project/iati/requirements/functional-specs-v1',
            icon: renderIcon(DocumentIcon)
          },
          {
            label: 'Design Mockups',
            key: 'design-mockups',
            url: '/project/iati/requirements/design-mockups',
            icon: renderIcon(DocumentIcon)
          },
        ]
      },
      {
        label: 'Backend Architecture', key: 'backend-architecture', icon: renderIcon(FolderIcon), type: 'folder',
        children: [
          {
            label: 'DB Schema v2.1',
            key: 'db-schema-v2-1',
            url: '/project/iati/backend/db-schema',
            icon: renderIcon(DocumentIcon)
          },
          {
            label: 'API Endpoints',
            key: 'api-endpoints',
            url: '/project/iati/api-endpoints',
            icon: renderIcon(DocumentIcon)
          },
        ]
      },
      {
        label: 'Frontend Integration Guide',
        key: 'frontend-integration',
        url: '/project/iati/frontend-guide',
        icon: renderIcon(DocumentIcon),
        disabled: true
      },
    ]
  },
  {
    label: 'Project: CSC (Archived)', key: 'project-CSC',
    icon: renderIcon(FolderIcon), type: 'folder',
    children: [
      {label: 'Final Report Q2 2024', key: 'CSC-report', url: '/project/CSC/report', icon: renderIcon(DocumentIcon)},
    ]
  },
  {type: 'divider', key: 'divider-2'},
  {
    label: 'YI General Docs', key: 'company-kb-category',
    icon: renderIcon(FolderIcon), type: 'folder',
    children: [
      {label: 'HR Policies', key: 'hr-policies', url: '/company/handbook/hr', icon: renderIcon(DocumentIcon)},
      {label: 'IT Support Guides', key: 'it-guides', url: '/company/handbook/it', icon: renderIcon(DocumentIcon)},
    ]
  },
  {type: 'divider', key: 'divider-3'},
  {label: 'All Tags', key: 'all-tags', url: '/tags', icon: renderIcon(TagsIcon), type: 'special-view'},
  {label: 'Trash', key: 'trash', url: '/trash', icon: renderIcon(TrashIcon), type: 'special-view'},
  {label: 'Settings', key: 'settings', url: '/settings', icon: renderIcon(SettingsIcon), type: 'special-view'},
];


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
  <n-layout has-sider class="bg-light-gray dark:bg-gray-900 min-h-screen" style="height: 100vh">
    <!-- Left Sidebar Component -->
    <Sidebar
        :collapsed="sidebarCollapsed"
        :sidebarWidth="sidebarWidth"
        :minWidth="minWidth"
        :maxWidth="maxWidth"
        :collapseThreshold="collapseThreshold"
        :menuOptions="menuOptionsData"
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
      <n-layout-content :native-scrollbar="false" content-style="padding: 24px;"  class="bg-light-gray dark:bg-gray-900 dark:text-gray-100">
        <slot/>
      </n-layout-content>
    </n-layout>



  </n-layout>
</template>
<style scoped>
/* No specific AppLayout styles needed here if everything is in Sidebar and Header */
</style>
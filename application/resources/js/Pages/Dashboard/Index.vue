<script setup lang="ts">
import { Head, Link, router } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';
import { NButton, NIcon, NCard } from 'naive-ui';
import {
  DocumentTextOutline as DocumentIcon,
  FolderOutline as FolderIcon,
  AddOutline as AddIcon,
  SearchOutline as SearchIcon,
} from '@vicons/ionicons5';

defineOptions({ layout: AppLayout });

interface RecentDocument {
  id: number;
  title: string;
  parent_path: string;
  updated_at_for_humans: string;
}
interface StarredItem {
  id: number;
  title: string;
  is_folder: boolean;
}

const props = defineProps<{
  recentDocuments: RecentDocument[];
  starredItems: StarredItem[];
}>();

function createNew(isFolder: boolean) {
  router.get('/documents/create', { is_folder: isFolder });
}
</script>

<template>
  <Head title="Dashboard" />

  <div class="space-y-10">
    <!-- Welcome Header -->
    <div>
      <h1 class="text-3xl font-bold text-gray-800 dark:text-gray-100">Workspace</h1>
      <p class="mt-2 text-gray-500 dark:text-gray-400">Your central hub for documents and projects.</p>
    </div>

    <!-- Section 1: Quick Actions -->
    <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
      <button @click="createNew(false)" class="action-card">
        <n-icon :component="AddIcon" size="24" class="text-primary-500"/>
        <span class="font-medium">New Document</span>
      </button>
      <button @click="createNew(true)" class="action-card">
        <n-icon :component="FolderIcon" size="24" class="text-primary-500"/>
        <span class="font-medium">New Folder</span>
      </button>
      <Link href="/dashboard/recent" class="action-card">
        <n-icon :component="DocumentIcon" size="24" class="text-gray-500"/>
        <span class="font-medium">All Recents</span>
      </Link>
      <button class="action-card">
        <n-icon :component="SearchIcon" size="24" class="text-gray-500"/>
        <span class="font-medium">Search</span>
      </button>
    </div>

    <!-- Section 2: Jump Back In -->
    <div v-if="recentDocuments.length > 0">
      <h2 class="text-xl font-semibold mb-4 text-gray-700 dark:text-gray-300">Jump Back In</h2>
      <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <Link v-for="doc in recentDocuments" :key="doc.id" :href="`/documents/${doc.id}`" class="recent-card group">
          <n-icon :component="DocumentIcon" size="28" class="text-gray-400 group-hover:text-primary-500 transition-colors"/>
          <div class="flex-grow">
            <p class="font-semibold text-gray-800 dark:text-gray-100 truncate">{{ doc.title }}</p>
            <p class="text-sm text-gray-500">In {{ doc.parent_path }} · {{ doc.updated_at_for_humans }}</p>
          </div>
        </Link>
      </div>
    </div>

    <!-- Section 3: Starred Items -->
    <div v-if="starredItems.length > 0">
      <h2 class="text-xl font-semibold mb-4 text-gray-700 dark:text-gray-300">Starred Items</h2>
      <div class="bg-white dark:bg-gray-800 rounded-lg border border-gray-200 dark:border-gray-700">
        <Link v-for="(item, index) in starredItems" :key="item.id" :href="`/documents/${item.id}`" class="starred-item group" :class="{'border-b border-gray-200 dark:border-gray-700': index < starredItems.length - 1}">
          <n-icon :component="item.is_folder ? FolderIcon : DocumentIcon" size="20" class="text-gray-400"/>
          <span class="font-medium text-gray-700 dark:text-gray-200 group-hover:text-primary-600">{{ item.title }}</span>
        </Link>
      </div>
    </div>
  </div>
</template>

<style scoped>
.action-card {
  @apply flex flex-col items-center justify-center p-6 bg-white dark:bg-gray-800 rounded-lg border border-gray-200 dark:border-gray-700 gap-2 text-gray-600 dark:text-gray-300 hover:border-primary-400 hover:text-primary-600 dark:hover:border-primary-500 dark:hover:text-primary-400 transition-all;
}
.recent-card {
  @apply flex items-center p-4 bg-white dark:bg-gray-800 rounded-lg border border-gray-200 dark:border-gray-700 gap-4 hover:shadow-md hover:-translate-y-1 transition-all;
}
.starred-item {
  @apply flex items-center p-3 gap-3 hover:bg-gray-50 dark:hover:bg-gray-700/50 transition-colors;
}
</style>
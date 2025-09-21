<script setup lang="ts">
import { ref } from 'vue';
import { Head, Link, useForm } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';
import { type Document } from '@/Types';
import { NButton, NInput, NIcon, NPopconfirm, useMessage } from 'naive-ui';
import { FolderOutline as FolderIcon, DocumentTextOutline as DocumentIcon } from '@vicons/ionicons5';

defineOptions({ layout: AppLayout });

const props = defineProps<{
  documents: Document[];
  folder?: Document;
}>();

const message = useMessage();

function deleteDocument(doc: Document) {
  useForm({}).delete(`/documents/${doc.id}`, {
    preserveScroll: true,
    onSuccess: () => message.info(`"${doc.title}" was moved to trash.`),
  });
}
</script>

<template>
  <Head :title="folder ? folder.title : 'Documents'" />
  <div class="space-y-4">
    <div class="flex items-center justify-between">
      <h1 class="text-2xl font-semibold">{{ folder ? folder.title : 'All Documents' }}</h1>
      <Link :href="folder ? `/documents/create?parent_id=${folder.id}` : '/documents/create'">
        <n-button type="primary" size="small">
          {{ folder ? 'New in Folder' : 'New Document' }}
        </n-button>
      </Link>
    </div>

    <div v-if="documents.length === 0">
      <p class="text-gray-500 italic">{{ folder ? 'This folder is empty.' : 'No documents found.' }}</p>
    </div>

    <!-- THIS IS THE NEW GRID LAYOUT -->
    <div v-else class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5 xl:grid-cols-6 gap-4">
      <div v-for="doc in documents" :key="doc.id" class="relative group">
        <!-- The main clickable link area -->
        <Link
            :href="`/documents/${doc.id}`"
            class="flex flex-col items-center justify-center p-4 h-36 border rounded-lg transition-colors duration-150 bg-light-bg dark:bg-gray-800 dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-700/50 hover:border-blue-400 dark:hover:border-blue-600"
        >
          <NIcon size="56" class="mb-2" :class="doc.is_folder ? 'text-blue-500' : 'text-gray-500 dark:text-gray-400'">
            <component :is="doc.is_folder ? FolderIcon : DocumentIcon" />
          </NIcon>
          <span class="w-full text-center text-sm font-medium text-gray-700 dark:text-gray-200 truncate" :title="doc.title">
            {{ doc.title }}
          </span>
        </Link>

        <!-- Delete button appears on hover -->
        <div class="absolute top-2 right-2 opacity-0 group-hover:opacity-100 transition-opacity duration-150">
          <n-popconfirm @positive-click="deleteDocument(doc)">
            <template #trigger>
              <n-button size="tiny" circle secondary type="error">
                <template #icon>
                  <!-- You'd want to add a trash icon here -->
                  <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" /></svg>
                </template>
              </n-button>
            </template>
            Delete "{{ doc.title }}"?
          </n-popconfirm>
        </div>
      </div>
    </div>
  </div>
</template>
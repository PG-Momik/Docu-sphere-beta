<script setup lang="ts">
import { ref } from 'vue';
import { Head, Link, useForm } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';
import { type Document } from '@/Types';
import { NButton, NInput, NIcon, NPopconfirm, useMessage } from 'naive-ui';
import { FolderOutline as FolderIcon, DocumentTextOutline as DocumentIcon, Trash as TrashIcon } from '@vicons/ionicons5';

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
function deleteCurrentFolder() {
  if (!props.folder) return;
  router.delete(`/documents/${props.folder.id}`, {
    onSuccess: () => message.info(`Folder "${props.folder.title}" and its contents moved to trash.`),
  });
}

</script>

<template>
  <Head :title="folder ? folder.title : 'Documents'" />
  <div class="space-y-4">
    <div class="flex items-center justify-between">
      <h1 class="text-2xl font-semibold">{{ folder ? folder.title : 'All Documents' }}</h1>
      <div class="flex gap-4 items-center">
        <Link :href="folder ? `/documents/create?parent_id=${folder.id}` : '/documents/create'">
          <n-button type="primary" size="small">
            {{ folder ? 'New in Folder' : 'New Document' }}
          </n-button>
        </Link>

        <n-popconfirm v-if="folder" @positive-click="deleteCurrentFolder">
          <template #trigger>
            <n-button type="error" ghost size="small" title="Delete this folder">
              <template #icon><n-icon :component="TrashIcon" /></template>
            </n-button>
          </template>
          Are you sure? This will move the folder and ALL its contents to the trash.
        </n-popconfirm>
      </div>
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
                  <TrashIcon/>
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
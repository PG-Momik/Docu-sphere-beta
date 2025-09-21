<script setup lang="ts">
import { Head } from '@inertiajs/vue3';
import { router } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';
import { NIcon, NList, NListItem, NThing, NEmpty, NButton, NPopconfirm, NSpace, useMessage } from 'naive-ui';
import { DocumentTextOutline as DocumentIcon, FolderOutline as FolderIcon } from '@vicons/ionicons5';
import { formatDistanceToNow } from 'date-fns';

defineOptions({ layout: AppLayout });

interface TrashedItem {
  id: number;
  title: string;
  is_folder: boolean;
  deleted_at: string;
  path_info: string;
}

const props = defineProps<{
  items: TrashedItem[];
}>();

const message = useMessage();

function restoreItem(item: TrashedItem) {
  router.put(`/trash/${item.id}/restore`, {}, {
    onSuccess: () => message.success(`Restored "${item.title}"`),
  });
}

function deletePermanently(item: TrashedItem) {
  router.delete(`/trash/${item.id}/destroy`, {
    onSuccess: () => message.success(`Permanently deleted "${item.title}"`),
  });
}

function formatTimestamp(timestamp: string): string {
  return formatDistanceToNow(new Date(timestamp), { addSuffix: true });
}
</script>

<template>
  <Head title="Trash" />

  <div class="max-w-4xl mx-auto space-y-4">
    <h1 class="text-2xl font-semibold dark:text-gray-100">Trash</h1>
    <p class="text-gray-500">Items in the trash will be permanently deleted after 30 days.</p>

    <NEmpty v-if="!items.length" description="The trash is empty." class="mt-16" />

    <n-list v-else hoverable bordered class="bg-white dark:bg-gray-800 rounded-lg">
      <n-list-item v-for="item in items" :key="item.id">
        <n-thing>
          <template #avatar>
            <n-icon size="24" class="text-gray-500">
              <component :is="item.is_folder ? FolderIcon : DocumentIcon" />
            </n-icon>
          </template>

          <template #header>
            <span class="font-medium text-gray-800 dark:text-gray-200">{{ item.title }}</span>
          </template>

          <template #description>
            <div class="text-sm text-gray-500 dark:text-gray-400 flex items-center gap-2 mt-1">
              <span class="font-mono text-xs bg-gray-100 dark:bg-gray-900 p-1 rounded">{{ item.parent_path }}/</span>
              <span>·</span>
              <span>Deleted {{ formatTimestamp(item.deleted_at) }}</span>
            </div>
          </template>

          <template #action>
            <NSpace>
              <NButton size="small" @click="restoreItem(item)">Restore</NButton>
              <n-popconfirm @positive-click="deletePermanently(item)">
                <template #trigger>
                  <NButton size="small" type="error" ghost>Delete Permanently</NButton>
                </template>
                This action cannot be undone. Are you sure you want to permanently delete "{{ item.title }}"?
              </n-popconfirm>
            </NSpace>
          </template>
        </n-thing>
      </n-list-item>
    </n-list>
  </div>
</template>
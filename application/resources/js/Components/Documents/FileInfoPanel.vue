<script setup lang="ts">
import { NButton, NIcon, NPopconfirm, useMessage } from 'naive-ui';
import { useForm } from '@inertiajs/vue3';
import RevisionHistory from '@/Components/Documents/RevisionHistory.vue';
import { PricetagsOutline, TimeOutline, CalendarOutline, SyncOutline, TrashOutline } from '@vicons/ionicons5';
import TagSelector from '@/Components/Documents/TagSelector.vue';
import { type Document } from '@/Types';

const props = defineProps<{
  document: Document;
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
  <div class="file-info-panel">
    <!-- Section 1: Core Info Card -->
    <div class="info-card">
      <div class="info-row">
        <div class="info-label">
          <n-icon :component="CalendarOutline" />
          <span>Created</span>
        </div>
        <span class="info-value">{{ new Date(document.created_at).toLocaleDateString() }}</span>
      </div>
      <div class="info-row">
        <div class="info-label">
          <n-icon :component="SyncOutline" />
          <span>Last Updated</span>
        </div>
        <span class="info-value">{{ new Date(document.updated_at).toLocaleDateString() }}</span>
      </div>
    </div>

    <!-- Section 2: Tags Card -->
    <div class="info-card">
      <h3 class="card-header">
        <n-icon :component="PricetagsOutline" />
        <span>Tags</span>
      </h3>
      <div class="card-content">
        <TagSelector
            :document-id="document.id"
            :selected-tags="document.tags || []"
        />
        <n-button size="small" dashed block class="mt-3">Manage Tags</n-button>
      </div>
    </div>

    <!-- Section 3: Revisions Card -->
    <div class="info-card">
      <h3 class="card-header">
        <n-icon :component="TimeOutline" />
        <span>Revision History</span>
      </h3>
      <div class="card-content--no-padding">
        <RevisionHistory :revisions="document.revisions || []" />
      </div>
    </div>

    <!-- Section 4: Delete Card -->
    <div class="info-card">
      <div class="p-4">
        <n-popconfirm @positive-click="deleteDocument(document)">
          <template #trigger>
            <n-button block type="error" ghost>
              <template #icon>
                <n-icon :component="TrashOutline" />
              </template>
              Move to Trash
            </n-button>
          </template>
          Are you sure you want to move this document to the trash?
        </n-popconfirm>
      </div>
    </div>
  </div>
</template>

<style scoped>
.file-info-panel {
  @apply bg-gray-100 dark:bg-gray-900 h-full p-3 space-y-3;
}
.info-card {
  @apply bg-white dark:bg-dark-component-bg rounded-lg;
}
.info-card > div:first-child,
.card-header {
  @apply p-4;
}
.info-row {
  @apply flex items-center justify-between text-sm;
}
.info-row:not(:last-child) {
  @apply mb-3;
}
.info-label {
  @apply flex items-center gap-2 text-gray-500 dark:text-gray-400;
}
.info-value {
  @apply font-medium text-gray-700 dark:text-gray-200;
}
.card-header {
  @apply flex items-center gap-2 font-semibold text-gray-800 dark:text-gray-100 border-b border-gray-200 dark:border-gray-700;
}
.card-content {
  @apply p-4;
}
.card-content--no-padding {
}
</style>
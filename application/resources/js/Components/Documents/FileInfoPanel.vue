<script setup lang="ts">
import { useForm } from '@inertiajs/vue3';
import RevisionHistory from '@/Components/Documents/RevisionHistory.vue';
import TagSelector from '@/Components/Documents/TagSelector.vue';
import { NButton, NPopconfirm, NDivider, NCollapse, NCollapseItem, useMessage } from 'naive-ui';
import { type Document } from '@/Types';

const props = defineProps<{
  document: Document;
}>();

const message = useMessage();

function deleteDocument() {
  useForm({}).delete(`/documents/${props.document.id}`, {
    onSuccess: () => message.info(`"${props.document.title}" was moved to trash.`),
  });
}
</script>

<template>
  <div class="file-info-panel">
    <div class="p-4 space-y-2">
      <div class="info-row">
        <span>Created:</span>
        <span>{{ new Date(document.created_at).toLocaleDateString() }}</span>
      </div>
      <div class="info-row">
        <span>Updated:</span>
        <span>{{ new Date(document.updated_at).toLocaleDateString() }}</span>
      </div>
    </div>
    <n-divider style="margin: 0" />

    <n-collapse default-expanded-names="tags" arrow-placement="right">
      <n-collapse-item title="Tags" name="tags">
        <div class="px-4 pb-2">
          <TagSelector :selectedTags="document.tags || []" />
        </div>
      </n-collapse-item>
      <n-collapse-item title="Revision History" name="revisions">
        <RevisionHistory :revisions="document.revisions || []" />
      </n-collapse-item>
    </n-collapse>
    <n-divider style="margin: 0" />
    <div class="p-4">
      <n-popconfirm @positive-click="deleteDocument">
        <template #trigger>
          <n-button block type="error" ghost>Move to Trash</n-button>
        </template>
        Are you sure you want to move this document to the trash?
      </n-popconfirm>
    </div>
  </div>
</template>

<style scoped>
.info-row {
  display: flex;
  justify-content: space-between;
  font-size: 0.875rem;
  color: #6b7280;
}
.dark .info-row {
  color: #9ca3af;
}
</style>
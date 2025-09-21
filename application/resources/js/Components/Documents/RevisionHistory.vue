<script setup lang="ts">
import { NList, NListItem, NButton, NPopconfirm, NThing, NTime } from 'naive-ui';
import { type DocumentRevision } from '@/Types'; // <-- Import the correct type

// Use the correct, strong type for the props
const props = defineProps<{
  revisions: DocumentRevision[];
}>();

const emit = defineEmits<{
  (e: 'restore', revision: DocumentRevision): void;
}>();

// A function to get a clean, short preview of the content
function getContentPreview(content: string | undefined): string {
  if (!content) return 'No content';
  const plainText = content.replace(/<[^>]*>/g, ' ');
  return plainText.substring(0, 100).trim() + (plainText.length > 100 ? '...' : '');
}
</script>

<template>
  <div>
    <n-list class="revision-list px-2">
      <n-list-item v-for="(revision, index) in revisions" :key="revision.id">
        <n-thing>
          <!-- In RevisionHistory.vue -->

          <template #header>
            <div class="revision-header ">
              <span class="version-label">
                  {{ index === 0 ? 'Current Version' : revision.version_name || `Revision #${revisions.length - index}` }}
              </span>

              <!--
                THE FIX IS HERE:
                We use a v-if on the NPopconfirm component itself.
                This ensures that when index is 0, the popconfirm is never rendered at all,
                avoiding the "zero children" slot error completely.
              -->
              <n-popconfirm v-if="index > 0" @positive-click="() => emit('restore', revision)">
                <template #trigger>
                  <n-button size="tiny" secondary>Restore</n-button>
                </template>
                Are you sure? This will save your current content as a backup and restore this version.
              </n-popconfirm>

            </div>
          </template>

          <template #description>
            <n-time :time="new Date(revision.created_at)" type="relative" class="timestamp" />
            <p class="content-preview">{{ getContentPreview(revision.content) }}</p>
          </template>
        </n-thing>
      </n-list-item>
    </n-list>
  </div>
</template>

<style scoped>
/* Your existing styles are perfect and do not need to be changed */
.revision-list {
  padding: 0;
}
.revision-list :deep(.n-list-item) {
  @apply p-3
}
.revision-header {
  @apply flex items-center justify-between w-full;
}
.version-label {
  @apply font-semibold text-sm text-gray-800 dark:text-gray-100;
}
.timestamp {
  @apply text-xs text-gray-500 dark:text-gray-400;
}
.content-preview {
  @apply text-xs text-gray-600 dark:text-gray-300 mt-2 italic border-l-2 border-gray-200 dark:border-gray-700 pl-2;
  max-height: 4rem;
  overflow: hidden;
}
</style>
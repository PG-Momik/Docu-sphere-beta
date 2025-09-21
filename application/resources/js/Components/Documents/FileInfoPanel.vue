<script setup lang="ts">
import RevisionHistory from '@/Components/Documents/RevisionHistory.vue';
import TagSelector from '@/Components/Documents/TagSelector.vue';
import { NButton, NIcon } from 'naive-ui';
import { type Document } from '@/Types';
import { PricetagsOutline, TimeOutline, CalendarOutline, SyncOutline } from '@vicons/ionicons5';

const props = defineProps<{
  document: Document;
}>();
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
          <n-icon :component="CalendarOutline" />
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
        <TagSelector :selectedTags="document.tags || []" />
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
  </div>
</template>

<style scoped>
.file-info-panel {
  @apply bg-gray-100 dark:bg-gray-900 h-full p-3 space-y-3;
}

.info-card {
  @apply bg-white dark:bg-dark-component-bg rounded-lg;
}

.info-card > div,
.card-header {
  @apply px-3 py-2;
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

/* A special utility for content that has its own padding (like a list) */
.card-content--no-padding {
  /* No padding needed here */
}
</style>
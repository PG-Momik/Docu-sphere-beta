<script setup lang="ts">
import { Head } from '@inertiajs/vue3';
import { NEmpty, NButton, NSpace } from 'naive-ui';
import { DocumentTextOutline } from '@vicons/ionicons5';

const props = defineProps<{
  documents: any[];
  tags: any[];
  draftCount: number;
}>();

// This would use the menuTransformer to convert props.documents to menuOptions
// For now, we'll just show a simple welcome message
</script>

<template>
  <Head title="Dashboard" />

  <div class="p-6">
    <h1 class="text-2xl font-bold mb-6">Welcome to DocuSphere</h1>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
      <!-- Recent Documents Card -->
      <div class="bg-light-bg dark:bg-gray-800 rounded-lg shadow p-4">
        <h2 class="text-lg font-semibold mb-3">Recent Documents</h2>
        <n-empty v-if="!documents.length" description="No documents yet">
          <template #icon>
            <n-icon :component="DocumentTextOutline" size="40" />
          </template>
          <template #extra>
            <n-button>Create your first document</n-button>
          </template>
        </n-empty>
        <!-- List of recent documents would go here -->
      </div>

      <!-- Quick Stats Card -->
      <div class="bg-light-bg dark:bg-gray-800 rounded-lg shadow p-4">
        <h2 class="text-lg font-semibold mb-3">Quick Stats</h2>
        <div class="space-y-2">
          <div>Total Documents: {{ documents.length }}</div>
          <div>Drafts: {{ draftCount }}</div>
          <div>Tags: {{ tags.length }}</div>
        </div>
      </div>

      <!-- Actions Card -->
      <div class="bg-light-bg dark:bg-gray-800 rounded-lg shadow p-4">
        <h2 class="text-lg font-semibold mb-3">Quick Actions</h2>
        <n-space vertical>
          <n-button type="primary" block>New Document</n-button>
          <n-button block>Import File</n-button>
          <n-button block>Search Documents</n-button>
        </n-space>
      </div>
    </div>
  </div>
</template>
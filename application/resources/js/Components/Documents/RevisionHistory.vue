<script setup lang="ts">
import { defineProps, defineEmits } from 'vue';
import { NList, NListItem, NButton, NCard } from 'naive-ui';

const props = defineProps<{
  revisions: Array<{ id: number; version_name?: string; created_at?: string; content?: string }>;
}>();

const emit = defineEmits<{
  (e: 'restore', revision: any): void;
}>();

function restore(rev: any) {
  if (!confirm('Create backup and restore to this revision?')) return;
  emit('restore', rev);
}
</script>

<template>
  <n-card size="small">
    <template #header>
      <div class="flex justify-between items-center">
        <div class="font-medium">Revision History</div>
      </div>
    </template>

    <template #default>
      <n-list>
        <n-list-item v-for="r in revisions" :key="r.id" class="flex justify-between items-start">
          <div>
            <div class="font-medium">{{ r.version_name || 'Revision' }}</div>
            <div class="text-sm text-gray-500">{{ r.created_at || '' }}</div>
            <div class="mt-2 text-sm prose max-h-32 overflow-auto" v-html="r.content"></div>
          </div>
          <div class="ml-2">
            <n-button size="small" @click="() => restore(r)">Restore</n-button>
          </div>
        </n-list-item>
      </n-list>
    </template>
  </n-card>
</template>

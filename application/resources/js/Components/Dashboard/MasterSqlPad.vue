<script setup lang="ts">
import { ref, computed } from 'vue';
import { NButton, NDataTable, NAlert, NSpin, NIcon, NCollapseTransition } from 'naive-ui';
import axios from 'axios';

import { Codemirror } from 'vue-codemirror';
import { sql } from '@codemirror/lang-sql';
import { oneDark } from '@codemirror/theme-one-dark';
import { keymap } from '@codemirror/view';
import { ChevronUp as ChevronUpIcon, ChevronDown as ChevronDownIcon, PlaySharp } from '@vicons/ionicons5';

const isExpanded = ref(true);
const query = ref('SELECT id, title, is_folder, last_opened_at\nFROM documents\nORDER BY last_opened_at DESC\nLIMIT 10;');
const results = ref<{ headers: any[], data: any[] }>({ headers: [], data: [] });
const columns = ref<any[]>([]);
const error = ref<string | null>(null);
const isLoading = ref(false);

const isDarkMode = computed(() => document.documentElement.classList.contains('dark'));

const codemirrorExtensions = computed(() => {
  const exts = [sql()];
  if (isDarkMode.value) exts.push(oneDark);
  return exts;
});

async function executeQuery() {
  if (isLoading.value) return;
  isLoading.value = true;
  error.value = null;
  results.value = { headers: [], data: [] };

  try {
    const response = await axios.post('/sql-query/execute', { query: query.value });
    results.value = response.data;
    columns.value = response.data.headers.map((header: string) => ({
      title: header,
      key: header,
    }));
  } catch (e: any) {
    error.value = e.response?.data?.error || 'An unexpected error occurred.';
  } finally {
    isLoading.value = false;
  }
}

onMounted(executeQuery);

</script>

<template>
  <div class="sql-pad-container">
    <div class="header">
      <h2 class="title">Master SQL Pad</h2>
      <div class="flex gap-2">
        <n-button text @click="isExpanded = !isExpanded" title="Toggle Pad">
          <template #icon>
            <n-icon :component="isExpanded ? ChevronUpIcon : ChevronDownIcon" />
          </template>
        </n-button>

        <n-button type="primary" @click="executeQuery" :loading="isLoading" title="Execute Query" bin>
          <n-icon :component="PlaySharp"></n-icon>
        </n-button>
      </div>
    </div>

    <n-collapse-transition :show="isExpanded">
      <div class="content">
        <div class="editor-container">
          <codemirror
              v-model="query"
              placeholder="Enter your SELECT query here..."
              :style="{ height: '150px' }"
              :autofocus="true"
              :indent-with-tab="true"
              :tab-size="2"
              :extensions="codemirrorExtensions"
          />
        </div>



        <div class="results-container">
          <div v-if="isLoading" class="loading-overlay">
            <n-spin size="large" />
          </div>

          <NAlert v-if="error" title="Query Error" type="error" closable class="my-4">
            {{ error }}
          </NAlert>

          <n-data-table
              v-if="results.data.length > 0 && !error"
              :columns="columns"
              :data="results.data"
              size="small"
              striped
              bordered
              :max-height="300"
          />
        </div>
      </div>
    </n-collapse-transition>
  </div>
</template>

<style scoped>
.sql-pad-container {
  @apply bg-white dark:bg-gray-800 rounded-lg py-3 px-6 border border-gray-200 dark:border-gray-700;
}
.header {
  @apply flex items-center justify-between;
}
.title {
  @apply text-xl font-semibold text-gray-700 dark:text-gray-300;
}
.content {
  @apply mt-4 space-y-4;
}
.editor-container {
  @apply border border-gray-300 dark:border-gray-600 rounded-md overflow-hidden text-sm;
}
.footer {
  @apply flex justify-end;
}
.results-container {
  @apply relative min-h-[50px];
}
.loading-overlay {
  @apply absolute inset-0 flex items-center justify-center bg-white/50 dark:bg-gray-800/50 z-10;
}
</style>
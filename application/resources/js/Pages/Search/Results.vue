<script setup lang="ts">
import { Head } from '@inertiajs/vue3';
import { NList, NListItem, NThing, NText, NEmpty } from 'naive-ui';

const props = defineProps<{
  results: any[];
  query: string;
}>();

const highlightText = (text: string, query: string) => {
  if (!text || !query) return text;

  const regex = new RegExp(`(${query})`, 'gi');
  return text.replace(regex, '<mark>$1</mark>');
};
</script>

<template>
  <Head title="Search Results" />

  <div class="p-6">
    <h1 class="text-2xl font-bold mb-6">Search Results for "{{ query }}"</h1>

    <n-empty v-if="!results.length" description="No results found">
      <template #extra>
        Try different search terms or check your spelling.
      </template>
    </n-empty>

    <n-list v-else bordered>
      <n-list-item v-for="result in results" :key="result.id">
        <n-thing :title="result.title" content-style="margin-top: 10px;">
          <template #description>
            <n-text depth="3">
              Last modified: {{ new Date(result.updated_at).toLocaleDateString() }}
            </n-text>
          </template>
          <div v-html="highlightText(result.content.substring(0, 200), query)" />
        </n-thing>
      </n-list-item>
    </n-list>
  </div>
</template>
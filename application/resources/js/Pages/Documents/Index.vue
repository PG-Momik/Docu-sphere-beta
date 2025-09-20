<script setup lang="ts">
import { ref, computed } from 'vue';
import { Head, Link, usePage } from '@inertiajs/vue3';
import { NButton, NInput, NSpin } from 'naive-ui';

const page = usePage();
const documents = computed(() => page.props.documents || []);
const search = ref('');

function onSearch() {
  // Navigate to a search route or filter in-place; here we'll navigate to /search?q=...
  if (!search.value) return;
  const url = `/search?q=${encodeURIComponent(search.value)}`;
  window.location.href = url;
}
</script>

<template>
  <Head title="Documents" />
  <div class="space-y-4">
    <div class="flex items-center justify-between">
      <h1 class="text-2xl font-semibold">Documents</h1>
      <div class="flex gap-2 items-center">
        <n-input v-model:value="search" placeholder="Search documents..." size="small" @keyup.enter="onSearch" />
        <n-button @click="onSearch" size="small">Search</n-button>
        <Link href="/documents/create">
          <n-button type="primary" size="small">New</n-button>
        </Link>
      </div>
    </div>

    <div v-if="documents.length === 0">
      <p>No top-level documents yet.</p>
    </div>

    <ul class="space-y-2">
      <li v-for="doc in documents" :key="doc.id" class="p-3 border rounded hover:bg-slate-50">
        <div class="flex justify-between items-center">
          <div>
            <Link :href="`/documents/${doc.id}`" class="text-lg font-medium">{{ doc.title }}</Link>
            <div class="text-sm text-gray-500" v-if="doc.children && doc.children.length">
              {{ doc.children.length }} child(ren)
            </div>
          </div>
          <div class="flex gap-2">
            <Link :href="`/documents/${doc.id}/edit`">
              <n-button size="small" secondary> Edit </n-button>
            </Link>
            <form :action="`/documents/${doc.id}`" method="post" class="inline">
              <!-- Inertia expects a _method input for DELETE without JS helper -->
              <input type="hidden" name="_method" value="DELETE" />
              <button type="submit" class="n-button n-button--primary n-button--small">Delete</button>
            </form>
          </div>
        </div>
      </li>
    </ul>
  </div>
</template>

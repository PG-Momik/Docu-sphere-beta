<script setup lang="ts">
import { computed, ref } from 'vue';
import { Head, Link, usePage, Inertia } from '@inertiajs/vue3';
import DocumentEditor from '@/Components/Documents/DocumentEditor.vue';
import RevisionHistory from '@/Components/Documents/RevisionHistory.vue';
import TagSelector from '@/Components/Documents/TagSelector.vue';
import { NButton, NCard, NPopconfirm } from 'naive-ui';

const page = usePage();
const document = computed(() => page.props.document as any || {});
const isEditing = ref(false);
const content = ref(document.value.content || '');

function saveContent(newContent: string) {
  // use Inertia to patch document
  Inertia.put(`/documents/${document.value.id}`, {
    content: newContent,
  });
}

function toggleEdit() {
  isEditing.value = !isEditing.value;
}

function restoreRevision(revisionId: number) {
  // Post to restore route: POST /documents/{document}/revisions/{revision}/restore or similar route
  Inertia.post(`/documents/${document.value.id}/revisions/${revisionId}/restore`);
}

function deleteDocument() {
  Inertia.delete(`/documents/${document.value.id}`);
}
</script>

<template>
  <Head :title="document.title || 'Document'" />
  <div class="space-y-4">
    <div class="flex items-center justify-between">
      <div>
        <h1 class="text-2xl font-semibold">{{ document.title }}</h1>
        <div class="text-sm text-gray-500">ID: {{ document.id }}</div>
      </div>

      <div class="flex gap-2">
        <n-button @click="toggleEdit" secondary>{{ isEditing ? 'Cancel' : 'Edit' }}</n-button>
        <n-popconfirm title="Delete this document?" @positive="deleteDocument">
          <template #trigger>
            <n-button type="error">Delete</n-button>
          </template>
        </n-popconfirm>
      </div>
    </div>

    <n-card>
      <template #default>
        <div v-if="!isEditing">
          <div v-html="document.content" class="prose"></div>
        </div>

        <div v-else>
          <DocumentEditor :modelValue="document.content" @update:modelValue="saveContent" />
        </div>
      </template>
    </n-card>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
      <div class="md:col-span-2">
        <!-- Placeholder for more details / children -->
        <h3 class="font-medium mb-2">Children</h3>
        <ul v-if="document.children?.length">
          <li v-for="c in document.children" :key="c.id" class="p-2 border rounded mb-2">
            <Link :href="`/documents/${c.id}`">{{ c.title }}</Link>
          </li>
        </ul>
        <div v-else>
          <p>No children</p>
        </div>
      </div>

      <div>
        <h3 class="font-medium mb-2">Tags</h3>
        <TagSelector :selectedTags="document.tags || []" />
        <h3 class="font-medium mt-4 mb-2">Revisions</h3>
        <RevisionHistory :revisions="document.revisions || []" @restore="(rev) => restoreRevision(rev.id)" />
      </div>
    </div>
  </div>
</template>

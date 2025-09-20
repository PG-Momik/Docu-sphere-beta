<script setup lang="ts">
import { ref, computed } from 'vue';
import { Head, usePage, useForm } from '@inertiajs/vue3';
import { NButton, NInput, NList, NListItem, NGrid } from 'naive-ui';

const page = usePage();
const tags = computed(() => page.props.tags || []);
const form = useForm({
  name: '',
  color: '#7c3aed',
});

function submit() {
  form.post('/tags', {
    onSuccess: () => form.reset('name'),
  });
}

function removeTag(id: number) {
  if (!confirm('Remove this tag?')) return;
  form.delete(`/tags/${id}`, { preserveState: true });
}
</script>

<template>
  <Head title="Tags" />
  <div class="space-y-4">
    <div class="flex justify-between items-center">
      <h1 class="text-2xl font-semibold">Tags</h1>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
      <div>
        <n-input v-model:value="form.name" placeholder="Tag name" />
        <div class="mt-2">
          <n-button type="primary" @click="submit">Create Tag</n-button>
        </div>
      </div>

      <div class="md:col-span-2">
        <n-list bordered>
          <n-list-item v-for="t in tags" :key="t.id" class="flex justify-between items-center">
            <div>
              <div class="font-medium">{{ t.name }}</div>
              <div class="text-sm text-gray-500">Used in {{ t.documents_count || 0 }} documents</div>
            </div>
            <div>
              <n-button size="small" @click="() => removeTag(t.id)">Delete</n-button>
            </div>
          </n-list-item>
        </n-list>
      </div>
    </div>
  </div>
</template>

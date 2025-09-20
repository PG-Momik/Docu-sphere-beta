<script setup lang="ts">
import { computed } from 'vue';
import { Head, usePage, useForm, Inertia } from '@inertiajs/vue3';
import DocumentEditor from '@/Components/Documents/DocumentEditor.vue';
import TagSelector from '@/Components/Documents/TagSelector.vue';
import { NButton, NInput, NForm, NFormItem } from 'naive-ui';

const page = usePage();
const doc = computed(() => page.props.document || {});
const form = useForm({
  title: doc.value.title || '',
  content: doc.value.content || '',
  parent_id: doc.value.parent_id || null,
  is_draft: doc.value.is_draft || false,
  is_starred: doc.value.is_starred || false,
});

function submit() {
  form.put(`/documents/${doc.value.id}`, {
    preserveState: false,
  });
}

function updateContent(value: string) {
  form.content = value;
}
</script>

<template>
  <Head :title="`Edit: ${doc.title}`" />
  <div class="space-y-4">
    <h1 class="text-2xl font-semibold">Edit Document</h1>

    <n-form>
      <n-form-item label="Title">
        <n-input v-model:value="form.title" />
      </n-form-item>

      <n-form-item label="Content">
        <DocumentEditor :modelValue="form.content" @update:modelValue="updateContent" />
      </n-form-item>

      <n-form-item label="Parent ID">
        <n-input v-model:value="form.parent_id" />
      </n-form-item>

      <div class="flex gap-2">
        <n-button type="primary" @click="submit">Save</n-button>
        <n-button @click="() => window.history.back()">Cancel</n-button>
      </div>
    </n-form>
  </div>
</template>

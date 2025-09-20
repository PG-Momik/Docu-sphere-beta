<script setup lang="ts">
import { ref } from 'vue';
import { Head, useForm } from '@inertiajs/vue3';
import DocumentEditor from '@/Components/Documents/DocumentEditor.vue';
import TagSelector from '@/Components/Documents/TagSelector.vue';
import { NButton, NInput, NForm, NFormItem } from 'naive-ui';

const form = useForm({
  title: '',
  content: '',
  parent_id: null,
  is_folder: false,
});

function submit() {
  form.post('/documents', {
    onSuccess: () => {
      // Inertia will handle redirect based on server response
    }
  });
}

function updateContent(value: string) {
  form.content = value;
}
</script>

<template>
  <Head title="Create Document" />
  <div class="space-y-4">
    <h1 class="text-2xl font-semibold">Create Document</h1>

    <n-form>
      <n-form-item label="Title">
        <n-input v-model:value="form.title" placeholder="Document title" />
      </n-form-item>

      <n-form-item label="Parent">
        <n-input v-model:value="form.parent_id" placeholder="Parent document id (optional)" />
      </n-form-item>

      <n-form-item label="Content">
        <DocumentEditor :modelValue="form.content" @update:modelValue="updateContent" />
      </n-form-item>

      <div class="flex gap-2">
        <n-button type="primary" @click="submit">Create</n-button>
        <n-button @click="() => window.history.back()">Cancel</n-button>
      </div>
    </n-form>
  </div>
</template>

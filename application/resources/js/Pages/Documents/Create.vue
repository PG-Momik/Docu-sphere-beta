<script setup lang="ts">
import { Head, useForm } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';
import { NButton, NInput, NForm, NFormItem, NSelect, NRadioGroup, NRadioButton, NSpace } from 'naive-ui';

defineOptions({ layout: AppLayout });

interface FolderOption {
  id: number;
  full_path: string;
}

const props = defineProps<{
  folders: FolderOption[];
  parent_id?: number | string | null;
}>();

const form = useForm({
  title: '',
  parent_id: props.parent_id ? Number(props.parent_id) : null,
  is_folder: false,
});

function submit() {
  form.post('/documents');
}
</script>

<template>
  <Head title="Create New" />
  <div class="max-w-2xl mx-auto space-y-6">
    <h1 class="text-2xl font-semibold">
      {{ form.parent_id ? 'Create New in Folder' : 'Create New Document' }}
    </h1>

    <n-form @submit.prevent="submit">
      <NSpace vertical size="large">
        <n-form-item label="What do you want to create?" required>
          <n-radio-group v-model:value="form.is_folder">
            <n-radio-button :value="false">Document</n-radio-button>
            <n-radio-button :value="true">Folder</n-radio-button>
          </n-radio-group>
        </n-form-item>

        <n-form-item label="Title" required :error="form.errors.title">
          <n-input
              v-model:value="form.title"
              :placeholder="form.is_folder ? 'e.g., Project Phoenix' : 'e.g., API Design Specs'"
              autofocus
          />
        </n-form-item>

        <n-form-item label="Location (Parent Folder)" :error="form.errors.parent_id">
          <!-- THE FIX IS HERE -->
          <n-select
              v-model:value="form.parent_id"
              :options="folders"
              filterable
              clearable
              placeholder="Search folders or leave blank for root"
              value-field="id"
              label-field="full_path"
          />
        </n-form-item>

        <div class="flex justify-end gap-2">
          <Link href="/" as="button">
            <n-button>Cancel</n-button>
          </Link>
          <n-button type="primary" @click="submit" :loading="form.processing">
            Create
          </n-button>
        </div>
      </NSpace>
    </n-form>
  </div>
</template>
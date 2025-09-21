<script setup lang="ts">
import { useForm, usePage } from '@inertiajs/vue3';
import { NButton, NCard, NForm, NFormItem, NInput, NModal, NSelect, NRadioGroup, NRadioButton, NSpace, useMessage } from 'naive-ui';

interface FolderOption {
  id: number;
  full_path: string;
}

const props = defineProps<{
  show: boolean;
  parentId?: number | null;
}>();

const emit = defineEmits<{
  (e: 'update:show', value: boolean): void;
}>();

const page = usePage();
const message = useMessage();

const folderOptions = page.props.folderList as FolderOption[];

const form = useForm({
  title: '',
  parent_id: props.parentId || null,
  is_folder: false,
});

console.log('folderOptions')
console.log(folderOptions)

function submit() {
  form.post('/documents', {
    onSuccess: () => {
      message.success(`${form.is_folder ? 'Folder' : 'Document'} "${form.title}" created!`);
      closeModal();
    },
    onError: () => {
      message.error('Please check the form for errors.');
    },
  });
}

function closeModal() {
  emit('update:show', false);
  // We need a slight delay to allow the modal to close before resetting
  // to avoid a visual "flash" of the form resetting.
  setTimeout(() => {
    form.reset();
  }, 200);
}

// When the modal opens, reset the form to its initial state
watch(() => props.show, (newValue) => {
  if (newValue) {
    form.defaults({
      title: '',
      parent_id: props.parentId || null,
      is_folder: false
    });
    form.reset();
  }
})
</script>

<template>
  <NModal
      :show="show"
      @update:show="closeModal"
      preset="card"
      title="Create New"
      style="width: 500px"
      :mask-closable="false"
  >
    <NCard :bordered="false">
      <NForm @submit.prevent="submit">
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
                :placeholder="form.is_folder ? 'e.g., New Project' : 'e.g., Meeting Notes'"
                autofocus
                @keydown.enter.prevent="submit"
            />
          </n-form-item>

          <n-form-item label="Location (Parent Folder)" :error="form.errors.parent_id">
            <n-select
                v-model:value="form.parent_id"
                :options="folderOptions"
                filterable
                clearable
                placeholder="Search folders or leave blank for root"
                value-field="id"
                label-field="full_path"
            />
          </n-form-item>

          <div class="flex justify-end gap-2">
            <NButton @click="closeModal">Cancel</NButton>
            <NButton type="primary" @click="submit" :loading="form.processing">
              Create
            </NButton>
          </div>
        </NSpace>
      </NForm>
    </NCard>
  </NModal>
</template>
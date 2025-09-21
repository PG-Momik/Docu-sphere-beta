<script setup lang="ts">
import { useForm } from '@inertiajs/vue3';
import { NButton, NCard, NForm, NFormItem, NInput, NModal, useMessage } from 'naive-ui';

const props = defineProps<{
  show: boolean;
  parentId?: number | null;
}>();

const emit = defineEmits<{
  (e: 'update:show', value: boolean): void;
}>();

const message = useMessage();

const form = useForm({
  title: '',
  parent_id: props.parentId || null,
});

function submit() {
  form.post('/documents', {
    onSuccess: () => {
      message.success(`Document "${form.title}" created!`);
      emit('update:show', false);
      form.reset();
    },
    onError: () => {
      message.error('Please check the form for errors.');
    },
  });
}
</script>

<template>
  <NModal
    :show="show"
    @update:show="$emit('update:show', $event)"
    preset="card"
    title="Create New Document"
    style="width: 500px"
    :mask-closable="false"
  >
    <NCard :bordered="false">
      <NForm @submit.prevent="submit">
        <NFormItem label="Document Title" :error="form.errors.title">
          <NInput
            v-model:value="form.title"
            placeholder="e.g., Project Phoenix - API Design"
            @keydown.enter.prevent="submit"
            autofocus
          />
        </NFormItem>
        <div class="flex justify-end gap-2 mt-4">
          <NButton @click="$emit('update:show', false)">Cancel</NButton>
          <NButton type="primary" @click="submit" :loading="form.processing">
            Create Document
          </NButton>
        </div>
      </NForm>
    </NCard>
  </NModal>
</template>
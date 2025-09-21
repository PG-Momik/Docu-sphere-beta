<script setup lang="ts">
import { watch, computed } from 'vue';
import { useForm } from '@inertiajs/vue3';
import { NButton, NCard, NForm, NFormItem, NInput, NModal, NColorPicker, NSpace, useMessage } from 'naive-ui';
import { type Tag } from '@/Types';

const props = defineProps<{
  show: boolean;
  tag?: Tag | null;
  tags: Tag[];
}>();

const emit = defineEmits<{
  (e: 'update:show', value: boolean): void;
}>();

const message = useMessage();

const form = useForm({
  name: '',
  color: '#8b5cf6',
});

const isEditing = computed(() => !!props.tag);
const title = computed(() => isEditing.value ? `Edit Tag: ${props.tag?.name}` : 'Create New Tag');

watch(() => props.show, (newValue) => {
  if (!newValue) return;

  if (isEditing.value && props.tag) {
    form.defaults({
      name: props.tag.name,
      color: props.tag.color || '#8b5cf6',
    });
  } else {
    form.defaults({
      name: '',
      color: '#8b5cf6',
    });
  }
  form.reset();
  form.clearErrors();
});

function submit() {
  const existingTag = props.tags.find(
      t => t.name.toLowerCase() === form.name.toLowerCase() && t.id !== props.tag?.id
  );
  if (existingTag) {
    form.setError('name', 'A tag with this name already exists.');
    return;
  }

  if (isEditing.value && props.tag) {
    form.put(`/tags/${props.tag.id}`, {
      onSuccess: () => closeModal('Tag updated successfully!'),
      onError: () => message.error('Please check the form for errors.'),
    });
  } else {
    form.post('/tags', {
      onSuccess: () => closeModal('Tag created successfully!'),
      onError: () => message.error('Please check the form for errors.'),
    });
  }
}

function closeModal(successMessage?: string) {
  emit('update:show', false);
  if (successMessage) {
    message.success(successMessage);
  }
}
</script>

<template>
  <NModal
      :show="show"
      @update:show="$emit('update:show', $event)"
      preset="card"
      :title="title"
      style="width: 400px"
      :mask-closable="false"
  >
    <NCard :bordered="false">
      <NForm @submit.prevent="submit">
        <NSpace vertical size="large">
          <n-form-item label="Tag Name" required :error="form.errors.name">
            <n-input
                v-model:value="form.name"
                placeholder="e.g., project-phoenix"
                autofocus
            />
          </n-form-item>

          <n-form-item label="Tag Color" :error="form.errors.color">
            <n-color-picker
                v-model:value="form.color"
                :swatches="[
                '#8b5cf6', '#ef4444', '#f59e0b', '#10b981', '#3b82f6', '#64748b'
              ]"
            />
          </n-form-item>

          <div class="flex justify-end gap-2">
            <NButton @click="closeModal()">Cancel</NButton>
            <NButton type="primary" @click="submit" :loading="form.processing">
              {{ isEditing ? 'Save Changes' : 'Create Tag' }}
            </NButton>
          </div>
        </NSpace>
      </NForm>
    </NCard>
  </NModal>
</template>
<script setup lang="ts">
import { ref, computed } from 'vue';
import { NSelect, useMessage } from 'naive-ui';
import { usePage, router } from '@inertiajs/vue3';
import { type Tag } from '@/Types';

const props = defineProps<{
  documentId: number;
  selectedTags: Tag[];
}>();

const page = usePage();
const message = useMessage();
const isLoading = ref(false);

const allTags = computed(() => (page.props.allTags as Tag[]) || []);

const selectedTagIds = ref(props.selectedTags.map(tag => tag.id));

function handleUpdate(newValue: number[]) {
  isLoading.value = true;

  const url = `/documents/${props.documentId}/tags`;

  router.post(url,  {tag_ids: newValue}, {
    preserveScroll: true,

    onSuccess: () => {
      message.success('Tags updated successfully');
    },
    onError: () => {
      message.error('Failed to update tags.');
      selectedTagIds.value = props.selectedTags.map(tag => tag.id);
    },
    onFinish: () => {
      isLoading.value = false;
    }
  });
}

watch(() => props.selectedTags, (newTags) => {
  selectedTagIds.value = newTags.map(tag => tag.id);
}, { deep: true });
</script>

<template>
  <div>
    <n-select
        v-model:value="selectedTagIds"
        multiple
        filterable
        placeholder="Select tags..."
        :options="allTags"
        label-field="name"
        value-field="id"
        :loading="isLoading"
        @update:value="handleUpdate"
    />
  </div>
</template>
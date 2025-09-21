<script setup lang="ts">
import { ref } from 'vue';
import { Head, Link, router } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';
import { NButton, NIcon, NPopconfirm, NSpace, useMessage, NEmpty } from 'naive-ui';
import { PricetagOutline as TagIcon, Pencil as EditIcon, TrashOutline as TrashIcon } from '@vicons/ionicons5';
import { type Tag } from '@/Types';
import TagFormModal from '@/Pages/Tags/TagFormModal.vue';

defineOptions({ layout: AppLayout });

interface TagWithCount extends Tag {
  documents_count: number;
}

const props = defineProps<{
  tags: TagWithCount[];
}>();

const message = useMessage();
const showTagModal = ref(false);
const editingTag = ref<Tag | null>(null);

function openCreateModal() {
  editingTag.value = null;
  showTagModal.value = true;
}

function openEditModal(tag: TagWithCount) {
  editingTag.value = tag;
  showTagModal.value = true;
}

function deleteTag(tag: TagWithCount) {
  router.delete(`/tags/${tag.id}`, {
    preserveScroll: true,
    onSuccess: () => message.success(`Tag "${tag.name}" was deleted.`),
    onError: () => message.error('Failed to delete the tag.'),
  });
}
</script>

<template>
  <Head title="All Tags" />

  <div class="max-w-4xl mx-auto space-y-6">
    <div class="flex items-center justify-between">
      <h1 class="text-2xl font-semibold dark:text-gray-100">Manage Tags</h1>
      <NButton type="primary" size="small" @click="openCreateModal">
        <template #icon><n-icon :component="TagIcon" /></template>
        Create New Tag
      </NButton>
    </div>

    <NEmpty v-if="!tags.length" description="You haven't created any tags yet." class="mt-16">
      <template #extra>
        <NButton type="primary" @click="openCreateModal">Create Your First Tag</NButton>
      </template>
    </NEmpty>

    <div v-else class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
      <div v-for="tag in tags" :key="tag.id" class="tag-card group">
        <Link :href="`/tags/${tag.id}`" class="flex-grow flex items-center gap-3 overflow-hidden">
          <div class="color-swatch" :style="{ backgroundColor: tag.color || '#a1a1aa' }"></div>
          <div class="flex flex-col overflow-hidden">
            <span class="font-semibold text-gray-800 dark:text-gray-200 truncate">{{ tag.name }}</span>
            <span class="text-sm text-gray-500">{{ tag.documents_count }} document{{ tag.documents_count !== 1 ? 's' : '' }}</span>
          </div>
        </Link>

        <NSpace class="actions">
          <NButton text circle size="small" @click.prevent="openEditModal(tag)" title="Edit Tag">
            <template #icon><n-icon :component="EditIcon" /></template>
          </NButton>
          <n-popconfirm @positive-click="deleteTag(tag)">
            <template #trigger>
              <NButton text circle type="error" size="small" @click.prevent title="Delete Tag">
                <template #icon><n-icon :component="TrashIcon" /></template>
              </NButton>
            </template>
            Are you sure you want to delete the "{{ tag.name }}" tag? This cannot be undone.
          </n-popconfirm>
        </NSpace>
      </div>
    </div>
  </div>

  <TagFormModal
      v-model:show="showTagModal"
      :tag="editingTag"
      :tags="tags"
  />
</template>

<style scoped>
.tag-card {
  @apply flex items-center justify-between p-4 bg-white dark:bg-dark-component-bg rounded-lg border border-gray-200 dark:border-gray-800;
}
.color-swatch {
  @apply w-4 h-4 rounded-full flex-shrink-0;
}
.actions {
  @apply opacity-0 group-hover:opacity-100 transition-opacity;
}
.tag-card:hover .actions {
  @apply opacity-100;
}
</style>
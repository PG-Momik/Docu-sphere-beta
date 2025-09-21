<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';
import { type Tag, type Document } from '@/Types';
import { NIcon, NList, NListItem, NThing, NEmpty, NButton } from 'naive-ui';
import { DocumentTextOutline as DocumentIcon, FolderOutline as FolderIcon } from '@vicons/ionicons5';

defineOptions({ layout: AppLayout });

const props = defineProps<{
  tag: Tag;
  documents: Document[];
}>();
</script>

<template>
  <Head :title="`Tag: ${tag.name}`" />

  <div class="max-w-4xl mx-auto space-y-4">
    <div class="flex items-center gap-4">
      <div class="color-swatch" :style="{ backgroundColor: tag.color || '#ccc' }"></div>
      <div>
        <div class="text-sm text-gray-500">Tag</div>
        <h1 class="text-2xl font-semibold dark:text-gray-100">{{ tag.name }}</h1>
      </div>
    </div>

    <NEmpty v-if="!documents.length" :description="`No documents are tagged with '${tag.name}'`" class="mt-16" />

    <n-list v-else hoverable clickable bordered class="bg-white dark:bg-gray-800 rounded-lg">
      <n-list-item v-for="doc in documents" :key="doc.id">
        <Link :href="`/documents/${doc.id}`" class="w-full">
          <n-thing>
            <template #avatar>
              <n-icon size="24" class="text-gray-500">
                <component :is="doc.is_folder ? FolderIcon : DocumentIcon" />
              </n-icon>
            </template>
            <template #header>
                        <span class="font-medium text-base text-gray-800 dark:text-gray-200">
                            {{ doc.title }}
                        </span>
            </template>
            <template #description>
                        <span class="text-sm text-gray-500">
                           Last updated on {{ new Date(doc.updated_at).toLocaleDateString() }}
                        </span>
            </template>
          </n-thing>
        </Link>
      </n-list-item>
    </n-list>
  </div>
</template>

<style scoped>
.color-swatch {
  @apply w-10 h-10 rounded-lg flex-shrink-0;
}
</style>
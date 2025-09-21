<script setup lang="ts">
import { ref, watch, computed } from 'vue';
import { Head, Link, useForm } from '@inertiajs/vue3';
import debounce from 'lodash.debounce';
import AppLayout from '@/Layouts/AppLayout.vue';
import DocumentEditor from '@/Components/Documents/DocumentEditor.vue';
import FileInfoPanel from '@/Components/Documents/FileInfoPanel.vue';
import { NButton, NIcon, NSpin, useMessage, NDrawer, NDrawerContent, NButtonGroup } from 'naive-ui';
import { type Document } from '@/Types';
import { InformationCircleOutline as InfoIcon, CodeSlashOutline as CodeIcon, EyeOutline as EyeIcon, GridOutline as SplitIcon } from '@vicons/ionicons5';
import { parseMarkdown } from '@/Utils/markdownParser';

defineOptions({ layout: AppLayout });

const props = defineProps<{
  document: Document;
  ancestors: Document[];
}>();

const message = useMessage();
const showInfoPanel = ref(false);
const editorMode = ref<'edit' | 'split' | 'preview'>('split');

const form = useForm({
  title: props.document.title,
  content: props.document.content || '',
});

const renderedContent = computed(() => {
  return parseMarkdown(form.content);
});

const autoSave = debounce(() => {
  form.put(`/documents/${props.document.id}`, {
    preserveScroll: true,
    preserveState: true,
    onSuccess: () => message.success('Saved', { duration: 1500 }),
    onError: () => message.error('Save failed'),
  });
}, 1500);

watch(() => form.title, () => autoSave());
watch(() => form.content, () => autoSave());
</script>

<template>
  <Head :title="form.title" />

  <div class="editor-layout">
    <header class="editor-header">
      <div class="breadcrumbs">
        <Link v-for="ancestor in ancestors" :key="ancestor.id" :href="`/documents/${ancestor.id}`">
          {{ ancestor.title }}
        </Link>
        <span>{{ document.title }}</span>
      </div>

      <!-- View Mode Toggle -->
      <n-button-group size="small">
        <n-button @click="editorMode = 'edit'" :type="editorMode === 'edit' ? 'primary' : 'default'" title="Editor Only">
          <template #icon><n-icon :component="CodeIcon" /></template>
        </n-button>
        <n-button @click="editorMode = 'split'" :type="editorMode === 'split' ? 'primary' : 'default'" title="Split View">
          <template #icon><n-icon :component="SplitIcon" /></template>
        </n-button>
        <n-button @click="editorMode = 'preview'" :type="editorMode === 'preview' ? 'primary' : 'default'" title="Preview Only">
          <template #icon><n-icon :component="EyeIcon" /></template>
        </n-button>
      </n-button-group>

      <div class="actions">
        <span class="save-status">
            <NSpin v-if="form.processing" size="tiny" />
            <span v-else-if="form.wasSuccessful">Saved</span>
            <span v-else class="text-gray-400">Unsaved changes</span>
        </span>
        <n-popconfirm @positive-click="deleteDocument">
          <template #trigger>
            <NButton text circle title="Move to Trash">
              <template #icon><NIcon :component="TrashIcon" size="20" /></template>
            </NButton>
          </template>
          Are you sure you want to move this document to the trash?
        </n-popconfirm>

        <NButton text circle @click="showInfoPanel = true" title="View file info">
          <template #icon><NIcon :component="InfoIcon" size="20" /></template>
        </NButton>
      </div>
    </header>

    <main class="editor-main" :class="`mode-${editorMode}`">
      <div class="editor-pane-wrapper">
        <DocumentEditor v-model:title="form.title" v-model:content="form.content" />
      </div>
      <div class="editor-preview-pane">
        <h1 class="preview-title">{{ form.title }}</h1>
        <div class="prose prose-lg dark:prose-invert max-w-none" v-html="renderedContent"></div>
      </div>
    </main>
  </div>

  <n-drawer v-model:show="showInfoPanel" :width="380" placement="right">
    <n-drawer-content :title="form.title" body-content-style="padding: 0;">
      <FileInfoPanel :document="document" />
    </n-drawer-content>
  </n-drawer>
</template>

<style scoped>
.editor-layout {
  @apply flex flex-col h-[calc(100vh-64px)] overflow-hidden;
}
.editor-header {
  @apply flex items-center justify-between flex-shrink-0 h-12 px-6;
  background-color: theme('colors.light-bg');
  border-bottom: 1px solid theme('colors.gray.200');
}
.dark .editor-header {
  background-color: theme('colors.dark-bg');
  border-bottom-color: theme('colors.gray.800');
}

.breadcrumbs {
  @apply text-sm text-gray-500 whitespace-nowrap overflow-hidden text-ellipsis;
}
.dark .breadcrumbs {
  @apply text-gray-400;
}
.breadcrumbs > *:not(:last-child)::after {
  content: '/';
  @apply mx-2 text-gray-300;
}
.breadcrumbs span {
  @apply font-medium text-gray-900;
}
.dark .breadcrumbs span {
  @apply text-gray-100;
}

.actions {
  @apply flex items-center gap-4;
}
.save-status {
  @apply text-sm text-gray-500 flex items-center gap-2;
}

/* View Toggling Styles */
.editor-main {
  @apply grid flex-grow overflow-hidden;
}
.editor-main.mode-split {
  @apply grid-cols-2;
}
.editor-main.mode-edit {
  @apply grid-cols-1;
}
.editor-main.mode-preview {
  @apply grid-cols-1;
}
.editor-main.mode-edit .editor-preview-pane {
  @apply hidden;
}
.editor-main.mode-preview .editor-pane-wrapper {
  @apply hidden;
}
.editor-pane-wrapper {
  @apply h-full overflow-hidden;
}

.editor-preview-pane {
  @apply p-8 overflow-y-auto;
  background-color: theme('colors.light-component-bg');
}
.dark .editor-preview-pane {
  background-color: theme('colors.dark-component-bg');
}
.preview-title {
  @apply text-4xl font-bold pb-2 mb-6;
  border-bottom: 1px solid theme('colors.gray.200');
}
.dark .preview-title {
  border-bottom-color: theme('colors.gray.700');
}
</style>
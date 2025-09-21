<script setup lang="ts">
const title = defineModel<string>('title');
const content = defineModel<string>('content');
</script>

<template>
  <div class="editor-pane">
    <input
        type="text"
        v-model="title"
        placeholder="Untitled Document"
        class="editor-title-input"
    />
    <textarea
        v-model="content"
        placeholder="Start writing your document here..."
        class="editor-textarea"
    ></textarea>
  </div>
</template>

<style scoped>
.editor-pane {
  display: flex;
  flex-direction: column;
  height: 100%;
  border-right: 1px solid #e5e7eb;
}
.dark .editor-pane {
  border-right-color: #374151;
}
.editor-title-input, .editor-textarea {
  width: 100%;
  border: none;
  outline: none;
  background-color: transparent;
  color: #111827;
  resize: none;
}
.dark .editor-title-input, .dark .editor-textarea {
  color: #f9fafb;
}
.editor-title-input {
  flex-shrink: 0;
  font-size: 2.25rem;
  font-weight: 700;
  line-height: 2.5rem;
  padding: 2rem 2rem 0.5rem 2rem;
  border-bottom: 1px solid #e5e7eb;
}
.dark .editor-title-input {
  border-bottom-color: #374151;
}
.editor-textarea {
  flex-grow: 1;
  padding: 1.5rem 2rem;
  font-family: 'Courier New', Courier, monospace;
  font-size: 1rem;
  line-height: 1.7;
}
</style>
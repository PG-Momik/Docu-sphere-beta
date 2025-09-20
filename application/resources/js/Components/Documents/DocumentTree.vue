<script setup lang="ts">
import { defineProps, PropType } from 'vue';
import { Link } from '@inertiajs/vue3';

const props = defineProps<{
  documents: Array<any>;
  depth?: number;
}>();

function sorted(children: any[] = []) {
  return [...children].sort((a, b) => (a.order || 0) - (b.order || 0));
}
</script>

<template>
  <ul class="pl-2">
    <li v-for="doc in sorted(documents)" :key="doc.id" class="mb-1">
      <div class="flex items-center gap-2">
        <span v-if="doc.is_folder" class="font-medium">📁</span>
        <span v-else>📄</span>
        <Link :href="`/documents/${doc.id}`">{{ doc.title }}</Link>
      </div>

      <DocumentTree v-if="doc.children && doc.children.length" :documents="doc.children" />
    </li>
  </ul>
</template>

<script lang="ts">
/* recursive registration for self reference */
import { defineComponent } from 'vue';
defineComponent({
  components: {
    DocumentTree: (await import('./DocumentTree.vue')).default
  }
});
</script>

<script setup lang="ts">
import { ref, watch, onMounted } from 'vue';
import { defineProps, defineEmits } from 'vue';
import { usePage } from '@inertiajs/vue3';

const props = defineProps<{
  selectedTags?: Array<any>;
}>();

const emit = defineEmits<{
  (e: 'update:selectedTags', value: any[]): void;
}>();

const page = usePage();
const availableTags = ref<Array<any>>(page.props.tags || []);
const selected = ref<Array<any>>(props.selectedTags ? [...props.selectedTags] : []);

watch(() => props.selectedTags, (v) => {
  selected.value = v ? [...v] : [];
});

function toggle(tag: any) {
  const idx = selected.value.findIndex((t) => t.id === tag.id);
  if (idx === -1) selected.value.push(tag);
  else selected.value.splice(idx, 1);
  emit('update:selectedTags', selected.value);
}
</script>

<template>
  <div class="flex gap-2 flex-wrap">
    <button
        v-for="t in availableTags"
        :key="t.id"
        @click="() => toggle(t)"
        class="px-2 py-1 rounded border text-sm"
        :class="selected.find(s => s.id === t.id) ? 'bg-sky-500 text-white' : 'bg-light-bg text-gray-700'"
    >
      {{ t.name }}
    </button>
  </div>
</template>

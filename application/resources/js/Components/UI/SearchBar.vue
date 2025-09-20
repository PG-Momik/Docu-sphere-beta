<script setup lang="ts">
import { defineProps, ref } from 'vue';
import { NInput, NButton } from 'naive-ui';
import { Link } from '@inertiajs/vue3';

const props = defineProps<{
  placeholder?: string;
}>();

const q = ref('');

function onSearch() {
  if (!q.value) return;
  location.href = `/search?q=${encodeURIComponent(q.value)}`;
}
</script>

<template>
  <div class="flex gap-2 items-center">
    <n-input v-model:value="q" :placeholder="props.placeholder || 'Search...'" @keyup.enter="onSearch" />
    <n-button @click="onSearch">Go</n-button>
  </div>
</template>

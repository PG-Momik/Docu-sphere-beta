<script setup lang="ts">
import { defineProps } from 'vue';

const props = defineProps<{
  title?: string;
  description?: string;
}>();
</script>

<template>
  <div class="text-center py-12">
    <div class="text-2xl font-semibold">{{ props.title || 'Nothing here yet' }}</div>
    <div class="mt-2 text-gray-500">{{ props.description || 'Create something to get started.' }}</div>
  </div>
</template>

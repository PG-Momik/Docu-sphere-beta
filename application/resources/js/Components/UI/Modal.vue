<script setup lang="ts">
import { defineProps, defineEmits } from 'vue';
import { NModal } from 'naive-ui';

const props = defineProps<{
  show: boolean;
  title?: string;
  width?: string | number;
}>();

const emit = defineEmits<{
  (e: 'close'): void;
}>();

function handleClose() {
  emit('close');
}
</script>

<template>
  <n-modal v-model:show="props.show" :title="props.title" :show-mask="true" :width="props.width || 600" @close="handleClose">
    <slot />
    <template #action>
      <n-button @click="handleClose">Close</n-button>
    </template>
  </n-modal>
</template>

<script setup lang="ts">
import { ref, watch, onMounted } from 'vue';
import { defineProps, defineEmits } from 'vue';
import { NInput, NButton, NMessageProvider, NMessage } from 'naive-ui';

const props = defineProps<{
  modelValue?: string;
  autosave?: boolean;
  autosaveInterval?: number;
}>();

const emit = defineEmits<{
  (e: 'update:modelValue', value: string): void;
  (e: 'save', value: string): void;
}>();

const value = ref(props.modelValue || '');
const saving = ref(false);
let timer: number | null = null;

watch(() => props.modelValue, (v) => {
  value.value = v || '';
});

function onInput(v: string) {
  value.value = v;
  emit('update:modelValue', v);
}

function save() {
  saving.value = true;
  emit('save', value.value);
  setTimeout(() => (saving.value = false), 600);
}

onMounted(() => {
  if (props.autosave) {
    const interval = props.autosaveInterval || 5000;
    timer = window.setInterval(() => {
      emit('save', value.value);
    }, interval);
  }
});

onUnmounted(() => {
  if (timer) clearInterval(timer);
});
</script>

<template>
  <div class="space-y-2">
    <textarea
        class="w-full min-h-[200px] border rounded p-2"
        v-model="value"
        @input="onInput($event.target.value)"
        placeholder="Write markdown or plain text..."
    ></textarea>

    <div class="flex gap-2 justify-end">
      <n-button @click="save" :loading="saving" size="small" type="primary">Save</n-button>
    </div>
  </div>
</template>

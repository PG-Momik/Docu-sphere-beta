<script setup lang="ts">
import { ref } from 'vue';
import { Head } from '@inertiajs/vue3';
import { NButton, NInput } from 'naive-ui';

const siteName = ref('DocuSphere');
const autosave = ref(true);

function saveSettings() {
  // This is placeholder; submit to /settings route if you create it.
  alert('Settings saved (stub)');
}
</script>

<template>
  <Head title="Settings" />
  <div class="space-y-4">
    <h1 class="text-2xl font-semibold">Settings</h1>

    <div class="max-w-2xl">
      <label class="block mb-1">Site name</label>
      <n-input v-model:value="siteName" />

      <div class="mt-4">
        <label class="inline-flex items-center gap-2">
          <input type="checkbox" v-model="autosave" />
          <span>Autosave drafts</span>
        </label>
      </div>

      <div class="mt-4">
        <n-button type="primary" @click="saveSettings">Save Settings</n-button>
      </div>
    </div>
  </div>
</template>

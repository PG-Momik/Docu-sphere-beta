<template>
  <div>
    <h1>Hello World from Vue 3 + Inertia + TypeScript!</h1>
    <p>This is rendered server-side routed, client-side rendered.</p>
    <p>Message: {{ message }}</p>
  </div>
</template>

<script setup lang="ts">
import { ref } from 'vue'

const message = ref<string>('TypeScript is working!')
</script>

<style scoped>
h1{
  color: red;
}
</style>
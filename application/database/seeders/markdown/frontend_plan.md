# Frontend Planning: Task List

This document tracks the required tasks for the v1.0 frontend launch.

## Component Library (`Vue.js`)

- [x] Setup Naive UI theme provider
- [x] Create reusable Button component
- [ ] Create a more advanced Modal component
- [ ] Implement the `StarButton.vue`

## Page Implementation

- [x] Build the main `AppLayout.vue`
- [x] Implement the `Show.vue` editor view
- [ ] Refactor the `Index.vue` grid for mobile
- [ ] Build the "All Tags" management page

Here's an example of a Vue component:
```vue
<script setup>
import { ref } from 'vue';

const count = ref(0);
</script>

<template>
  <button @click="count++">
    You clicked me {{ count }} times.
  </button>
</template>
```

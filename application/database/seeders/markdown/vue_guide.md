# Vue.js Best Practices

This guide outlines our team's conventions for writing Vue 3 components.

## 1. Use `<script setup>`

The Composition API with `<script setup>` is the standard for all new components. It is more concise and performant.

*   State should be managed with `ref` and `reactive`.
*   Props and emits should be defined with `defineProps` and `defineEmits`.

## 2. Component Naming

Component file names should always be `PascalCase.vue`. For example: `DocumentEditor.vue`.

## 3. Style Scoping

Always use `<style scoped>` to prevent CSS from leaking into other components.

> When global styles are absolutely necessary, they should be placed in the main `resources/css/app.css` file with a clear comment explaining their purpose.

This keeps our CSS predictable and maintainable.
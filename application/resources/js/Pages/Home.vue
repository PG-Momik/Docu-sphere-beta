<script setup lang="ts">
// Props passed from HomeController
interface Props {
    message?: string;
    userName?: string;
}
const props = withDefaults(defineProps<Props>(), {
    message: 'Welcome to your DocuSphere project!',
    userName: 'User',
});

// Example of using Naive UI services within a page component
import { useMessage, NButton, NCard, NSpace } from 'naive-ui'; // Explicitly import components if not auto-imported
const message = useMessage(); // Must be called within setup()

const greet = () => {
    message.success(`Hello, ${props.userName}!`);
};
</script>

<template>
    <n-card title="Welcome to DocuSphere!" class="mb-6 rounded-lg shadow-sm bg-light-bg dark:bg-gray-800 dark:border-gray-700">
        <p class="text-gray-700 dark:text-gray-300">This is your starting page. {{ props.message }}</p>
        <p class="text-gray-600 mt-2 dark:text-gray-400">You can start creating documents and organizing your knowledge here.</p>
        <n-button type="primary" @click="greet" class="mt-4 rounded-md px-4 py-2">
            Say Hello!
        </n-button>
    </n-card>

    <n-card title="Quick Links" class="mt-6 rounded-lg shadow-sm bg-light-bg dark:bg-gray-800 dark:border-gray-700">
        <n-space>
            <n-button class="rounded-md px-4 py-2">View All Documents</n-button>
            <n-button type="info" class="rounded-md px-4 py-2">Create New Document</n-button>
            <n-button type="tertiary" class="rounded-md px-4 py-2">Explore Settings</n-button>
        </n-space>
    </n-card>
</template>

<style scoped>
.n-card {
    margin-bottom: 24px; /* Example spacing, can be done with Tailwind too */
}
</style>
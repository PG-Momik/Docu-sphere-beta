<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';
import { type Document } from '@/Types';
import { NIcon, NList, NListItem, NThing, NEmpty } from 'naive-ui';
import { DocumentTextOutline as DocumentIcon } from '@vicons/ionicons5';

defineOptions({ layout: AppLayout });

// We need to update our local Document type definition to expect the new properties
interface RecentDocument extends Document {
  full_path: string;
  last_opened_at_for_humans: string;
  created_at_for_humans: string;
}

const props = defineProps<{
  documents: RecentDocument[];
}>();
</script>

<template>
  <Head title="Recent Documents" />

  <div class="max-w-4xl mx-auto space-y-4">
    <h1 class="text-2xl font-semibold dark:text-gray-100">Recent Documents</h1>
    <NEmpty v-if="!documents.length" description="You haven't opened any documents yet." class="mt-16" />

    <n-list v-else hoverable clickable bordered class="bg-white dark:bg-gray-800 rounded-lg">
      <n-list-item v-for="doc in documents" :key="doc.id">
        <Link :href="`/documents/${doc.id}`" class="w-full">
          <n-thing>
            <template #avatar>
              <n-icon size="24" class="text-gray-500"><DocumentIcon /></n-icon>
            </template>

            <template #header>
              <span class="font-medium text-base text-gray-800 dark:text-gray-200">
                {{ doc.title }}
              </span>
            </template>

            <template #description>
              <!--
                THE FIX IS HERE:
                Displaying the parent_path in the "black box" style.
              -->
              <div class="text-sm text-gray-500 dark:text-gray-400 flex items-center gap-2 mt-1">
                <span class="font-mono text-xs bg-gray-100 dark:bg-gray-900 p-1 rounded">
                    {{ doc.parent_path }}/
                </span>
              </div>
              <div class="text-xs text-gray-500 dark:text-gray-400 flex items-center gap-2 mt-1">
                <span>Viewed {{ doc.last_opened_at_for_humans }}</span>
                <span>·</span>
                <span>Created On {{ doc.created_at }}</span>
              </div>
            </template>
          </n-thing>
        </Link>
      </n-list-item>
    </n-list>
  </div>
</template>
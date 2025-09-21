<script setup lang="ts">
import {Head} from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';
import MasterSqlPad from '@/Components/Dashboard/MasterSqlPad.vue';
import ChartWidget from '@/Components/Dashboard/ChartWidget.vue';

defineOptions({layout: AppLayout});

</script>
<template>
  <Head title="Dashboard"/>

  <div class="space-y-4">
    <div>
      <h1 class="text-3xl font-bold text-gray-800 dark:text-gray-100">Dashboard</h1>
      <p class="mt-2 text-gray-500 dark:text-gray-400">An interactive, queryable overview of your knowledge base.</p>
    </div>

    <MasterSqlPad/>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
      <ChartWidget
          title="Content Breakdown (Files vs. Folders)"
          chart-type="donut"
          endpoint="/stats/content-breakdown"
          info-text="Expected SQL columns: type (text), count (numeric)"
      />

      <ChartWidget
          title="Documents per Top-Level Folder"
          chart-type="bar"
          endpoint="/stats/folder-content-count"
          info-text="Expected SQL columns: title (text), document_count (numeric)"
      />

      <div class="lg:col-span-2">
        <div class="lg:col-span-2">
          <ChartWidget
              title="Creation Activity (Last Year by Month)"
              chart-type="line"
              endpoint="/stats/creation-timeline?groupBy=month"
              info-text="Expected SQL columns: date (text), count (numeric)"
          />
        </div>
      </div>
    </div>
  </div>
</template>
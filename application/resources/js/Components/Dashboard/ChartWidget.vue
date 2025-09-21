<script setup lang="ts">
import {computed, onMounted, ref} from 'vue';
import VueApexCharts from 'vue3-apexcharts';
import {NAlert, NButton, NCollapseTransition, NDataTable, NIcon, NPopover, NSpin} from 'naive-ui';
import {
  BarChartOutline as ChartIcon,
  ChevronDown as ChevronDownIcon,
  ChevronUp as ChevronUpIcon,
  CodeSlashOutline as CodeIcon,
  InformationCircleOutline as InfoIcon, PlaySharp
} from '@vicons/ionicons5';
import {Codemirror} from 'vue-codemirror';
import {sql} from '@codemirror/lang-sql';
import {oneDark} from '@codemirror/theme-one-dark';
import axios from 'axios';

const props = defineProps<{
  title: string;
  chartType: 'bar' | 'donut' | 'line';
  endpoint: string;
  infoText: string;
}>();

const query = ref('');
const chartData = ref<{ labels: string[], series: number[] } | null>(null);
const tableData = ref<{ headers: any[], data: any[] } | null>(null);
const error = ref<string | null>(null);
const isLoading = ref(true);

const isExpanded = ref(true);
const showQueryView = ref(false);

const isDarkMode = computed(() => document.documentElement.classList.contains('dark'));
const codemirrorExtensions = computed(() => {
  const exts = [sql()];
  if (isDarkMode.value) exts.push(oneDark);
  return exts;
});

function processResponse(responseData: any) {
  const {headers, data} = responseData;

  tableData.value = {headers: headers.map((h: string) => ({title: h, key: h})), data};

  if (data.length > 0 && headers.length >= 2) {
    const labels = data.map((row: any) => row[headers[0]]);
    const series = data.map((row: any) => Number(row[headers[1]]));

    if (!series.some(isNaN)) {
      chartData.value = {labels, series};
    } else {
      chartData.value = null; // Mark as not chartable
    }
  } else {
    chartData.value = {labels: [], series: []}; // Handle empty but valid result
  }
}

// Fetches the initial data for the chart
async function fetchInitialData() {
  isLoading.value = true;
  error.value = null;
  try {
    const response = await axios.get(props.endpoint);
    query.value = response.data.query; // Set the query for the code view
    processResponse(response.data.data); // Process the data part
  } catch (e: any) {
    error.value = 'Failed to load initial chart data.';
  } finally {
    isLoading.value = false;
  }
}

// Executes the user-edited query from the Codemirror editor
async function executeCustomQuery() {
  isLoading.value = true;
  error.value = null;
  chartData.value = null;
  tableData.value = null;
  try {
    const response = await axios.post('sql-query/execute', {query: query.value});
    processResponse(response.data);
  } catch (e: any) {
    error.value = e.response?.data?.error || 'An unexpected error occurred.';
  } finally {
    isLoading.value = false;
  }
}

onMounted(fetchInitialData);

const chartOptions = computed(() => {
  const labels = chartData.value?.labels || [];
  const baseOptions = {
    chart: {toolbar: {show: false}},
    theme: {mode: isDarkMode.value ? 'dark' : 'light'},
    noData: {text: 'No data to display.'}
  };
  if (props.chartType === 'donut') return {...baseOptions, labels: labels, legend: {position: 'bottom'}};
  return {...baseOptions, xaxis: {categories: labels}};
});

const series = computed(() => {
  const seriesData = chartData.value?.series || [];
  if (props.chartType === 'donut') return seriesData;
  return [{name: 'Value', data: seriesData}];
});
</script>

<template>
  <div class="chart-widget">
    <div class="header">
      <h3 class="title">{{ title }}</h3>
      <div class="controls">
        <n-popover trigger="hover">
          <template #trigger>
            <n-button text circle size="large">
              <n-icon :component="InfoIcon" size="large"/>
            </n-button>
          </template>
          {{ infoText }}
        </n-popover>
        <n-button text circle @click="showQueryView = !showQueryView" title="Toggle SQL Editor">
          <template #icon>
            <n-icon :component="showQueryView ? ChartIcon : CodeIcon"/>
          </template>
        </n-button>
        <n-button text circle @click="isExpanded = !isExpanded" title="Toggle Collapse">
          <template #icon>
            <n-icon :component="isExpanded ? ChevronUpIcon : ChevronDownIcon"/>
          </template>
        </n-button>
        <n-button type="primary" @click="executeCustomQuery" :loading="isLoading" size="small">
          <template #icon>
            <n-icon :component="PlaySharp"/>
          </template>
        </n-button>
      </div>
    </div>

    <n-collapse-transition :show="isExpanded">
      <div class="content">
        <div v-if="isLoading && !error" class="loading-overlay"><n-spin /></div>

        <!-- THE FIX: The template structure is now different -->
        <div v-if="!showQueryView && !error" class="view">
          <VueApexCharts v-if="chartData" :type="chartType" height="280" :options="chartOptions" :series="series" />
          <div v-else class="fallback-text">Query result is not chartable. Toggle to Code View to see the raw data.</div>
        </div>

        <div v-if="showQueryView" class="view space-y-3">
          <div class="editor-container">
            <codemirror v-model="query" :style="{ height: '150px' }" :extensions="codemirrorExtensions" />
          </div>
          <div class="table-container">
            <NAlert v-if="error" type="error" title="Query Error" closable @close="error = null">{{ error }}</NAlert>
            <n-data-table v-if="tableData && tableData.data.length > 0 && !error" :columns="tableData.headers" :data="tableData.data" size="tiny" striped :max-height="120" />
          </div>
        </div>
      </div>
    </n-collapse-transition>
  </div>
</template>

<style scoped>
.chart-widget {
  @apply bg-white dark:bg-gray-800 rounded-lg p-4 border border-gray-200 dark:border-gray-700 flex flex-col;
}

.header {
  @apply flex items-center justify-between;
}

.title {
  @apply text-base font-semibold text-gray-700 dark:text-gray-300;
}

.controls {
  @apply flex items-center gap-2 text-gray-400;
}

.content {
  @apply mt-4 flex-grow min-h-[320px] relative;
}

.view {
  @apply w-full h-full;
}

.loading-overlay {
  @apply absolute inset-0 flex items-center justify-center;
}

.fallback-text {
  @apply text-center text-sm text-gray-400 p-8 flex items-center justify-center h-full;
}

.editor-container {
  @apply border border-gray-300 dark:border-gray-600 rounded-md overflow-hidden text-sm;
}

.footer {
  @apply flex justify-end;
}

.table-container {
  @apply flex-grow;
}
</style>
<script setup>
import { computed, provide } from "vue";
import { use } from "echarts/core";
import { CanvasRenderer } from "echarts/renderers";
import { BarChart, LineChart, PieChart } from "echarts/charts";
import {
  GridComponent,
  TooltipComponent,
  LegendComponent,
  TitleComponent,
  DatasetComponent,
} from "echarts/components";
import VChart, { THEME_KEY } from "vue-echarts";

// Register ECharts modules (same as editor but minimal)
use([
  CanvasRenderer,
  BarChart,
  LineChart,
  PieChart,
  GridComponent,
  TooltipComponent,
  LegendComponent,
  TitleComponent,
  DatasetComponent,
]);

provide(THEME_KEY, "dark");

const props = defineProps({
  config: {
    type: Object,
    required: true,
  },
  height: {
    type: String,
    default: "100%",
  },
});

/**
 * Compute ECharts option from the provided config.
 * Supports the nested structure used by the Advanced Editor.
 */
const chartOption = computed(() => {
  const config = props.config || {};
  const type = config.type || "bar";
  const data = config.data || [
    ["Category", "Value"],
    ["A", 10],
    ["B", 20],
  ];
  const theme = config.theme || { colors: ["#2dd4bf", "#14b8a6", "#0d9488"] };

  if (type === "pie") {
    return {
      backgroundColor: "transparent",
      series: [
        {
          type: "pie",
          radius: ["50%", "80%"],
          avoidLabelOverlap: false,
          itemStyle: { borderRadius: 5 },
          label: { show: false },
          data: data.slice(1).map((row) => ({ name: row[0], value: row[1] })),
        },
      ],
      color: theme.colors,
    };
  }

  // Multi-series for Bar/Line
  const headers = data[0];
  const series = [];
  for (let col = 1; col < headers.length; col++) {
    series.push({
      name: headers[col],
      data: data.slice(1).map((row) => row[col]),
      type: type,
      smooth: true,
      itemStyle: { borderRadius: [2, 2, 0, 0] },
    });
  }

  return {
    backgroundColor: "transparent",
    grid: { top: 10, bottom: 20, left: 30, right: 10 },
    xAxis: {
      type: "category",
      data: data.slice(1).map((row) => row[0]),
      axisLabel: { show: false },
      axisLine: { lineStyle: { color: "rgba(255,255,255,0.05)" } },
    },
    yAxis: {
      type: "value",
      axisLabel: { show: false },
      splitLine: { lineStyle: { color: "rgba(255,255,255,0.05)" } },
    },
    series: series,
    color: theme.colors,
  };
});
</script>

<template>
  <div
    :style="{ height: height }"
    class="w-full relative overflow-hidden pointer-events-none"
  >
    <v-chart class="h-full w-full" :option="chartOption" autoresize />
  </div>
</template>

<script setup>
import { ref, onMounted, computed, provide } from "vue";
import { useRoute, useRouter } from "vue-router";
import { chartService } from "../../services/charts";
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
import draggable from "vuedraggable";
import ColorPicker from "../../components/ui/ColorPicker.vue";

// Register ECharts modules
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

const route = useRoute();
const router = useRouter();
const chartId = route.params.id;

const chart = ref(null);
const loading = ref(true);
const activeTab = ref("settings"); // Right side: settings, data
const leftTab = ref("charts"); // Left side: charts, text, elements, images
const saving = ref(false);
const showStreaming = ref(false);
const showColorPicker = ref(null); // Track which series color picker is open
const pickerPosition = ref({ top: 0, left: 0 });

const toggleColorPicker = (event, j) => {
  if (showColorPicker.value === j) {
    showColorPicker.value = null;
    return;
  }

  const rect = event.currentTarget.getBoundingClientRect();
  pickerPosition.value = {
    top: rect.bottom + window.scrollY + 8,
    left: rect.right + window.scrollX - 256 // 256 is the width of the picker (w-64)
  };
  showColorPicker.value = j;
};

// Editor State
const editorConfig = ref({
  title: "",
  type: "bar",
  canvasElements: [], // Store for dropped elements
  theme: {
    colors: ["#2dd4bf", "#14b8a6", "#0d9488", "#0f766e"],
    font: "Inter",
  },
  data: [
    ["", "Sales"],
    ["A", 100],
    ["B", 200],
    ["C", 150],
  ],
});

// Library items for Drag & Drop
const libraryItems = {
  charts: [
    {
      id: "bar-tmp",
      name: "Gráfico de Barras",
      icon: "📊",
      type: "chart",
      config: { type: "bar" },
    },
    {
      id: "line-tmp",
      name: "Gráfico de Líneas",
      icon: "📈",
      type: "chart",
      config: { type: "line" },
    },
    {
      id: "pie-tmp",
      name: "Gráfico Circular",
      icon: "🥧",
      type: "chart",
      config: { type: "pie" },
    },
  ],
  text: [
    {
      id: "h1-tmp",
      name: "Título",
      icon: "H1",
      type: "text",
      content: "Doble clic para editar",
      fontSize: 24,
    },
    {
      id: "p-tmp",
      name: "Párrafo",
      icon: "¶",
      type: "text",
      content: "Añade texto descriptivo aquí...",
      fontSize: 16,
    },
  ],
  elements: [
    { id: "rect-tmp", name: "Cuadrado", icon: "⬛", type: "shape" },
    { id: "circle-tmp", name: "Círculo", icon: "⚫", type: "shape" },
  ],
  images: [],
};

// Handle Drag & Drop Logic
const cloneItem = (item) => {
  return {
    ...item,
    uuid: Math.random().toString(36).substr(2, 9),
    x: 50, // Initial dropped positions
    y: 50,
    align: "center", // Default alignment
  };
};

const activeElement = ref(null);
const lastSaved = ref(new Date());

const selectElement = (element) => {
  activeElement.value = element;
  // If it's a chart, we might want to switch to data tab automatically
  if (element.type === "chart") {
    activeTab.value = "data";
  } else {
    activeTab.value = "settings";
  }
};

const onCanvasAdd = (evt) => {
  console.log("Element added to canvas:", evt);
  // Automatically select the newly added element
  if (editorConfig.value.canvasElements.length > 0) {
    activeElement.value =
      editorConfig.value.canvasElements[
      editorConfig.value.canvasElements.length - 1
      ];
  }
};

// ECharts Options
const chartOption = computed(() => {
  const data = editorConfig.value.data;
  const headers = data[0];
  const rows = data.slice(1);

  if (editorConfig.value.type === "pie") {
    return {
      backgroundColor: "transparent",
      tooltip: { trigger: "item" },
      legend: { bottom: "5%", left: "center", textStyle: { color: "#99f6e4" } },
      series: [
        {
          name: editorConfig.value.title,
          type: "pie",
          radius: ["40%", "70%"],
          avoidLabelOverlap: false,
          itemStyle: {
            borderRadius: 10,
            borderColor: "#042f2e",
            borderWidth: 2,
          },
          label: { show: false, position: "center" },
          emphasis: {
            label: {
              show: true,
              fontSize: 18,
              fontWeight: "bold",
              color: "#fff",
            },
          },
          labelLine: { show: false },
          data: rows.map((row) => ({ name: row[0], value: row[1] })),
        },
      ],
      color: editorConfig.value.theme.colors,
    };
  }

  // Multi-series for Bar/Line
  const series = [];
  for (let col = 1; col < headers.length; col++) {
    series.push({
      name: headers[col],
      data: rows.map((row) => row[col]),
      type: editorConfig.value.type,
      smooth: true,
      itemStyle: { borderRadius: [4, 4, 0, 0] },
    });
  }

  // Conditional configuration based on chart type
  const isPieChart = editorConfig.value.type === 'pie';

  return {
    backgroundColor: "transparent",
    tooltip: { trigger: isPieChart ? "item" : "axis" },
    legend: { bottom: "0", textStyle: { color: "#99f6e4" } },
    grid: isPieChart ? undefined : {
      left: "3%",
      right: "4%",
      bottom: "15%",
      containLabel: true,
      z: 1 // Grid below bars
    },
    xAxis: isPieChart ? undefined : {
      type: "category",
      data: rows.map((row) => row[0]),
      axisLabel: { color: "#99f6e4" },
      z: 2 // Axis above grid
    },
    yAxis: isPieChart ? undefined : {
      type: "value",
      axisLabel: { color: "#99f6e4" },
      splitLine: {
        show: true,
        lineStyle: { color: "rgba(45, 212, 191, 0.05)" },
        z: 0 // Grid lines below everything
      },
      z: 2 // Axis above grid
    },
    series: series,
    color: editorConfig.value.theme.colors,
  };
});

onMounted(async () => {
  try {
    const data = await chartService.getById(chartId);
    chart.value = data;
    editorConfig.value.title = data.title;
    editorConfig.value.type = data.type || "bar";

    if (data.chart_config) {
      // Merge all config properties to ensure data, theme, and elements are restored
      if (data.chart_config.canvasElements) {
        editorConfig.value.canvasElements = data.chart_config.canvasElements;
      }
      if (data.chart_config.data) {
        editorConfig.value.data = data.chart_config.data;

        // Fix: Normalize null values in data headers to prevent parsing errors
        if (editorConfig.value.data[0] && editorConfig.value.data[0][0] === null) {
          editorConfig.value.data[0][0] = "";
        }
      }
      if (data.chart_config.theme) {
        editorConfig.value.theme = {
          ...editorConfig.value.theme,
          ...data.chart_config.theme,
        };
      }
      // Restore global type if saved
      if (data.chart_config.type) {
        editorConfig.value.type = data.chart_config.type;
      }

      // Fix: Auto-create chart element if canvasElements is empty but chart type exists
      if (editorConfig.value.canvasElements.length === 0 && editorConfig.value.type) {
        const chartTypeNames = {
          bar: 'Barras',
          line: 'Líneas',
          pie: 'Circular'
        };
        const chartIcons = {
          bar: '📊',
          line: '📈',
          pie: '🥧'
        };

        editorConfig.value.canvasElements.push({
          id: `${editorConfig.value.type}-auto`,
          name: `Gráfico de ${chartTypeNames[editorConfig.value.type] || editorConfig.value.type}`,
          icon: chartIcons[editorConfig.value.type] || '📊',
          type: 'chart',
          uuid: Math.random().toString(36).substr(2, 9),
          x: 50,
          y: 50,
          align: 'center'
        });
      }
    }
  } catch (err) {
    console.error("Failed to load chart:", err);
  } finally {
    loading.value = false;
  }
});

const saveChart = async () => {
  saving.value = true;
  try {
    await chartService.update(chartId, {
      title: editorConfig.value.title,
      type: editorConfig.value.type,
      chart_config: editorConfig.value,
    });
    lastSaved.value = new Date();
  } catch (err) {
    console.error("Save failed:", err);
  } finally {
    saving.value = false;
  }
};
</script>

<template>
  <div class="h-screen bg-slate-950 flex flex-col overflow-hidden text-aqua-100 font-sans selection:bg-aqua-500/30"
    dir="ltr">
    <!-- TOP NAVIGATION BAR -->
    <header
      class="h-14 border-b border-aqua-500/10 flex items-center justify-between px-6 bg-slate-900/80 backdrop-blur-2xl z-20 shrink-0">
      <div class="flex items-center gap-4">
        <button @click="router.back()" class="p-2 hover:bg-white/5 rounded-lg transition-colors text-aqua-400 group">
          <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 transition-transform group-hover:-translate-x-0.5"
            fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
          </svg>
        </button>
        <div class="h-6 w-px bg-white/10"></div>
        <div>
          <h1 class="font-black text-sm tracking-tight text-white">
            {{ editorConfig.title || "Diseño sin título" }}
          </h1>
          <p class="text-[9px] text-aqua-200/50 font-bold uppercase tracking-widest flex items-center gap-2">
            <span class="w-1.5 h-1.5 rounded-full bg-aqua-500/80"></span>
            Último guardado: {{ lastSaved.toLocaleTimeString() }}
          </p>
        </div>
      </div>

      <div class="flex items-center gap-4">
        <div class="hidden md:flex items-center bg-slate-950/50 rounded-lg p-1 border border-white/5 mr-2">
          <button
            class="px-3 py-1.5 text-[9px] font-black uppercase tracking-widest text-aqua-400 bg-aqua-500/20 rounded-md border border-aqua-500/30">
            Diseño
          </button>
          <button
            class="px-3 py-1.5 text-[9px] font-black uppercase tracking-widest text-aqua-200/40 hover:text-aqua-200/60 transition-colors">
            Previsualización
          </button>
        </div>
        <button @click="saveChart" :disabled="saving"
          class="px-6 py-2 bg-aqua-500 hover:bg-aqua-400 text-slate-950 font-black rounded-lg transition-all shadow-xl shadow-aqua-500/20 text-[10px] uppercase tracking-widest flex items-center gap-2"
          id="save-button">
          <span v-if="saving" class="animate-spin rounded-full h-3 w-3 border-b-2 border-slate-900"></span>
          <svg v-else xmlns="http://www.w3.org/2000/svg" class="h-3 w-3" fill="none" viewBox="0 0 24 24"
            stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
              d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4" />
          </svg>
          {{ saving ? "Guardando..." : "Guardar Cambios" }}
        </button>
      </div>
    </header>

    <div class="flex-1 flex overflow-hidden" @click="activeElement = null">
      <!-- FAR LEFT TOOLBAR (Icons) -->
      <nav class="w-16 border-r border-white/5 bg-slate-900/60 flex flex-col items-center py-6 gap-6 z-10 shrink-0">
        <button v-for="item in [
          {
            id: 'charts',
            icon: 'M11 3.055A9.001 9.001 0 1020.945 13H11V3.055z M20.488 9H15V3.512A9.025 9.025 0 0120.488 9z',
            label: 'Gráficos',
          },
          {
            id: 'text',
            icon: 'M4 8V4m0 0h4M4 4l5 5m11-1V4m0 0h-4m4 0l-5 5M4 16v4m0 0h4m-4 0l5-5m11 5l-5-5m5 5v-4m0 4h-4',
            label: 'Texto',
            isPath: true,
          },
          {
            id: 'elements',
            icon: 'M4 6h16M4 12h16m-7 6h7',
            label: 'Formas',
            isPath: true,
          },
          {
            id: 'images',
            icon: 'M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z',
            label: 'Multimedia',
            isPath: true,
          },
        ]" :key="item.id" @click="leftTab = item.id" :class="[
          'p-3 rounded-2xl transition-all group relative',
          leftTab === item.id
            ? 'bg-aqua-500/20 text-aqua-400 shadow-[0_0_20px_-10px_cyan]'
            : 'text-aqua-200/40 hover:text-aqua-200/70 hover:bg-white/10',
        ]">
          <svg v-if="item.isPath" xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24"
            stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" :d="item.icon" />
          </svg>
          <svg v-else xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" viewBox="0 0 24 24" fill="currentColor">
            <path :d="item.icon" />
          </svg>

          <!-- Tooltip -->
          <span
            class="absolute left-full ml-4 px-2 py-1 bg-slate-800 text-[10px] font-bold rounded opacity-0 group-hover:opacity-100 pointer-events-none transition-opacity z-50 whitespace-nowrap border border-white/10 uppercase tracking-widest">{{
              item.label }}</span>
        </button>
      </nav>

      <!-- SECONDARY SIDEBAR (Library) -->
      <aside
        class="w-64 border-r border-white/5 bg-slate-900/20 flex flex-col shrink-0 overflow-hidden backdrop-blur-md">
        <div class="px-6 py-6 shrink-0">
          <h3 class="text-[10px] font-black uppercase tracking-[0.4em] text-aqua-200/50 mb-5">
            Añadir {{ leftTab === 'charts' ? 'Gráficos' : leftTab === 'text' ? 'Texto' : leftTab === 'elements' ?
              'Formas' : 'Multimedia' }}
          </h3>
          <div class="relative group">
            <input type="text" placeholder="Buscar recursos..."
              class="w-full bg-slate-950/60 border border-white/10 rounded-xl px-9 py-2.5 text-[11px] focus:outline-none focus:border-aqua-500/40 transition-all font-medium placeholder:text-white/30" />
            <svg class="w-4 h-4 absolute left-3 top-1/2 -translate-y-1/2 text-white/30" fill="none"
              stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
            </svg>
          </div>
        </div>

        <div class="flex-1 overflow-y-auto px-6 pb-8 custom-scrollbar">
          <draggable :list="libraryItems[leftTab] || []" :group="{ name: 'canvas', pull: 'clone', put: false }"
            :clone="cloneItem" :sort="false" item-key="id" class="grid grid-cols-2 gap-4">
            <template #item="{ element }">
              <div
                class="aspect-square bg-slate-800/20 border border-white/5 rounded-2xl flex flex-col items-center justify-center gap-3 cursor-grab active:cursor-grabbing hover:border-aqua-500/20 hover:bg-aqua-500/5 transition-all group relative overflow-hidden">
                <span class="text-3xl group-hover:scale-125 transition-transform duration-500 ease-out z-10">{{
                  element.icon }}</span>
                <span
                  class="text-[8px] font-black uppercase tracking-[0.2em] text-aqua-200/50 group-hover:text-aqua-400 z-10">{{
                    element.name }}</span>
                <div
                  class="absolute inset-0 bg-gradient-to-br from-aqua-500/0 to-aqua-500/0 group-hover:from-aqua-500/5 transition-all">
                </div>
              </div>
            </template>
          </draggable>

          <div v-if="leftTab === 'images'"
            class="mt-8 border-2 border-dashed border-white/5 rounded-2xl p-8 text-center hover:border-aqua-500/10 transition-colors cursor-pointer">
            <p class="text-[10px] font-bold text-aqua-200/40 uppercase tracking-widest leading-relaxed">
              Suelta imágenes aquí <br />
              o <span class="text-aqua-400">Sube un archivo</span>
            </p>
          </div>
        </div>
      </aside>

      <!-- MAIN CANVAS AREA -->
      <main
        class="flex-1 bg-slate-950 p-12 overflow-y-auto flex flex-col items-center relative select-none custom-scrollbar">
        <!-- Grid Backdrop -->
        <div class="absolute inset-0 opacity-[0.02] pointer-events-none sticky top-0 h-screen" style="
            background-image: radial-gradient(#2dd4bf 2px, transparent 2px);
            background-size: 40px 40px;
          "></div>

        <!-- CANVAS / DROP ZONE -->
        <div
          class="w-full max-w-4xl bg-slate-900/10 border border-white/5 shadow-2xl shadow-black/50 min-h-[800px] pb-32 relative z-10 rounded-[32px] overflow-hidden"
          @click.stop>
          <draggable v-model="editorConfig.canvasElements" group="canvas" item-key="uuid" @add="onCanvasAdd"
            class="flex flex-col gap-8 p-12" handle=".drag-handle">
            <template #header>
              <!-- Empty State -->
              <div v-if="!editorConfig.canvasElements.length"
                class="absolute inset-0 flex flex-col items-center justify-center text-aqua-200/5 pointer-events-none">
                <div
                  class="w-24 h-24 mb-6 border-2 border-dashed border-aqua-500/5 rounded-[40px] flex items-center justify-center">
                  <svg xmlns="http://www.w3.org/2000/svg" class="h-10 w-10" fill="none" viewBox="0 0 24 24"
                    stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M12 4v16m8-8H4" />
                  </svg>
                </div>
                <p class="text-[11px] font-black uppercase tracking-[0.5em] opacity-60 text-center">
                  Suelta elementos para construir <br />
                  tu historia visual
                </p>
              </div>
            </template>

            <template #item="{ element }">
              <div class="relative group/item transition-all" :class="[
                activeElement?.uuid === element.uuid
                  ? 'ring-2 ring-aqua-500/50 rounded-3xl bg-aqua-500/5 p-4 -m-4'
                  : 'hover:bg-white/[0.02] rounded-3xl p-4 -m-4',
              ]" @click.stop="selectElement(element)">
                <!-- Controls Overlay (Top Right) -->
                <div
                  class="absolute -top-2 -right-2 flex gap-2 opacity-0 group-hover/item:opacity-100 transition-opacity z-50">
                  <!-- Drag Handle -->
                  <div
                    class="drag-handle w-6 h-6 bg-slate-800 text-aqua-400 rounded-full flex items-center justify-center cursor-grab active:cursor-grabbing hover:bg-slate-700 border border-white/10">
                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                  </div>
                  <!-- Delete Button -->
                  <button @click.stop="
                    editorConfig.canvasElements =
                    editorConfig.canvasElements.filter(
                      (e) => e.uuid !== element.uuid,
                    );
                  activeElement = null;
                  "
                    class="w-6 h-6 bg-red-500/80 text-white rounded-full flex items-center justify-center hover:bg-red-500 hover:scale-110 transition-all border border-white/10">
                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path d="M6 18L18 6M6 6l12 12" />
                    </svg>
                  </button>
                </div>

                <template v-if="element.type === 'chart'">
                  <div class="w-full h-[400px] pointer-events-auto">
                    <v-chart class="h-full w-full" :option="chartOption" autoresize />
                  </div>
                </template>
                <template v-else-if="element.type === 'text'">
                  <div class="outline-none w-full"
                    :style="{ textAlign: element.align || 'center', fontSize: (element.fontSize || 16) + 'px' }">
                    <!-- Title styling (Fixed) -->
                    <h2 v-if="element.id.startsWith('h1')"
                      class="text-6xl font-black text-white tracking-tight outline-none mb-2" contenteditable="true"
                      @blur="(e) => (element.content = e.target.innerText)"
                      @keydown.enter.prevent="(e) => e.target.blur()">
                      {{ element.content }}
                    </h2>
                    <!-- Paragraph styling (Fixed) -->
                    <p v-else class="text-xl font-medium text-aqua-100/70 leading-relaxed outline-none max-w-2xl"
                      :class="{
                        'mx-auto': (element.align || 'center') === 'center',
                        'ml-auto': (element.align || 'center') === 'right',
                      }" contenteditable="true" @blur="(e) => (element.content = e.target.innerText)">
                      {{ element.content }}
                    </p>
                  </div>
                </template>
                <template v-else-if="element.type === 'shape'">
                  <div :class="[
                    'w-24 h-24 mx-auto bg-aqua-500/10 border border-aqua-500/30 shadow-[0_0_20px_rgba(45,212,191,0.1)]',
                    element.id === 'circle-tmp'
                      ? 'rounded-full'
                      : 'rounded-2xl',
                  ]"></div>
                </template>
              </div>
            </template>
          </draggable>
        </div>

        <div
          class="mt-12 flex items-center gap-6 text-[9px] text-aqua-200/10 font-black uppercase tracking-[0.3em] bg-white/2 rounded-full px-8 py-3 border border-white/5 relative z-10">
          <span>Sección Activa:
            {{ activeElement ? activeElement.name : "Ninguna" }}</span>
          <div class="w-1.5 h-1.5 rounded-full bg-aqua-500/40"></div>
          <span>Modo: Auto-Layout</span>
          <div class="w-1.5 h-1.5 rounded-full bg-aqua-500/40"></div>
          <span class="flex items-center gap-2">
            <span class="w-1.5 h-1.5 rounded-full bg-green-500 animate-pulse"></span>
            Borrador en Vivo
          </span>
        </div>
      </main>

      <!-- RIGHT SETTINGS PANEL (Contextual) -->
      <aside
        class="w-72 border-l border-white/5 bg-slate-900/40 flex flex-col shrink-0 overflow-hidden backdrop-blur-md">
        <div class="flex border-b border-white/5 shrink-0">
          <button v-for="tab in [{ id: 'settings', label: 'Ajustes' }, { id: 'data', label: 'Datos' }]" :key="tab.id"
            @click="activeTab = tab.id" :class="[
              'flex-1 py-5 text-[10px] font-black uppercase tracking-[0.3em] transition-all relative',
              activeTab === tab.id
                ? 'text-aqua-400'
                : 'text-aqua-200/40 hover:text-aqua-200/60',
            ]">
            {{ tab.label }}
            <div v-if="activeTab === tab.id"
              class="absolute bottom-0 left-0 right-0 h-0.5 bg-aqua-500 shadow-[0_0_30px_rgba(20,184,166,0.8)]"></div>
          </button>
        </div>

        <div class="flex-1 overflow-y-auto p-8 space-y-10 custom-scrollbar">
          <div v-if="activeTab === 'settings'" class="space-y-8">
            <!-- Contextual Alignment (only if text is active) -->
            <div v-if="activeElement && activeElement.type === 'text'">
              <label class="block text-[10px] font-black uppercase tracking-[0.2em] text-aqua-200/50 mb-5">Alineación
                del
                Bloque</label>
              <div class="flex bg-slate-950/40 border border-white/5 rounded-2xl p-1 gap-1">
                <button
                  v-for="align in [{ id: 'left', label: 'Izquierda' }, { id: 'center', label: 'Centro' }, { id: 'right', label: 'Derecha' }]"
                  :key="align.id" @click.stop="activeElement.align = align.id" :class="[
                    'flex-1 py-2 text-[10px] font-black uppercase tracking-widest rounded-xl transition-all',
                    activeElement.align === align.id
                      ? 'bg-aqua-500 text-slate-950 shadow-lg'
                      : 'text-aqua-200/40 hover:text-aqua-200/60',
                  ]">
                  {{ align.label }}
                </button>
              </div>
            </div>

            <!-- Font Size Control (only if text is active) -->
            <div v-if="activeElement && activeElement.type === 'text'" @click.stop @mousedown.stop>
              <label class="block text-[10px] font-black uppercase tracking-[0.2em] text-aqua-200/50 mb-3">Tamaño de
                Fuente</label>
              <div class="flex items-center gap-4">
                <input v-model.number="activeElement.fontSize" type="range" min="12" max="72" class="flex-1 h-1.5 bg-slate-950/40 rounded-full appearance-none cursor-pointer
                    [&::-webkit-slider-thumb]:appearance-none
                    [&::-webkit-slider-thumb]:w-4
                    [&::-webkit-slider-thumb]:h-4
                    [&::-webkit-slider-thumb]:rounded-full
                    [&::-webkit-slider-thumb]:bg-aqua-500
                    [&::-webkit-slider-thumb]:cursor-pointer
                    [&::-webkit-slider-thumb]:shadow-lg
                    [&::-webkit-slider-thumb]:shadow-aqua-500/30
                    [&::-moz-range-thumb]:w-4
                    [&::-moz-range-thumb]:h-4
                    [&::-moz-range-thumb]:rounded-full
                    [&::-moz-range-thumb]:bg-aqua-500
                    [&::-moz-range-thumb]:cursor-pointer
                    [&::-moz-range-thumb]:border-0
                    [&::-moz-range-thumb]:shadow-lg
                    [&::-moz-range-thumb]:shadow-aqua-500/30" />
                <span class="text-xs font-black text-aqua-400 w-12 text-right">{{ activeElement.fontSize || 16
                  }}px</span>
              </div>
            </div>

            <!-- Chart Type Selection (only if chart is active or no element selected) -->
            <div v-if="!activeElement || activeElement.type === 'chart'">
              <label class="block text-[10px] font-black uppercase tracking-[0.2em] text-aqua-200/50 mb-5">Tipo de
                Modelo</label>
              <div class="grid grid-cols-3 gap-3">
                <button v-for="type in ['bar', 'line', 'pie']" :key="type" @click="editorConfig.type = type" :class="[
                  'aspect-square rounded-2xl border transition-all flex flex-col items-center justify-center gap-2',
                  editorConfig.type === type
                    ? 'bg-aqua-500/20 border-aqua-500/50 text-aqua-400'
                    : 'bg-slate-800/40 border-white/10 text-aqua-200/30 hover:border-white/20',
                ]">
                  <span class="text-2xl">{{
                    type === "bar" ? "📊" : type === "line" ? "📈" : "🥧"
                  }}</span>
                  <span class="text-[8px] font-black uppercase tracking-widest">{{ type === 'bar' ? 'Barras' : type ===
                    'line'
                    ? 'Líneas' : 'Circular' }}</span>
                </button>
              </div>
            </div>

            <!-- Title Settings -->
            <div>
              <label class="block text-[10px] font-black uppercase tracking-[0.2em] text-aqua-200/50 mb-4">Título
                Principal</label>
              <input v-model="editorConfig.title" type="text"
                class="w-full bg-slate-950/40 border border-white/5 rounded-xl px-5 py-3.5 text-xs focus:outline-none focus:border-aqua-500/30 transition-all text-white placeholder:text-white/5 font-bold"
                placeholder="ej. Análisis Estratégico" />
            </div>

            <!-- Appearance -->
            <div>
              <label class="block text-[10px] font-black uppercase tracking-[0.2em] text-aqua-200/50 mb-5">Paleta
                Visual</label>
              <div class="flex flex-wrap gap-2.5">
                <div v-for="c in editorConfig.theme.colors" :key="c" :style="{ backgroundColor: c }"
                  class="w-8 h-8 rounded-xl border border-white/10 shadow-lg cursor-pointer hover:rotate-6 hover:scale-110 transition-all">
                </div>
                <button
                  class="w-8 h-8 rounded-xl bg-slate-800/40 flex items-center justify-center text-aqua-400 hover:bg-slate-700 transition-colors border border-white/5">
                  <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24"
                    stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M12 4v16m8-8H4" />
                  </svg>
                </button>
              </div>
            </div>
          </div>

          <div v-if="activeTab === 'data'" class="space-y-6">
            <!-- Data Editor (Excel Style Light Mode) -->
            <div class="space-y-4">
              <div class="flex justify-between items-center mb-2 px-1">
                <label class="text-[10px] font-black uppercase tracking-[0.2em] text-aqua-200/50">Datos del
                  Dataset</label>
                <button @click="
                  editorConfig.data[0].push(
                    'Metric ' + editorConfig.data[0].length,
                  );
                editorConfig.data.forEach((row, i) => i > 0 && row.push(0));
                "
                  class="text-[9px] font-black uppercase tracking-widest text-teal-400 hover:text-teal-300 transition-colors">
                  + Añadir Columna
                </button>
              </div>

              <div class="bg-white rounded-xl shadow-2xl shadow-black/20 overflow-hidden border border-gray-200">
                <div class="overflow-x-auto custom-scrollbar-light">
                  <table class="w-full text-[10px] min-w-[300px] border-collapse">
                    <thead>
                      <tr class="bg-gray-100 border-b border-slate-300">
                        <th
                          class="text-left py-2 px-3 text-gray-500 uppercase font-black tracking-widest border-r border-slate-300 w-24">
                          <input v-model="editorConfig.data[0][0]"
                            class="bg-transparent border-none outline-none w-full focus:text-teal-600 transition-colors placeholder:text-gray-300"
                            placeholder="..." />
                        </th>
                        <th v-for="(header, j) in editorConfig.data[0].slice(1)" :key="j"
                          class="text-left py-2 px-3 text-gray-500 uppercase font-black tracking-widest border-r border-slate-300 last:border-r-0 relative">
                          <div class="flex items-center justify-end gap-2 group/th">
                            <!-- Color Square -->
                            <div class="relative">
                              <button @click="toggleColorPicker($event, j - 1)"
                                class="w-3.5 h-3.5 rounded-sm shadow-sm border border-black/5 hover:scale-110 transition-transform cursor-pointer"
                                :style="{ backgroundColor: (editorConfig.theme.colors[j - 1] || '#2dd4bf') }"></button>

                              <Teleport to="body">
                                <div v-if="showColorPicker === j - 1" class="fixed z-[9999]" :style="{
                                  top: pickerPosition.top + 'px',
                                  left: pickerPosition.left + 'px'
                                }">
                                  <!-- Overlay to close on click outside -->
                                  <div class="fixed inset-0 z-[-1]" @click="showColorPicker = null"></div>

                                  <div class="relative">
                                    <ColorPicker v-model="editorConfig.theme.colors[j - 1]"
                                      @update:modelValue="editorConfig.theme.colors[j - 1] = $event" />
                                  </div>
                                </div>
                              </Teleport>
                            </div>

                            <input v-model="editorConfig.data[0][j + 1]"
                              class="bg-transparent border-none outline-none text-right w-16 focus:text-teal-600 transition-colors font-bold text-gray-700" />
                            <button @click="
                              editorConfig.data.forEach((row) =>
                                row.splice(j, 1),
                              )
                              "
                              class="opacity-0 group-hover/th:opacity-100 text-red-500 hover:text-red-600 transition-all font-bold text-base leading-none">
                              ×
                            </button>
                          </div>
                        </th>
                      </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200">
                      <tr v-for="(row, i) in editorConfig.data.slice(1)" :key="i"
                        class="hover:bg-gray-50/50 transition-colors border-b border-slate-200 last:border-b-0">
                        <td class="py-1 px-1 border-r border-slate-200">
                          <input v-model="row[0]" type="text"
                            class="w-full bg-transparent px-2 py-1 focus:bg-teal-50 outline-none rounded-md transition-all text-gray-800 font-bold placeholder:text-gray-300" />
                        </td>
                        <td v-for="(val, j) in row.slice(1)" :key="j"
                          class="py-1 px-1 text-right border-r border-slate-200 last:border-r-0">
                          <input v-model.number="row[j + 1]" type="number"
                            class="bg-transparent px-2 py-1 focus:bg-teal-50 outline-none rounded-md transition-all text-teal-600 font-black text-right w-14" />
                        </td>
                      </tr>
                    </tbody>
                  </table>
                </div>

                <div class="p-3 bg-gray-50 border-t border-gray-200 flex flex-col gap-2">
                  <button @click="
                    editorConfig.data.push([
                      'New Item',
                      ...Array(editorConfig.data[0].length - 1).fill(0),
                    ])
                    "
                    class="w-full py-2.5 bg-white hover:bg-gray-100 rounded-lg text-[9px] font-black uppercase tracking-widest text-gray-400 transition-all border border-gray-200 shadow-sm">
                    + Añadir Fila
                  </button>
                  <button @click="saveChart" :disabled="saving"
                    class="w-full py-2.5 bg-teal-600 hover:bg-teal-700 text-white rounded-lg text-[10px] font-black uppercase tracking-widest transition-all shadow-lg shadow-teal-600/20 disabled:opacity-50">
                    {{ saving ? "Sincronizando..." : "Aplicar y Guardar" }}
                  </button>
                </div>
              </div>
            </div>

            <!-- Streaming Toggle Icon -->
            <div class="pt-4 flex flex-col items-center">
              <button @click="showStreaming = !showStreaming"
                class="p-4 rounded-2xl transition-all group relative border border-white/5 hover:border-aqua-500/30 bg-slate-900/40"
                :class="showStreaming
                  ? 'bg-aqua-500/10 text-aqua-400'
                  : 'text-aqua-200/20'
                  ">
                <!-- WiFi / Transmission Icon -->
                <svg v-if="!showStreaming" xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none"
                  viewBox="0 0 24 24" stroke="currentColor">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M8.111 16.404a5.5 5.5 0 017.778 0M12 20h.01m-7.08-7.071c3.904-3.905 10.236-3.905 14.141 0M1.394 9.393c5.857-5.857 15.355-5.857 21.213 0" />
                </svg>
                <!-- Double Arrow Icon when open -->
                <svg v-else xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24"
                  stroke="currentColor">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M7 16V4m0 0L3 8m4-4l4 4m6 0v12m0 0l4-4m-4 4l-4-4" />
                </svg>

                <span
                  class="absolute top-full mt-2 left-1/2 -translate-x-1/2 px-2 py-1 bg-slate-800 text-[8px] font-bold rounded opacity-0 group-hover:opacity-100 transition-opacity whitespace-nowrap uppercase tracking-widest border border-white/5">
                  {{ showStreaming ? "Ocultar Streaming" : "Streaming en Vivo" }}
                </span>
              </button>

              <!-- Live Streaming Card (bottom) -->
              <transition enter-active-class="transition duration-300 ease-out"
                enter-from-class="transform translate-y-4 opacity-0"
                enter-to-class="transform translate-y-0 opacity-100"
                leave-active-class="transition duration-200 ease-in"
                leave-from-class="transform translate-y-0 opacity-100"
                leave-to-class="transform translate-y-4 opacity-0">
                <div v-if="showStreaming"
                  class="mt-6 w-full p-6 bg-aqua-500/5 border border-aqua-500/10 rounded-3xl relative overflow-hidden group/card shadow-2xl shadow-black/20">
                  <div
                    class="absolute -top-4 -right-4 p-2 opacity-5 scale-150 rotate-12 group-hover/card:rotate-0 transition-transform duration-700">
                    <svg class="w-24 h-24" fill="currentColor" viewBox="0 0 24 24">
                      <path d="M14 2H6a2 2 0 00-2 2v16a2 2 0 002 2h12a2 2 0 002-2V8l-6-6zM6 20V4h7v5h5v11H6z" />
                    </svg>
                  </div>
                  <h4 class="text-[10px] font-black uppercase tracking-[0.3em] text-aqua-400 mb-3">
                    Streaming en Vivo
                  </h4>
                  <p class="text-[10px] text-aqua-200/60 mb-5 leading-relaxed font-bold">
                    Conecta tu repositorio de Google Sheets para actualizaciones automáticas.
                  </p>
                  <button
                    class="w-full py-3 bg-aqua-500 text-slate-950 rounded-xl text-[10px] font-black uppercase tracking-[0.2em] transition-all hover:bg-aqua-400 shadow-xl shadow-aqua-500/20 active:scale-95">
                    Conectar Fuente
                  </button>
                </div>
              </transition>
            </div>
          </div>
        </div>
      </aside>
    </div>
  </div>
</template>

<style scoped>
.custom-scrollbar::-webkit-scrollbar {
  width: 2px;
}

.custom-scrollbar::-webkit-scrollbar-track {
  background: transparent;
}

.custom-scrollbar::-webkit-scrollbar-thumb {
  background: rgba(45, 212, 191, 0.03);
}

.custom-scrollbar::-webkit-scrollbar-thumb:hover {
  background: rgba(45, 212, 191, 0.1);
}

.custom-scrollbar-light::-webkit-scrollbar {
  height: 4px;
  width: 4px;
}

.custom-scrollbar-light::-webkit-scrollbar-track {
  background: #f1f5f9;
}

.custom-scrollbar-light::-webkit-scrollbar-thumb {
  background: #cbd5e1;
  border-radius: 10px;
}

.custom-scrollbar-light::-webkit-scrollbar-thumb:hover {
  background: #94a3b8;
}

/* Draggable UX */
.sortable-ghost {
  opacity: 0.1;
  border: 1px dashed #2dd4bf !important;
  background: rgba(45, 212, 191, 0.02) !important;
}

.sortable-drag {
  opacity: 1 !important;
  transform: rotate(3deg) scale(1.1) !important;
  box-shadow: 0 40px 80px rgba(0, 0, 0, 0.6);
  background: #0f172a !important;
  z-index: 9999;
}
</style>

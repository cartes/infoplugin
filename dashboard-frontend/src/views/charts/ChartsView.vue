<script setup>
import { ref, onMounted } from "vue";
import DashboardLayout from "../../components/layouts/DashboardLayout.vue";
import CreateChartModal from "../../components/ui/CreateChartModal.vue";
import ChartPreview from "../../components/ui/ChartPreview.vue";
import { chartService } from "../../services/charts";

const charts = ref([]);
const loading = ref(true);
const error = ref(null);
const showCreateModal = ref(false);

/**
 * Fetch charts on component mount.
 */
const fetchCharts = async () => {
  loading.value = true;
  try {
    const response = await chartService.getAll();
    // Laravel Resource usually nests data
    charts.value = response.data || response;
  } catch (err) {
    console.error("Failed to fetch charts:", err);
    error.value = "No se pudieron cargar tus gráficos. Por favor intenta de nuevo.";
  } finally {
    loading.value = false;
  }
};

const onChartCreated = () => {
  showCreateModal.value = false;
  fetchCharts();
};

onMounted(fetchCharts);

/**
 * Format date for display.
 */
const formatDate = (dateStr) => {
  return new Date(dateStr).toLocaleDateString();
};
</script>

<template>
  <DashboardLayout>
    <div class="flex justify-between items-center mb-8">
      <div>
        <h2 class="text-3xl font-bold mb-2">Mis Gráficos</h2>
        <p class="text-aqua-200/60">Gestiona tus infografías</p>
      </div>
      <button @click="showCreateModal = true"
        class="px-6 py-2 bg-aqua-500 hover:bg-aqua-400 text-slate-900 font-bold rounded-lg transition-all shadow-lg shadow-aqua-500/20">
        + Nuevo Gráfico
      </button>
    </div>

    <!-- Create Modal -->
    <CreateChartModal :show="showCreateModal" @close="showCreateModal = false" @created="onChartCreated" />

    <div v-if="loading" class="flex justify-center p-12">
      <div class="animate-spin rounded-full h-12 w-12 border-b-2 border-aqua-500"></div>
    </div>

    <div v-else-if="error" class="glass-card p-6 border-red-500/30 text-red-200 mb-6">
      {{ error }}
    </div>

    <div v-else-if="charts.length === 0" class="glass-card p-12 text-center text-aqua-200">
      <div class="text-6xl mb-4">📊</div>
      <h3 class="text-xl font-bold mb-2">No se encontraron gráficos</h3>
      <p class="mb-6">Comienza creando tu primera infografía interactiva.</p>
    </div>

    <div v-else class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
      <div v-for="chart in charts" :key="chart.id" class="flex flex-col group">
        <!-- Title on Top -->
        <div class="mb-3 px-1 flex justify-between items-center">
          <h3 class="font-black text-xs uppercase tracking-widest text-aqua-400 truncate pr-4">
            {{ chart.title }}
          </h3>
          <span class="text-[9px] font-bold text-aqua-200/20 uppercase tracking-tighter">
            {{ formatDate(chart.created_at) }}
          </span>
        </div>

        <!-- Preview Card with Hover Actions -->
        <div
          class="relative aspect-video glass-card overflow-hidden group/card border-aqua-500/5 hover:border-aqua-500/30 transition-all duration-500 shadow-2xl shadow-black/40">
          <!-- Real Preview Container -->
          <div
            class="absolute inset-0 bg-slate-900/40 p-6 flex flex-col items-center justify-center gap-4 transition-transform duration-700 group-hover/card:scale-105">
            <ChartPreview v-if="chart.chart_config" :config="chart.chart_config" height="100%" />
            <div v-else
              class="w-16 h-16 rounded-3xl bg-aqua-500/5 border border-aqua-500/10 flex items-center justify-center backdrop-blur-sm">
              <span
                class="text-3xl grayscale opacity-40 group-hover/card:grayscale-0 group-hover/card:opacity-100 transition-all duration-500">
                {{
                  chart.type === "bar"
                    ? "📊"
                    : chart.type === "line"
                      ? "📈"
                      : "🥧"
                }}
              </span>
            </div>

            <!-- Mini Stats Overlay -->
            <div class="flex items-center gap-3 text-[10px] font-black uppercase tracking-widest text-aqua-200/20">
              <span class="flex items-center gap-1"><span class="w-1 h-1 rounded-full bg-aqua-500/40"></span>
                {{ chart.view_count || 0 }} Vistas</span>
              <span class="flex items-center gap-1"><span class="w-1 h-1 rounded-full bg-aqua-500/40"></span>
                {{ chart.is_published ? "En vivo" : "Borrador" }}</span>
            </div>
          </div>

          <!-- Hover Actions Overlay -->
          <div
            class="absolute inset-0 bg-slate-950/80 backdrop-blur-md opacity-0 group-hover/card:opacity-100 transition-all duration-300 flex flex-col items-center justify-center gap-3 z-10 translate-y-4 group-hover/card:translate-y-0">
            <router-link :to="`/charts/${chart.id}/edit`"
              class="w-40 py-2.5 bg-aqua-500 hover:bg-aqua-400 text-slate-950 text-[10px] font-black uppercase tracking-[0.2em] rounded-xl transition-all shadow-xl shadow-aqua-500/20 text-center">
              Editar Proyecto
            </router-link>
            <button
              class="w-40 py-2.5 bg-white/5 hover:bg-white/10 text-aqua-100/60 text-[10px] font-black uppercase tracking-[0.2em] rounded-xl transition-all border border-white/5">
              Código para insertar
            </button>
            <button
              class="mt-4 text-[9px] font-black uppercase tracking-widest text-red-500/40 hover:text-red-500 transition-colors">
              Eliminar permanentemente
            </button>
          </div>
        </div>
      </div>
    </div>
  </DashboardLayout>
</template>

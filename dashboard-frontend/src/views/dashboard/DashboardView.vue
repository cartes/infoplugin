<script setup>
import { ref, onMounted } from "vue";
import DashboardLayout from "../../components/layouts/DashboardLayout.vue";
import { chartService } from "../../services/charts";

const stats = ref([
  { label: "Total de Gráficos", value: "0", icon: "📊" },
  { label: "Total de Vistas", value: "0", icon: "👁️" },
  { label: "Sitios Activos", value: "0", icon: "🌐" },
  { label: "Retención Promedio", value: "0%", icon: "⏱️" },
]);

const recentCharts = ref([]);
const loading = ref(true);

/**
 * Initialize dashboard data.
 */
const initDashboard = async () => {
  loading.value = true;
  try {
    const response = await chartService.getAll();
    const charts = response.data || response;

    // Mocking some stats based on charts for now
    recentCharts.value = charts.slice(0, 5);
    stats.value[0].value = charts.length.toString();

    const totalViews = charts.reduce((sum, c) => sum + (c.view_count || 0), 0);
    stats.value[1].value = totalViews.toLocaleString();
  } catch (err) {
    console.error("Dashboard init failed:", err);
  } finally {
    loading.value = false;
  }
};

onMounted(initDashboard);
</script>

<template>
  <DashboardLayout>
    <div class="mb-8">
      <h2 class="text-3xl font-bold mb-2">¡Bienvenido de nuevo!</h2>
      <p class="text-aqua-200/60">Resumen del rendimiento de tus infografías.</p>
    </div>

    <!-- Stats Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-12">
      <div v-for="stat in stats" :key="stat.label" class="glass-card p-6 flex items-center justify-between">
        <div>
          <p class="text-xs font-bold uppercase tracking-wider text-aqua-200/40 mb-1">
            {{ stat.label }}
          </p>
          <h3 class="text-2xl font-bold">{{ stat.value }}</h3>
        </div>
        <div class="text-3xl opacity-50">{{ stat.icon }}</div>
      </div>
    </div>

    <!-- Recent Activity -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
      <div class="lg:col-span-2 glass-card p-6">
        <h3 class="font-bold text-xl mb-6">Gráficos Recientes</h3>
        <div v-if="loading" class="animate-pulse space-y-4">
          <div v-for="i in 3" :key="i" class="h-16 bg-slate-800/50 rounded-lg"></div>
        </div>
        <div v-else-if="recentCharts.length === 0" class="text-center py-12 text-aqua-200/40">
          Aún no tienes gráficos.
          <router-link to="/charts" class="text-aqua-400 underline italic">Crea uno</router-link>
        </div>
        <div v-else class="space-y-4">
          <div v-for="chart in recentCharts" :key="chart.id"
            class="flex items-center justify-between p-4 bg-white/5 hover:bg-white/10 rounded-xl transition-all border border-transparent hover:border-aqua-500/20">
            <div class="flex items-center gap-4">
              <div class="w-10 h-10 rounded-lg bg-aqua-500/20 flex items-center justify-center text-xl">
                {{ chart.type === "bar" ? "📊" : "📈" }}
              </div>
              <div>
                <p class="font-bold text-aqua-100">{{ chart.title }}</p>
                <p class="text-xs text-aqua-200/40">
                  {{ chart.view_count || 0 }} vistas •
                  {{ chart.is_published ? "Público" : "Borrador" }}
                </p>
              </div>
            </div>
            <router-link :to="`/charts`" class="text-aqua-400 hover:text-aqua-300 transition-colors">
              <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24"
                stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
              </svg>
            </router-link>
          </div>
        </div>
      </div>

      <div class="glass-card p-6">
        <h3 class="font-bold text-xl mb-6">Consejo Pro 💡</h3>
        <div class="bg-aqua-500/10 rounded-2xl p-5 border border-aqua-500/20">
          <p class="text-sm text-aqua-200 leading-relaxed">
            Conecta tu <strong>Google Sheets</strong> para automatizar las actualizaciones
            de datos en tiempo real. Ve a Integraciones para comenzar.
          </p>
        </div>
      </div>
    </div>
  </DashboardLayout>
</template>

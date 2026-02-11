<script setup>
import { ref, reactive } from "vue";
import BaseModal from "./BaseModal.vue";
import { chartService } from "../../services/charts";

const props = defineProps({
  show: Boolean,
});

const emit = defineEmits(["close", "created"]);

const loading = ref(false);
const error = ref(null);

const form = reactive({
  title: "",
  description: "",
  type: "bar",
  data_source: "manual",
});

const handleSubmit = async () => {
  if (!form.title) {
    error.value = "Title is required";
    return;
  }

  loading.value = true;
  error.value = null;

  try {
    const response = await chartService.create({
      ...form,
      chart_config: { labels: [], datasets: [] }, // Default empty config
    });
    emit("created", response);
    resetForm();
  } catch (err) {
    console.error("Failed to create chart:", err);
    error.value =
      err.response?.data?.message || "Failed to create chart. Check console.";
  } finally {
    loading.value = false;
  }
};

const resetForm = () => {
  form.title = "";
  form.description = "";
  form.type = "bar";
  form.data_source = "manual";
  error.value = null;
};
</script>

<template>
  <BaseModal :show="show" title="Create New Chart" @close="$emit('close')">
    <form @submit.prevent="handleSubmit" class="space-y-4">
      <div
        v-if="error"
        class="p-3 bg-red-500/10 border border-red-500/20 text-red-200 text-sm rounded-lg"
      >
        {{ error }}
      </div>

      <div>
        <label
          class="block text-xs font-bold uppercase tracking-wider text-aqua-200/40 mb-2"
          >Title</label
        >
        <input
          v-model="form.title"
          type="text"
          placeholder="e.g. Sales Q1 2024"
          class="w-full bg-slate-900/50 border border-aqua-500/20 rounded-lg px-4 py-3 text-aqua-100 focus:outline-none focus:border-aqua-500 transition-colors"
          required
        />
      </div>

      <div>
        <label
          class="block text-xs font-bold uppercase tracking-wider text-aqua-200/40 mb-2"
          >Description</label
        >
        <textarea
          v-model="form.description"
          placeholder="Optional description..."
          rows="3"
          class="w-full bg-slate-900/50 border border-aqua-500/20 rounded-lg px-4 py-3 text-aqua-100 focus:outline-none focus:border-aqua-500 transition-colors"
        ></textarea>
      </div>

      <div class="grid grid-cols-2 gap-4">
        <div>
          <label
            class="block text-xs font-bold uppercase tracking-wider text-aqua-200/40 mb-2"
            >Chart Type</label
          >
          <select
            v-model="form.type"
            class="w-full bg-slate-900/50 border border-aqua-500/20 rounded-lg px-4 py-3 text-aqua-100 focus:outline-none focus:border-aqua-500 transition-colors appearance-none"
          >
            <option value="bar">Bar Chart</option>
            <option value="line">Line Chart</option>
            <option value="pie">Pie Chart</option>
          </select>
        </div>
        <div>
          <label
            class="block text-xs font-bold uppercase tracking-wider text-aqua-200/40 mb-2"
            >Data Source</label
          >
          <select
            v-model="form.data_source"
            class="w-full bg-slate-900/50 border border-aqua-500/20 rounded-lg px-4 py-3 text-aqua-100 focus:outline-none focus:border-aqua-500 transition-colors appearance-none"
          >
            <option value="manual">Manual Entry</option>
            <option value="google_sheets">Google Sheets</option>
          </select>
        </div>
      </div>

      <div class="pt-6">
        <button
          type="submit"
          :disabled="loading"
          class="w-full py-3 bg-aqua-500 hover:bg-aqua-400 text-slate-900 font-bold rounded-lg transition-all shadow-lg shadow-aqua-500/20 flex items-center justify-center gap-2"
        >
          <span
            v-if="loading"
            class="animate-spin rounded-full h-4 w-4 border-b-2 border-slate-900"
          ></span>
          {{ loading ? "Creating..." : "Create Chart" }}
        </button>
      </div>
    </form>
  </BaseModal>
</template>

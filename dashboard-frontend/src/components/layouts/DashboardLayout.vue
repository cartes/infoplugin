<script setup>
import { useAuthStore } from "../../stores/auth";
import { useRouter } from "vue-router";

const authStore = useAuthStore();
const router = useRouter();

const handleLogout = () => {
  authStore.logout();
  router.push("/login");
};
</script>

<template>
  <div class="flex h-screen bg-aqua-950 text-white">
    <!-- Sidebar -->
    <aside class="w-64 glass border-r border-aqua-500/10 flex flex-col">
      <div class="p-6">
        <h1 class="text-2xl font-bold bg-clip-text text-transparent bg-gradient-to-r from-aqua-300 to-white">
          InfoPress
        </h1>
      </div>

      <nav class="flex-1 px-4 space-y-2">
        <router-link to="/dashboard"
          class="flex items-center px-4 py-3 rounded-lg hover:bg-aqua-500/10 text-aqua-100 transition-colors"
          active-class="bg-aqua-500/20 text-white">
          Panel de Control
        </router-link>
        <router-link to="/charts"
          class="flex items-center px-4 py-3 rounded-lg hover:bg-aqua-500/10 text-aqua-100 transition-colors"
          active-class="bg-aqua-500/20 text-white">
          Mis Gráficos
        </router-link>
        <router-link to="/analytics"
          class="flex items-center px-4 py-3 rounded-lg hover:bg-aqua-500/10 text-aqua-100 transition-colors"
          active-class="bg-aqua-500/20 text-white">
          Analíticas
        </router-link>
      </nav>

      <div class="p-4 border-t border-aqua-500/10">
        <button @click="handleLogout"
          class="w-full flex items-center px-4 py-2 rounded-lg hover:bg-red-500/10 text-red-300 transition-colors text-sm">
          Cerrar Sesión
        </button>
      </div>
    </aside>

    <!-- Main Content -->
    <main class="flex-1 overflow-y-auto relative">
      <!-- Background Decor -->
      <div class="absolute top-0 left-0 w-full h-full overflow-hidden pointer-events-none z-0">
        <div class="absolute top-10 right-10 w-96 h-96 bg-aqua-500/5 rounded-full blur-3xl"></div>
      </div>

      <div class="relative z-10 p-8">
        <slot></slot>
      </div>
    </main>
  </div>
</template>

<script setup>
import { RouterLink } from "vue-router";
</script>

<template>
  <div
    class="min-h-screen bg-gradient-to-br from-aqua-950 via-aqua-900 to-black flex flex-col justify-center items-center relative overflow-hidden">
    <!-- Background Decor -->
    <div class="absolute top-0 left-0 w-full h-full overflow-hidden pointer-events-none">
      <div class="absolute top-1/4 left-1/4 w-96 h-96 bg-aqua-500/20 rounded-full blur-3xl"></div>
      <div class="absolute bottom-1/4 right-1/4 w-96 h-96 bg-purple-500/20 rounded-full blur-3xl"></div>
    </div>

    <!-- Content -->
    <div class="glass p-12 rounded-2xl text-center z-10 max-w-2xl mx-4">
      <h1 class="text-6xl font-bold mb-4 bg-clip-text text-transparent bg-gradient-to-r from-aqua-300 to-white">
        InfoPress
      </h1>
      <p class="text-xl text-aqua-100 mb-8 font-light">
        Crea impresionantes infografías interactivas para tu sitio de WordPress.
      </p>

      <div class="flex gap-4 justify-center">
        <RouterLink to="/login"
          class="px-8 py-3 rounded-full bg-aqua-500 hover:bg-aqua-400 text-white font-semibold transition-all shadow-lg shadow-aqua-500/30">
          Comenzar
        </RouterLink>
        <a href="#"
          class="px-8 py-3 rounded-full border border-aqua-500/30 hover:bg-aqua-500/10 text-aqua-100 transition-all">
          Saber más
        </a>
      </div>
    </div>

    <footer class="absolute bottom-4 text-aqua-500/50 text-sm">
      &copy; 2024 InfoPress. Todos los derechos reservados.
    </footer>
  </div>
</template>

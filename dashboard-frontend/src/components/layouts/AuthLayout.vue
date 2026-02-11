<script setup></script>

<template>
  <div
    class="min-h-screen bg-gradient-to-br from-aqua-950 via-aqua-900 to-black flex flex-col justify-center items-center p-4"
  >
    <div
      class="absolute top-0 left-0 w-full h-full overflow-hidden pointer-events-none"
    >
      <div
        class="absolute top-1/3 left-1/3 w-[500px] h-[500px] bg-aqua-600/10 rounded-full blur-[100px]"
      ></div>
    </div>

    <div class="w-full max-w-md z-10">
      <div class="text-center mb-8">
        <h1 class="text-4xl font-bold text-white tracking-tight">InfoPress</h1>
      </div>

      <div class="glass-card p-8">
        <slot></slot>
      </div>
    </div>
  </div>
</template>

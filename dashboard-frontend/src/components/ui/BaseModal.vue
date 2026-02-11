<script setup>
defineProps({
  show: Boolean,
  title: String,
});
defineEmits(["close"]);
</script>

<template>
  <Transition
    enter-active-class="transition duration-300 ease-out"
    enter-from-class="opacity-0 scale-95"
    enter-to-class="opacity-100 scale-100"
    leave-active-class="transition duration-200 ease-in"
    leave-from-class="opacity-100 scale-100"
    leave-to-class="opacity-0 scale-95"
  >
    <div
      v-if="show"
      class="fixed inset-0 z-50 flex items-center justify-center p-4"
    >
      <!-- Backdrop -->
      <div
        class="absolute inset-0 bg-slate-950/80 backdrop-blur-sm"
        @click="$emit('close')"
      ></div>

      <!-- Modal Content -->
      <div
        class="relative w-full max-w-lg glass-card p-6 shadow-2xl shadow-aqua-500/10 border-aqua-500/20"
      >
        <div class="flex justify-between items-center mb-6">
          <h3 class="text-xl font-bold text-aqua-100">{{ title }}</h3>
          <button
            @click="$emit('close')"
            class="text-aqua-200/50 hover:text-aqua-200 transition-colors"
          >
            <svg
              xmlns="http://www.w3.org/2000/svg"
              class="h-6 w-6"
              fill="none"
              viewBox="0 0 24 24"
              stroke="currentColor"
            >
              <path
                stroke-linecap="round"
                stroke-linejoin="round"
                stroke-width="2"
                d="M6 18L18 6M6 6l12 12"
              />
            </svg>
          </button>
        </div>

        <slot></slot>
      </div>
    </div>
  </Transition>
</template>

<script setup>
import { ref } from "vue";
import { useAuthStore } from "../../stores/auth";
import AuthLayout from "../../components/layouts/AuthLayout.vue";

const authStore = useAuthStore();
const name = ref("");
const email = ref("");
const password = ref("");
const confirmPassword = ref("");
const error = ref("");
const isLoading = ref(false);

const handleRegister = async () => {
  if (password.value !== confirmPassword.value) {
    error.value = "Las contraseñas no coinciden";
    return;
  }

  isLoading.value = true;
  error.value = "";
  try {
    await authStore.register({
      name: name.value,
      email: email.value,
      password: password.value,
    });
  } catch (e) {
    error.value = e.response?.data?.message || "Error al registrarse.";
  } finally {
    isLoading.value = false;
  }
};
</script>

<template>
  <AuthLayout>
    <h2 class="text-2xl font-semibold mb-6 text-center text-aqua-50">
      Crear Cuenta
    </h2>

    <form @submit.prevent="handleRegister" class="space-y-4">
      <div>
        <label class="block text-sm font-medium text-aqua-200 mb-1">Nombre Completo</label>
        <input v-model="name" type="text" required
          class="w-full px-4 py-2 rounded-lg bg-black/20 border border-aqua-500/30 focus:border-aqua-500 focus:ring-1 focus:ring-aqua-500 outline-none text-white placeholder-aqua-500/30 transition-all"
          placeholder="John Doe" />
      </div>

      <div>
        <label class="block text-sm font-medium text-aqua-200 mb-1">Email</label>
        <input v-model="email" type="email" required
          class="w-full px-4 py-2 rounded-lg bg-black/20 border border-aqua-500/30 focus:border-aqua-500 focus:ring-1 focus:ring-aqua-500 outline-none text-white placeholder-aqua-500/30 transition-all"
          placeholder="you@example.com" />
      </div>

      <div>
        <label class="block text-sm font-medium text-aqua-200 mb-1">Contraseña</label>
        <input v-model="password" type="password" required
          class="w-full px-4 py-2 rounded-lg bg-black/20 border border-aqua-500/30 focus:border-aqua-500 focus:ring-1 focus:ring-aqua-500 outline-none text-white placeholder-aqua-500/30 transition-all"
          placeholder="••••••••" />
      </div>

      <div>
        <label class="block text-sm font-medium text-aqua-200 mb-1">Confirmar Contraseña</label>
        <input v-model="confirmPassword" type="password" required
          class="w-full px-4 py-2 rounded-lg bg-black/20 border border-aqua-500/30 focus:border-aqua-500 focus:ring-1 focus:ring-aqua-500 outline-none text-white placeholder-aqua-500/30 transition-all"
          placeholder="••••••••" />
      </div>

      <div v-if="error" class="p-3 bg-red-500/10 border border-red-500/30 rounded-lg text-red-200 text-sm">
        {{ error }}
      </div>

      <button type="submit" :disabled="isLoading"
        class="w-full py-3 rounded-lg bg-gradient-to-r from-aqua-600 to-aqua-500 hover:from-aqua-500 hover:to-aqua-400 text-white font-semibold transition-all shadow-lg shadow-aqua-500/20 disabled:opacity-50 disabled:cursor-not-allowed">
        <span v-if="isLoading">Creando cuenta...</span>
        <span v-else>Registrarse</span>
      </button>

      <p class="text-center text-sm text-aqua-200/60 mt-4">
        ¿Ya tienes una cuenta?
        <router-link to="/login" class="text-aqua-400 hover:text-aqua-300">
          Inicia sesión
        </router-link>
      </p>
    </form>
  </AuthLayout>
</template>

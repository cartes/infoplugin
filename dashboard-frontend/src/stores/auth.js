import { defineStore } from "pinia";
import api from "../services/api";
import router from "../router";

export const useAuthStore = defineStore("auth", {
  state: () => ({
    user: JSON.parse(localStorage.getItem("user")) || null,
    token: localStorage.getItem("token") || null,
  }),

  getters: {
    isAuthenticated: (state) => !!state.token,
  },

  actions: {
    async login(credentials) {
      try {
        const response = await api.post("/auth/login", credentials);
        this.token = response.data.access_token;
        this.user = response.data.user;

        localStorage.setItem("token", this.token);
        localStorage.setItem("user", JSON.stringify(this.user));

        router.push({ name: "dashboard" });
        return response;
      } catch (error) {
        throw error;
      }
    },

    async register(userData) {
      try {
        const response = await api.post("/auth/register", userData);
        // Auto login after register or redirect to login?
        // For SaaS usually auto login is better UX
        return this.login({
          email: userData.email,
          password: userData.password,
        });
      } catch (error) {
        throw error;
      }
    },

    logout() {
      this.token = null;
      this.user = null;
      localStorage.removeItem("token");
      localStorage.removeItem("user");
      router.push({ name: "login" });
    },
  },
});

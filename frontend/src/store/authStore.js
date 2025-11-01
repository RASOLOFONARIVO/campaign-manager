import { defineStore } from 'pinia';
import { computed, ref } from 'vue';
import authService from '@/api/authService';

export const useAuthStore = defineStore('auth', () => {
  const user = ref(null);
  const token = ref(localStorage.getItem('token') || null);
  const loading = ref(false);
  const error = ref(null);

  const isAuthenticated = computed(() => !!token.value);

  const login = async (email, password) => {
    loading.value = true;
    try {
      const res = await authService.login({ email, password });
      token.value = res.data.token;
      localStorage.setItem('token', token.value);
      await fetchUser();
    } catch (err) {
      error.value = err.response?.data?.message || 'Erreur de connexion store';
      console.log(error.value);
    } finally {
      loading.value = false;
    }
  };

  const fetchUser = async () => {
    try {
      const res = await authService.getUser();
      user.value = res.data;
    } catch (err) {
      console.error('Impossible de récupérer le profil utilisateur');
    }
  };

  const logout = async () => {
    try {
      await authService.logout();
    } catch (err) {
      console.warn('Déconnexion locale uniquement');
    }
    token.value = null;
    user.value = null;
    localStorage.removeItem('token');
  };

  return { user, token, loading, error, isAuthenticated, login, logout, fetchUser };
});

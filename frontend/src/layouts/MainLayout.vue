<template>
  <div class="flex h-screen bg-gray-100">
    <!-- Sidebar -->
    <aside class="w-64 bg-white shadow-md flex flex-col">
      <div class="p-4 font-bold text-lg border-b">📣 WhatsApp Campaign</div>
      <nav class="flex-1 p-4 space-y-2">
        <RouterLink 
          to="/dashboard"
          class="block px-3 py-2 rounded hover:bg-gray-200"
          active-class="bg-blue-100 text-blue-700 font-semibold"
        >
          🏠 Tableau de bord
        </RouterLink>
        <RouterLink 
          to="/campaigns"
          class="block px-3 py-2 rounded hover:bg-gray-200"
          active-class="bg-blue-100 text-blue-700 font-semibold"
        >
          ✉️ Campagnes
        </RouterLink>

        <RouterLink 
          to="/campaigns/create"
          class="block px-3 py-2 rounded hover:bg-gray-200"
          active-class="bg-blue-100 text-blue-700 font-semibold"
        >
          ✉️ Créer une campagne
        </RouterLink>

        <RouterLink 
          to="/customers"
          class="block px-3 py-2 rounded hover:bg-gray-200"
          active-class="bg-blue-100 text-blue-700 font-semibold"
        >
          ✉️ Clients
        </RouterLink>
      </nav>
    </aside>

    <!-- Contenu principal -->
    <div class="flex-1 flex flex-col">
      <!-- Header -->
      <header class="bg-white shadow p-4 flex justify-between items-center">
        <h1 class="text-lg font-semibold"></h1>
        <button class="px-3 py-1 text-sm bg-red-500 text-white rounded float-right" @click="logout">Déconnexion</button>
      </header>

      <!-- Contenu dynamique -->
      <main class="flex-1 overflow-y-auto p-6">
        <RouterView />
      </main>
    </div>
  </div>
</template>

<script setup>
import { useAuthStore } from '@/store/authStore';
import { computed } from 'vue';
import { useRoute, useRouter } from 'vue-router';

const router = useRouter();

const logout = () => {
  // simulation déconnexion
  alert('Déconnecté (simulation)');
  useAuthStore().logout();
  router.push('/login');
};
</script>
<style scoped>
/* Styles spécifiques au layout principal */
</style>
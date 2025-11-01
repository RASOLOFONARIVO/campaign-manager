<template>
  <main class="p-6">
    <h1 class="text-xl font-bold mb-4">Aperçu de la campagne</h1>

    <div v-if="currentCampaign">
      <!-- details de la campagne -->
      <p><strong>Nom :</strong> {{ currentCampaign.name }}</p>
      <p><strong>Message :</strong> {{ currentCampaign.message }}</p>
      <p><strong>Status :</strong> {{ currentCampaign.status }}</p>
      <p><strong>Créé le :</strong> {{ new Date(currentCampaign?.created_at).toLocaleString() }}</p>
      <!-- détails de l'utilisateur -->
      <p><strong>Utilisateur :</strong> {{ currentCampaign.user?.name || 'Inconnu' }}</p>
      <!-- liste des clients et leurs statuts -->
      <h4 class="mt-4 font-semibold">Clients :</h4>
      <table>
        <thead>
          <tr>
            <th class="border px-3 py-2">Nom</th>
            <th class="border px-3 py-2">Statut</th>
            <th class="border px-3 py-2">Date d'envoi</th>
            <th class="border px-3 py-2">Tags</th>
          </tr>
        </thead>
        <tbody>
          <tr v-for="customer in currentCampaign.messages" :key="customer.id" class="text-center">
            <td class="border px-3 py-2">{{ customer.customer?.first_name }} {{ customer.customer?.last_name }}</td>
            <td class="border px-3 py-2">{{ customer.status }}</td>
            <td class="border px-3 py-2">{{ customer.sent_at ? new Date(customer.sent_at).toLocaleString() : 'Non envoyé' }}</td>
            <td class="border px-3 py-2">{{ customer.customer.tags.join(', ') }}</td>
          </tr>
        </tbody>  
      </table>
    </div>

    <div v-else>
      <p>Chargement...</p>
    </div>
  </main>
</template>

<script setup>
import { computed, onMounted, ref, watch } from 'vue';
import { useCampaignStore } from '@/store/campaignStore';

const props = defineProps({
  campaignId: {
    type: Number,
    required: true
  }
});
const campaignStore = useCampaignStore();
const currentCampaign = computed(() => campaignStore.currentCampaign);

watch(
  () => props.campaignId,
  (newId) => {
    if (newId) {
      campaignStore.fetchCampaign(newId);
    }
  },
  { immediate: true }
);

/** */
onMounted(() => {
  document.addEventListener('click', handleClickOutside);
});
onBeforeUnmount(() => {
  document.removeEventListener('click', handleClickOutside);
});
</script>

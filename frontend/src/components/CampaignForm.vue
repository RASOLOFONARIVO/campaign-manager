<template>
  <div class="bg-white p-6 rounded shadow-md mb-6">
    <!-- lien vers liste des campagnes et positionner à droite -->
    <router-link to="/campaigns" class="text-blue-500 hover:underline float-right">Voir la liste des campagnes</router-link>
    <h2 class="text-xl font-bold mb-4">Créer une campagne</h2>
    <form @submit.prevent="submitCampaign" class="space-y-4">
      <!-- Nom de la campagne -->
      <input v-model="campaign.name" type="text" placeholder="Nom de la campagne"
        class="w-full border rounded px-3 py-2" required />

      <!-- Message -->
      <textarea v-model="campaign.message" placeholder="Message à envoyer" class="w-full border rounded px-3 py-2"
        rows="4" required></textarea>

      <!-- Tags et clients sélectionnés -->
      <div>
        <h3 class="font-semibold">Tags sélectionnés :</h3>
        <div class="flex flex-wrap gap-2">
          <span v-for="(tag, index) in campaign.customer_tags" :key="index"
            class="bg-blue-100 text-blue-700 px-2 py-1 rounded text-sm">
            <span class="font-semibold">{{ tag.tag }}</span>
            <span>
              <ul>
                <li v-for="customer in tag.customers" :key="customer.id">
                  {{ customer.name }}
                </li>
              </ul>
            </span>
          </span>
        </div>
      </div>

      <div>
        <div>
          <label for="tags">Sélectionner un tag :</label>
          <select v-model="formTags.selectedTag" class="w-full border rounded px-3 py-2">
            <option v-for="tag in availableTags" :key="tag" :value="tag">{{ tag }}</option>
          </select>
        </div>
        <div>
          <label class="block font-semibold mb-1">Sélectionner les clients :</label>
          <SelectedMultiple v-model="formTags.selectedCustomers" :options="dataCustomers"
            @search-updated="searchCustomers" />
        </div>
        <button type="button" @click="pushTag" :disabled="!hasSubmittedTag"
          class="mt-2 bg-green-500 text-white px-4 py-2 rounded cursor-pointer disabled:opacity-10 disabled:cursor-not-allowed float-right">
          Ajouter le tag
        </button>
      </div>

      <!-- Bouton -->
      <button type="submit"
        class="bg-blue-600 text-white px-4 py-2 rounded cursor-pointer disabled:opacity-10 disabled:cursor-not-allowed"
        :disabled="!hasSubmittedCampaign">
        Créer et Envoyer
      </button>
    </form>
  </div>
</template>

<script setup>
import { computed, onMounted, ref } from 'vue';
import { useCampaignStore } from '../store/campaignStore';
import { useCustomerStore } from '@/store/customerStore';
import SelectedMultiple from './SelectedMultiple.vue';

const campaignStore = useCampaignStore();
const customerStore = useCustomerStore();

const campaign = ref({
  name: '',
  message: '',
  customer_tags: [],
});

const formTags = ref({
  selectedTag: '',
  selectedCustomers: []
});

const dataCustomers = computed(() => (customerStore.searchCustomers || []).map(c => ({
  name: c.first_name + ' ' + c.last_name,
  id: c.id
})));

const tags = ref(['VIP', 'Nouveaux clients', 'Clients inactifs']);

const availableTags = computed(() => {
  return tags.value.filter(tag => !campaign.value.customer_tags?.tags?.includes(tag));
});

const pushTag = () => {
  if (formTags.value.selectedTag && !campaign.value.customer_tags?.tags?.includes(formTags.value.selectedTag)) {
    campaign.value.customer_tags.push({
      tag: formTags.value.selectedTag,
      customers: formTags.value.selectedCustomers
    });
    formTags.value.selectedTag = '';
    formTags.value.selectedCustomers = [];
  }
};

const hasSubmittedTag = computed(() => {
  return formTags.value.selectedTag !== '' && formTags.value.selectedCustomers?.length > 0;
});

const hasSubmittedCampaign = computed(() => {
  return campaign.value.name !== '' && campaign.value.message !== '' && campaign.value.customer_tags?.length > 0;
});

const submitCampaign = () => {
  try {
    campaignStore.createCampaign({
      ...campaign.value,
      tags: campaign.value.customer_tags.map(ct => ({
        tag: ct.tag,
        customer_ids: ct.customers.map(c => c.id)
      }))
    });
    campaign.value = { name: '', message: '', customer_tags: [] };
  } catch (error) {
    console.error('Erreur lors de la création de la campagne :', error);
  }
};

const searchCustomers = (searchTerm) => {
  customerStore.autocompleteCustomers(searchTerm);
};

onMounted(() => {
  customerStore.autocompleteCustomers();
});
</script>

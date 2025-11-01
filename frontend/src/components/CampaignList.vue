<template>
  <div class="bg-white p-6 rounded shadow-md">
    <table class="w-full table-auto border-collapse">
      <thead>
        <tr class="bg-gray-200">
          <th class="px-3 py-2 border">User</th>
          <th class="px-3 py-2 border">Nom</th>
          <th class="px-3 py-2 border">Message</th>
          <th class="px-3 py-2 border">Statut</th>
          <th class="px-3 py-2 border">Tags</th>
          <th class="px-3 py-2 border">Actions</th>
        </tr>
      </thead>
      <tbody>
        <tr v-for="c in campaigns" :key="c.id" class="text-center">
          <td class="border px-3 py-2">{{ c.user?.name }}</td>
          <td class="border px-3 py-2">{{ c.name }}</td>
          <td class="border px-3 py-2">{{ c.message }}</td>
          <td class="border px-3 py-2">{{ c.status }}</td>
          <td class="border px-3 py-2"> {{ c.messages_count }}</td>
          <td class="border px-3 py-2">
            <router-link :to="`/campaigns/${c.id}`" class="text-blue-500 hover:underline">Voir</router-link>
          </td>
        </tr>
      </tbody>
    </table>
  </div>
</template>

<script setup>
import { computed, onBeforeUnmount, onMounted, ref, watch } from 'vue';
import { useCampaignStore } from '../store/campaignStore';

const campaignStore = useCampaignStore();

const campaigns = computed(() => campaignStore.campaigns.data ?? []);
const paginatedMeta = computed(() => campaignStore.campaigns.meta ?? {});
const timer = ref(null);

onMounted(() => {
  campaignStore.fetchCampaigns();
  timer.value = setInterval(() => {
    campaignStore.fetchCampaigns();
  }, 30000);
});

onBeforeUnmount(() => {
  if (timer.value) {
    clearInterval(timer.value);
  }
});
</script>

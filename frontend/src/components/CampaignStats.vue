<template>
    <div class="p-4 border rounded shadow-sm bg-white w-full max-w-md">
        <h3 class="text-lg font-semibold mb-2">Statistiques de la campagne</h3>
        <div class="grid grid-cols-3 gap-4 text-center">
            <div class="p-2 bg-green-100 rounded">
                <p class="text-xl font-bold">{{ stats.pending }}</p>
                <p class="text-sm text-gray-600">Envoyés</p>
            </div>
            <div class="p-2 bg-blue-100 rounded">
                <p class="text-xl font-bold">{{ stats.delivered }}</p>
                <p class="text-sm text-gray-600">Délivrés</p>
            </div>
            <div class="p-2 bg-red-100 rounded">
                <p class="text-xl font-bold">{{ stats.failed }}</p>
                <p class="text-sm text-gray-600">Échoués</p>
            </div>
        </div>
    </div>
</template>

<script setup>
import { computed, onBeforeUnmount, onMounted, ref } from 'vue';
import { useCampaignStore } from '@/store/campaignStore';

const campaignStore = useCampaignStore();
const timer = ref(null);

// Computed pour récupérer les stats de la campagne
const stats = computed(() => campaignStore.stats || {
    pending: 0,
    delivered: 0,
    failed: 0
});

onMounted(() => {
    campaignStore.getCampaignStats();
    timer.value = setInterval(() => {
        campaignStore.getCampaignStats();
    }, 30000);
});

onBeforeUnmount(() => {
    if (timer.value) {
        clearInterval(timer.value);
    }
});
</script>

<style scoped>
/* Optionnel : style supplémentaire */
</style>

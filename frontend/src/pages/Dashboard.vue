<template>
    <h1 class="text-2xl font-semibold mb-4">Tableau de bord</h1>
    <p>Bienvenue sur votre tableau de bord !</p>

    <!-- Statistiques des campagnes -->
    <section class="my-6">
        <CampaignStats />
    </section>
</template>

<script setup>
import CampaignStats from '@/components/CampaignStats.vue';

</script>

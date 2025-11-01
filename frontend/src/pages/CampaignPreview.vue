<template>
    <h1>Aperçu de la campagne</h1>
    <CampaignPreview :campaignId="props?.id" />
</template>

<script setup>
import CampaignPreview from '@/components/CampaignPreview.vue';
import { watch } from 'vue';


const props = defineProps({
  id: {
    type: [String, Number],
    required: true
  }
});
</script>

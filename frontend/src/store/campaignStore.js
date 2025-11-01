import { defineStore } from 'pinia';
import campaignService from '@/api/campaignService';
import { ref, computed } from 'vue';

export const useCampaignStore = defineStore('campaign', () => {
  // --- STATE ---
  const campaigns = ref({
    data: [], meta: {}
  });
  const stats = ref({});
  const currentCampaign = ref(null);
  const loading = ref(false);
  const error = ref(null);

  // --- GETTERS ---
  const totalCampaigns = computed(() => campaigns.value?.data?.length);
  const activeCampaigns = computed(() =>
    campaigns.value.data.filter(c => c.status === 'sending')
  );

  // --- ACTIONS ---
  const fetchCampaigns = async () => {
    loading.value = true;
    try {
      const res = await campaignService.getCampaigns();
      const { data, ...meta } = res.data;
      campaigns.value = { data, meta };
      console.log('Fetched campaigns:', campaigns.value);
    } catch (err) {
      error.value = err.message;
    } finally {
      loading.value = false;
    }
  };

  const fetchCampaign = async (id) => {
    loading.value = true;
    try {
      const res = await campaignService.getCampaign(id);
      currentCampaign.value = res.data?.campaign || null;
    } catch (err) {
      error.value = err.message;
    } finally {
      loading.value = false;
    }
  };

  const refreshStats = async (id) => {
    const res = await campaignService.getCampaign(id);
    currentCampaign.value = res.data;
};

  const createCampaign = async (payload) => {
    loading.value = true;
    try {
      const res = await campaignService.createCampaign(payload);
      campaigns.value.unshift(res.data);
      return res.data;
    } catch (err) {
      error.value = err.message;
    } finally {
      loading.value = false;
    }
  };

  const sendCampaign = async (id) => {
    loading.value = true;
    try {
      await campaignService.sendCampaign(id);
      const c = campaigns.value.find(c => c.id === id);
      if (c) c.status = 'sending';
    } catch (err) {
      error.value = err.message;
    } finally {
      loading.value = false;
    }
  };

  const getCampaignStats = async () => {
    loading.value = true;
    try {
      const res = await campaignService.getCampaignStats();
      stats.value = {
        pending: 0,
        delivered: 0,
        failed: 0,
        ...(res.data?.stats || {})
      };
      console.log('Fetched campaign stats:', stats.value);
    } catch (err) {
      error.value = err.message;
    } finally {
      loading.value = false;
    }
  };

  const getCampaignById = (id) => {
    return campaigns.value.data.find(c => c.id === id) || null;
  };

  return {
    // state
    campaigns,
    currentCampaign,
    stats,
    loading,
    error,
    // getters
    totalCampaigns,
    activeCampaigns,
    getCampaignById,
    // actions
    fetchCampaigns,
    fetchCampaign,
    refreshStats,
    createCampaign,
    getCampaignStats,
    sendCampaign,
  };
});

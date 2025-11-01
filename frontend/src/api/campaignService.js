import api from "@/api/api";

const getCampaigns = (params = {}) => api.get('/campaigns', { params });
const getCampaign = (id) => api.get(`/campaigns/${id}`);
const createCampaign = (data) => api.post('/campaigns', data);
const sendCampaign = (id) => api.post(`/campaigns/${id}/send`);
const getCampaignStats = () => api.get(`/campaigns/stats`);

const campaignService = {
  getCampaigns,
  getCampaign,
  createCampaign,
  sendCampaign,
  getCampaignStats
};

export default campaignService;

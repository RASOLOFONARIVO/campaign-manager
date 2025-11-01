import { api } from "@/api/api";

const postWebhook = (data) => api.post('/webhooks/whatsapp', data);

const webhookService = {
  postWebhook
};

export default webhookService;

import api from "@/api/api";

const getCustomers = (params = {}) => api.get('/customers', { params });
const autocomplete = (searchTerm) => api.get('/customers/autocomplete', { params: {...searchTerm} });

const customerService = {
  getCustomers,
  autocomplete
};

export default customerService;

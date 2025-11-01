import { defineStore } from 'pinia';
import { ref } from 'vue';
import customerService from '@/api/customerService';

export const useCustomerStore = defineStore('customer', () => {
  const customers = ref({
    data: [], meta: {}
  });
  const searchCustomers = ref([]);
  const loading = ref(false);
  const error = ref(null);

  const fetchCustomers = async (filters = {}) => {
    loading.value = true;
    try {
      const res = await customerService.getCustomers(filters);
      const { data, ...meta } = res.data;
      customers.value.data = data ?? [];
      customers.value.meta = meta ?? {};
    } catch (err) {
      error.value = err.message;
    } finally {
      loading.value = false;
    }
  };

   const autocompleteCustomers = async (searchTerm) => {
    loading.value = true;
    try {
      const res = await customerService.autocomplete({ search: searchTerm });
      const { data } = res.data;
      searchCustomers.value = data ?? [];
    } catch (err) {
      error.value = err.message;
    } finally {
      loading.value = false;
    }
  };

  return {
    customers,
    searchCustomers,
    loading,
    error,
    fetchCustomers,
    autocompleteCustomers
  };
});

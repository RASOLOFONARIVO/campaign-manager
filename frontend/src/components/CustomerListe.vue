<template>
    <div>
        <table class="w-full table-auto border-collapse">
            <thead>
                <tr class="bg-gray-200">
                    <th class="px-3 py-2 border">Nom</th>
                    <th class="px-3 py-2 border">Prénom</th>
                    <th class="px-3 py-2 border">Email</th>
                    <th class="px-3 py-2 border">Téléphone</th>
                </tr>
            </thead>
            <tbody>
                <tr v-for="customer in customers" :key="customer.id">
                    <td class="px-3 py-2 border">{{ customer.first_name }}</td>
                    <td class="px-3 py-2 border">{{ customer.last_name }}</td>
                    <td class="px-3 py-2 border">{{ customer.email }}</td>
                    <td class="px-3 py-2 border">{{ customer.phone }}</td>
                </tr>
            </tbody>
        </table>
    </div>
</template>

<script setup>
import { computed, onBeforeUnmount, onMounted, ref } from 'vue';
import { useCustomerStore } from '@/store/customerStore';

const customerStore = useCustomerStore();

const customers = computed(() => customerStore.customers.data ?? []);
const paginatedMeta = computed(() => customerStore.customers.meta ?? {});
const timer = ref(null);

onMounted(() => {
    customerStore.fetchCustomers();
    timer.value = setInterval(() => {
        customerStore.fetchCustomers();
    }, 30000);
});
onBeforeUnmount(() => {
    if (timer.value) {
        clearInterval(timer.value);
    }
});
</script>

<style scoped>
/* Styles spécifiques au composant CustomerListe */
</style>
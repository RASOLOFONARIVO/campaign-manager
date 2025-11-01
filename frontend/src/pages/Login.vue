<template>
  <AuthLayout>
    <h1 class="text-2xl font-semibold mb-4 text-center">Connexion</h1>

    <form @submit.prevent="handleLogin" class="space-y-4">
      <div>
        <label class="block text-sm font-medium">Email</label>
        <input v-model="email" type="email" required class="w-full border rounded p-2" />
      </div>
      <div>
        <label class="block text-sm font-medium">Mot de passe</label>
        <input v-model="password" type="password" required class="w-full border rounded p-2" />
      </div>

      <button
        type="submit"
        :disabled="auth.loading"
        class="w-full bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2 rounded"
      >
        {{ auth.loading ? 'Connexion...' : 'Se connecter' }}
      </button>

      <p v-if="auth.error" class="text-red-600 text-sm mt-2">{{ auth.error }}</p>
    </form>
  </AuthLayout>
</template>

<script setup>
import { ref } from 'vue';
import { useRouter } from 'vue-router';
import { useAuthStore } from '@/store/authStore';
import AuthLayout from '@/layouts/AuthLayout.vue';

const auth = useAuthStore();
const router = useRouter();
const email = ref('');
const password = ref('');

const handleLogin = async () => {
  try {
    await auth.login(email.value, password.value);
    router.push('/dashboard');
  } catch (e) {
    console.error(e);
  }
};
</script>

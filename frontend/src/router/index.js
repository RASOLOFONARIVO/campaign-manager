import { createRouter, createWebHistory } from 'vue-router';
import Dashboard from '@/pages/Dashboard.vue';
import MainLayout from '@/layouts/MainLayout.vue';
import Login from '@/pages/Login.vue';
import CampaignPreview from '@/pages/CampaignPreview.vue';
import { useAuthStore } from '@/store/authStore';
import CampaignListe from '@/pages/CampaignListe.vue';
import CustomerListe from '@/pages/CustomerListe.vue';
import CampaignCreate from '@/pages/CampaignCreate.vue';

const routes = [
  { path: '/login', component: Login },
  { path: '/', redirect: '/dashboard' },
  {
    path: '/',
    component: MainLayout,
    children: [
      { path: '/dashboard', component: Dashboard },
      { path: '/campaigns', component: CampaignListe },
      { path: '/campaigns/:id', component: CampaignPreview, props: true},
      { path: '/campaigns/create', component: CampaignCreate },
      { path: '/customers', component: CustomerListe },
    ],
    meta: { requiresAuth: true },
  },
];

const router = createRouter({
  history: createWebHistory(),
  routes,
});

router.beforeEach((to) => {
  const auth = useAuthStore();
  if (to.meta.requiresAuth && !auth.token) {
    return '/login';
  }
});

export default router;
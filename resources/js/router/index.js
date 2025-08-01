import { createRouter, createWebHistory } from 'vue-router'
import { useAuthStore } from '../stores/auth'

import Home from '../views/Home.vue'
import Login from '../views/auth/Login.vue'
import CampaignList from '../views/campaigns/CampaignList.vue'
import CampaignDetail from '../views/campaigns/CampaignDetail.vue'
import CreateCampaign from '../views/campaigns/CreateCampaign.vue'
import MyCampaigns from '../views/campaigns/MyCampaigns.vue'
import MyDonations from '../views/donations/MyDonations.vue'
import Profile from '../views/user/Profile.vue'
import AdminDashboard from '../views/admin/Dashboard.vue'
import AdminCampaigns from '../views/admin/Campaigns.vue'
import AdminUsers from '../views/admin/Users.vue'
import AdminDonations from '../views/admin/Donations.vue'

const routes = [
  {
    path: '/',
    name: 'home',
    component: Home,
  },
  {
    path: '/login',
    name: 'login',
    component: Login,
    meta: { guest: true },
  },
  {
    path: '/campaigns',
    name: 'campaigns',
    component: CampaignList,
  },
  {
    path: '/campaigns/create',
    name: 'create-campaign',
    component: CreateCampaign,
    meta: { requiresAuth: true },
  },
  {
    path: '/campaigns/:slug',
    name: 'campaign-detail',
    component: CampaignDetail,
    props: true,
  },
  {
    path: '/my-campaigns',
    name: 'my-campaigns',
    component: MyCampaigns,
    meta: { requiresAuth: true },
  },
  {
    path: '/my-donations',
    name: 'my-donations',
    component: MyDonations,
    meta: { requiresAuth: true },
  },
  {
    path: '/profile',
    name: 'profile',
    component: Profile,
    meta: { requiresAuth: true },
  },
  {
    path: '/admin',
    name: 'admin-dashboard',
    component: AdminDashboard,
    meta: { requiresAuth: true, requiresAdmin: true },
  },
  {
    path: '/admin/campaigns',
    name: 'admin-campaigns',
    component: AdminCampaigns,
    meta: { requiresAuth: true, requiresAdmin: true },
  },
  {
    path: '/admin/users',
    name: 'admin-users',
    component: AdminUsers,
    meta: { requiresAuth: true, requiresAdmin: true },
  },
  {
    path: '/admin/donations',
    name: 'admin-donations',
    component: AdminDonations,
    meta: { requiresAuth: true, requiresAdmin: true },
  },
  {
    path: '/:pathMatch(.*)*',
    name: 'not-found',
    component: () => import('../views/NotFound.vue'),
  },
]

const router = createRouter({
  history: createWebHistory(),
  routes,
  scrollBehavior(to, from, savedPosition) {
    if (savedPosition) {
      return savedPosition
    } else {
      return { top: 0 }
    }
  },
})

router.beforeEach((to, from, next) => {
  const authStore = useAuthStore()

  if (to.meta.requiresAuth && !authStore.isAuthenticated) {
    next({ name: 'login', query: { redirect: to.fullPath } })
    return
  }

  if (to.meta.requiresAdmin && !authStore.isAdmin) {
    next({ name: 'home' })
    return
  }

  if (to.meta.guest && authStore.isAuthenticated) {
    next({ name: 'home' })
    return
  }
  
  next()
})

export default router

<template>
  <div class="container py-16">
    <!-- Header -->
    <div class="campaigns-header">
      <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 16px;">
        <div>
          <h1 style="font-size: 2.5rem; font-weight: 700; color: #111827; margin-bottom: 8px;">
            Campaigns
          </h1>
          <p style="color: #6b7280; font-size: 1.125rem;">
            Discover and support causes that matter to our community
          </p>
        </div>
        <router-link
          v-if="authStore.isAuthenticated"
          to="/campaigns/create"
          class="btn btn-primary"
        >
          ✨ Create Campaign
        </router-link>
      </div>
    </div>

    <!-- Filters -->
    <div class="campaigns-filters">
      <div style="display: flex; flex-wrap: wrap; gap: 16px; align-items: center;">
        <div style="flex: 1; min-width: 300px;">
          <input
            v-model="filters.search"
            type="text"
            placeholder="🔍 Search campaigns..."
            class="form-input"
            style="width: 100%;"
            @input="debouncedSearch"
          />
        </div>
        <select
          v-model="filters.category"
          class="form-select"
          @change="fetchCampaigns"
          style="min-width: 150px;"
        >
          <option value="">All Categories</option>
          <option
            v-for="category in categories"
            :key="category.id"
            :value="category.slug"
          >
            {{ category.name }}
          </option>
        </select>
        <select
          v-model="filters.sort_by"
          class="form-select"
          @change="fetchCampaigns"
          style="min-width: 150px;"
        >
          <option value="created_at">Newest</option>
          <option value="goal_amount">Goal Amount</option>
          <option value="current_amount">Amount Raised</option>
          <option value="end_date">Ending Soon</option>
        </select>
      </div>
    </div>

    <!-- Loading State -->
    <div v-if="isLoading" class="text-center py-12">
      <p style="color: #6b7280; font-size: 1.125rem;">Loading campaigns...</p>
    </div>

    <!-- Campaigns Grid -->
    <div v-else-if="campaigns.length > 0" class="campaigns-grid">
      <CampaignCard
        v-for="campaign in campaigns"
        :key="campaign.id"
        :campaign="campaign"
      />
    </div>

    <!-- Empty State -->
    <div v-else class="text-center py-16">
      <div style="font-size: 4rem; margin-bottom: 24px; opacity: 0.5;">🔍</div>
      <h3 style="font-size: 1.25rem; font-weight: 600; color: #111827; margin-bottom: 12px;">
        No campaigns found
      </h3>
      <p style="color: #6b7280; margin-bottom: 32px; font-size: 1.125rem;">
        {{ filters.search || filters.category ? 'Try adjusting your filters' : 'Be the first to create a campaign!' }}
      </p>
      <router-link
        v-if="authStore.isAuthenticated && !filters.search && !filters.category"
        to="/campaigns/create"
        class="btn btn-primary"
      >
        ✨ Create First Campaign
      </router-link>
    </div>

    <!-- Pagination -->
    <div v-if="pagination.last_page > 1" style="margin-top: 48px; display: flex; justify-content: center;">
      <nav style="display: flex; gap: 8px;">
        <button
          v-for="page in visiblePages"
          :key="page"
          @click="changePage(page)"
          :class="[
            'pagination-button',
            page === pagination.current_page ? 'active' : ''
          ]"
        >
          {{ page }}
        </button>
      </nav>
    </div>
  </div>
</template>

<script>
import { ref, computed, onMounted } from 'vue'
import { useAuthStore } from '../../stores/auth'
import CampaignCard from '../../components/campaigns/CampaignCard.vue'
import axios from 'axios'

export default {
  name: 'CampaignList',
  components: {
    CampaignCard,
  },
  setup() {
    const authStore = useAuthStore()
    const isLoading = ref(true)
    const campaigns = ref([])
    const categories = ref([])
    const pagination = ref({
      current_page: 1,
      last_page: 1,
      per_page: 12,
      total: 0,
    })

    const filters = ref({
      search: '',
      category: '',
      sort_by: 'created_at',
      sort_order: 'desc',
    })

    let searchTimeout = null

    const visiblePages = computed(() => {
      const current = pagination.value.current_page
      const last = pagination.value.last_page
      const pages = []

      // Show up to 5 pages around current page
      const start = Math.max(1, current - 2)
      const end = Math.min(last, current + 2)

      for (let i = start; i <= end; i++) {
        pages.push(i)
      }

      return pages
    })

    const debouncedSearch = () => {
      clearTimeout(searchTimeout)
      searchTimeout = setTimeout(() => {
        fetchCampaigns()
      }, 500)
    }

    const fetchCampaigns = async (page = 1) => {
      isLoading.value = true
      try {
        const params = {
          page,
          per_page: pagination.value.per_page,
          ...filters.value,
        }

        // Remove empty filters
        Object.keys(params).forEach(key => {
          if (params[key] === '' || params[key] === null) {
            delete params[key]
          }
        })

        const response = await axios.get('/campaigns', { params })
        campaigns.value = response.data.campaigns
        pagination.value = response.data.pagination
      } catch (error) {
        console.error('Error fetching campaigns:', error)
      } finally {
        isLoading.value = false
      }
    }

    const fetchCategories = async () => {
      try {
        const response = await axios.get('/campaigns/categories')
        categories.value = response.data.categories
      } catch (error) {
        console.error('Error fetching categories:', error)
      }
    }

    const changePage = (page) => {
      if (page !== pagination.value.current_page) {
        fetchCampaigns(page)
      }
    }

    onMounted(() => {
      fetchCategories()
      fetchCampaigns()
    })

    return {
      authStore,
      isLoading,
      campaigns,
      categories,
      pagination,
      filters,
      visiblePages,
      debouncedSearch,
      fetchCampaigns,
      changePage,
    }
  },
}
</script>

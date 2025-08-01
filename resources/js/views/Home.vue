<template>
  <div>
    <!-- Hero Section -->
    <section class="hero-section">
      <div class="hero-content">
        <h1 class="hero-title">
          Make a Difference Together
        </h1>
        <p class="hero-subtitle">
          Join your ACME Corp colleagues in supporting causes that matter to our community and beyond
        </p>
        <div style="display: flex; gap: 16px; justify-content: center; flex-wrap: wrap;">
          <router-link to="/campaigns" class="btn btn-primary">
            🚀 Explore Campaigns
          </router-link>
          <router-link
            v-if="authStore.isAuthenticated"
            to="/campaigns/create"
            class="btn btn-outline"
          >
            ✨ Start a Campaign
          </router-link>
        </div>
      </div>
    </section>

    <!-- Stats Section -->
    <section class="section-light py-16">
      <div class="container">
        <h2 class="section-title">Our Impact Together</h2>
        <p class="section-subtitle">
          See the amazing difference we're making as a community
        </p>
        <div class="stats-grid">
          <div class="stats-card">
            <div style="font-size: 3rem; font-weight: 700; color: #3b82f6; margin-bottom: 16px;">
              {{ stats.totalCampaigns }}
            </div>
            <div style="font-size: 1.125rem; font-weight: 600; color: #374151; margin-bottom: 8px;">
              Active Campaigns
            </div>
            <div style="color: #6b7280;">Making a difference</div>
          </div>
          <div class="stats-card">
            <div style="font-size: 3rem; font-weight: 700; color: #3b82f6; margin-bottom: 16px;">
              ${{ formatCurrency(stats.totalDonated) }}
            </div>
            <div style="font-size: 1.125rem; font-weight: 600; color: #374151; margin-bottom: 8px;">
              Total Donated
            </div>
            <div style="color: #6b7280;">Funds raised</div>
          </div>
          <div class="stats-card">
            <div style="font-size: 3rem; font-weight: 700; color: #3b82f6; margin-bottom: 16px;">
              {{ stats.totalDonors }}
            </div>
            <div style="font-size: 1.125rem; font-weight: 600; color: #374151; margin-bottom: 8px;">
              Generous Donors
            </div>
            <div style="color: #6b7280;">Community members</div>
          </div>
        </div>
      </div>
    </section>

    <!-- Featured Campaigns -->
    <section class="section-white py-16">
      <div class="container">
        <h2 class="section-title">✨ Featured Campaigns</h2>
        <p class="section-subtitle">
          Discover campaigns making a real impact in our communities and beyond
        </p>

        <div v-if="isLoading" class="text-center py-12">
          <p style="color: #6b7280;">Loading campaigns...</p>
        </div>

        <div v-else-if="featuredCampaigns.length > 0" class="featured-campaigns-grid">
          <CampaignCard
            v-for="campaign in featuredCampaigns"
            :key="campaign.id"
            :campaign="campaign"
          />
        </div>

        <div v-else class="text-center py-12">
          <p style="color: #6b7280;">No featured campaigns available.</p>
          <router-link to="/campaigns" class="btn btn-primary" style="margin-top: 16px;">
            View All Campaigns
          </router-link>
        </div>

        <div class="text-center" style="margin-top: 48px;">
          <router-link to="/campaigns" class="btn btn-primary">
            View All Campaigns
          </router-link>
        </div>
      </div>
    </section>

    <!-- Categories Section -->
    <section class="section-light py-16">
      <div class="container">
        <h2 class="section-title">Causes We Support</h2>
        <p class="section-subtitle">
          Find campaigns in areas you're passionate about
        </p>

        <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
          <router-link
            v-for="category in categories"
            :key="category.id"
            :to="{ name: 'campaigns', query: { category: category.slug } }"
            class="cause-card"
          >
            <div style="font-size: 2rem; margin-bottom: 16px;">🎯</div>
            <h3 style="font-weight: 600; color: #374151; margin-bottom: 8px;">
              {{ category.name }}
            </h3>
            <p style="font-size: 14px; color: #6b7280;">
              {{ category.description }}
            </p>
          </router-link>
        </div>
      </div>
    </section>
  </div>
</template>

<script>
import { ref, onMounted } from 'vue'
import { useAuthStore } from '../stores/auth'
import CampaignCard from '../components/campaigns/CampaignCard.vue'
import axios from 'axios'

export default {
  name: 'Home',
  components: {
    CampaignCard,
  },
  setup() {
    const authStore = useAuthStore()
    const isLoading = ref(true)
    const featuredCampaigns = ref([])
    const categories = ref([])
    const stats = ref({
      totalCampaigns: 0,
      totalDonated: 0,
      totalDonors: 0,
    })

    const formatCurrency = (amount) => {
      return new Intl.NumberFormat('en-US').format(amount)
    }

    const fetchData = async () => {
      try {
        const [campaignsResponse, categoriesResponse] = await Promise.all([
          axios.get('/campaigns?featured=true&per_page=6'),
          axios.get('/campaigns/categories'),
        ])

        featuredCampaigns.value = campaignsResponse.data.campaigns
        categories.value = categoriesResponse.data.categories

        // Calculate stats from featured campaigns
        stats.value = {
          totalCampaigns: featuredCampaigns.value.length,
          totalDonated: featuredCampaigns.value.reduce((sum, campaign) => sum + parseFloat(campaign.current_amount), 0),
          totalDonors: featuredCampaigns.value.reduce((sum, campaign) => sum + campaign.donors_count, 0),
        }
      } catch (error) {
        console.error('Error fetching data:', error)
      } finally {
        isLoading.value = false
      }
    }

    onMounted(() => {
      fetchData()
    })

    return {
      authStore,
      isLoading,
      featuredCampaigns,
      categories,
      stats,
      formatCurrency,
    }
  },
}
</script>

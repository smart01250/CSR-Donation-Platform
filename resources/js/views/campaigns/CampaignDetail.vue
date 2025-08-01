<template>
  <div v-if="isLoading" class="container py-8">
    <div style="text-align: center; padding: 48px 0;">
      <p style="color: #6b7280; font-size: 1.125rem;">Loading campaign...</p>
    </div>
  </div>

  <div v-else-if="campaign" class="campaign-detail-page">
    <!-- Hero Section -->
    <div class="campaign-hero">
      <div class="container">
        <!-- Breadcrumb -->
        <div style="margin-bottom: 24px;">
          <div style="display: flex; align-items: center; font-size: 14px; color: #6b7280;">
            <router-link to="/campaigns" style="color: #3b82f6; text-decoration: none; hover: color: #1d4ed8;">
              🎯 Campaigns
            </router-link>
            <span style="margin: 0 8px;">→</span>
            <span style="color: #111827; font-weight: 500;">{{ campaign.title }}</span>
          </div>
        </div>

        <div style="display: grid; grid-template-columns: 1fr auto; gap: 32px; align-items: start;">
          <!-- Campaign Info -->
          <div>
            <div style="display: flex; align-items: center; gap: 12px; margin-bottom: 16px; flex-wrap: wrap;">
              <span class="badge badge-primary" style="font-size: 12px; font-weight: 600;">
                {{ campaign.category.name }}
              </span>
              <span
                class="badge"
                :class="{
                  'badge-success': campaign.status === 'active',
                  'badge-warning': campaign.status === 'pending',
                  'badge-gray': campaign.status === 'completed',
                  'badge-danger': campaign.status === 'cancelled'
                }"
                style="font-size: 12px; font-weight: 600;"
              >
                {{ campaign.status.toUpperCase() }}
              </span>
              <span v-if="campaign.is_featured" class="badge badge-warning" style="font-size: 12px;">
                ⭐ FEATURED
              </span>
            </div>

            <h1 style="font-size: 3rem; font-weight: 700; color: #111827; margin-bottom: 16px; line-height: 1.1;">
              {{ campaign.title }}
            </h1>

            <p style="font-size: 1.25rem; color: #6b7280; margin-bottom: 24px; line-height: 1.6;">
              {{ campaign.description }}
            </p>

            <div style="display: flex; align-items: center; gap: 24px; flex-wrap: wrap; color: #6b7280; font-size: 14px;">
              <div style="display: flex; align-items: center; gap: 8px;">
                <span>👤</span>
                <span>Created by <strong style="color: #111827;">{{ campaign.creator.full_name }}</strong></span>
              </div>
              <div style="display: flex; align-items: center; gap: 8px;">
                <span>📅</span>
                <span>{{ formatDate(campaign.created_at) }}</span>
              </div>
              <div v-if="daysLeft !== null" style="display: flex; align-items: center; gap: 8px;">
                <span>⏰</span>
                <span>{{ daysLeft }} days left</span>
              </div>
            </div>
          </div>

          <!-- Donation Card -->
          <div class="campaign-donation-card">
            <div style="margin-bottom: 24px;">
              <div style="font-size: 2.5rem; font-weight: 700; color: #059669; margin-bottom: 8px;">
                ${{ formatCurrency(campaign.current_amount) }}
              </div>
              <div style="color: #6b7280; margin-bottom: 16px;">
                raised of ${{ formatCurrency(campaign.goal_amount) }} goal
              </div>

              <!-- Progress Bar -->
              <div style="background: #e5e7eb; border-radius: 8px; height: 12px; margin-bottom: 16px; overflow: hidden;">
                <div
                  style="background: linear-gradient(90deg, #059669, #10b981); height: 100%; border-radius: 8px; transition: width 0.3s ease;"
                  :style="{ width: Math.min((campaign.current_amount / campaign.goal_amount) * 100, 100) + '%' }"
                ></div>
              </div>

              <div style="display: flex; justify-content: space-between; font-size: 14px; color: #6b7280;">
                <span>{{ Math.round((campaign.current_amount / campaign.goal_amount) * 100) }}% funded</span>
                <span>{{ campaign.donors_count || 0 }} donors</span>
              </div>
            </div>

            <!-- Donate Button -->
            <div v-if="authStore.isAuthenticated">
              <button
                @click="handleDonateClick"
                :disabled="campaign.status !== 'active'"
                class="campaign-donate-btn"
                :class="{ 'disabled': campaign.status !== 'active' }"
              >
                💝 Donate Now
              </button>
              <p v-if="campaign.status !== 'active'" style="font-size: 12px; color: #ef4444; margin-top: 8px; text-align: center;">
                Campaign is {{ campaign.status }} - donations not available
              </p>
            </div>
            <div v-else style="text-align: center;">
              <router-link to="/login" class="campaign-donate-btn">
                🔐 Login to Donate
              </router-link>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Main Content -->
    <div class="container" style="margin-top: 48px;">
      <div style="display: grid; grid-template-columns: 2fr 1fr; gap: 48px;">
        <!-- Left Column - Campaign Details -->
        <div style="display: flex; flex-direction: column; gap: 32px;">
          <!-- Campaign Image -->
          <div v-if="campaign.featured_image" class="campaign-image-container">
            <img
              :src="campaign.featured_image"
              :alt="campaign.title"
              style="width: 100%; height: 400px; object-fit: cover; border-radius: 16px; box-shadow: 0 8px 25px rgba(0, 0, 0, 0.1);"
            />
          </div>

          <!-- About Section -->
          <div class="campaign-content-card">
            <h2 style="font-size: 1.75rem; font-weight: 600; color: #111827; margin-bottom: 24px; display: flex; align-items: center; gap: 12px;">
              📖 About This Campaign
            </h2>
            <div v-if="campaign.full_description" style="color: #374151; line-height: 1.7; font-size: 16px; white-space: pre-line;">
              {{ campaign.full_description }}
            </div>
            <div v-else style="color: #6b7280; font-style: italic;">
              No detailed description available.
            </div>
          </div>

          <!-- Campaign Tags -->
          <div v-if="campaign.tags && campaign.tags.length > 0" class="campaign-content-card">
            <h3 style="font-size: 1.25rem; font-weight: 600; color: #111827; margin-bottom: 16px; display: flex; align-items: center; gap: 8px;">
              🏷️ Tags
            </h3>
            <div style="display: flex; flex-wrap: gap: 8px;">
              <span
                v-for="tag in campaign.tags"
                :key="tag"
                style="background: #f3f4f6; color: #374151; padding: 6px 12px; border-radius: 20px; font-size: 14px; font-weight: 500;"
              >
                {{ tag }}
              </span>
            </div>
          </div>

          <!-- Campaign Updates -->
          <div v-if="campaign.updates && campaign.updates.length > 0" class="campaign-content-card">
            <h3 style="font-size: 1.5rem; font-weight: 600; color: #111827; margin-bottom: 24px; display: flex; align-items: center; gap: 12px;">
              📢 Campaign Updates
            </h3>
            <div style="display: flex; flex-direction: column; gap: 16px;">
              <div
                v-for="update in campaign.updates"
                :key="update.id"
                style="background: #f9fafb; border-radius: 12px; padding: 20px; border-left: 4px solid #3b82f6;"
              >
                <div style="display: flex; justify-content: space-between; align-items: start; margin-bottom: 12px;">
                  <h4 style="font-weight: 600; color: #111827; font-size: 16px;">{{ update.title }}</h4>
                  <span style="font-size: 12px; color: #6b7280; background: white; padding: 4px 8px; border-radius: 6px;">
                    {{ formatDate(update.published_at) }}
                  </span>
                </div>
                <p style="color: #374151; line-height: 1.6;">{{ update.content }}</p>
              </div>
            </div>
          </div>
        </div>

        <!-- Right Column - Campaign Info & Actions -->
        <div style="display: flex; flex-direction: column; gap: 24px;">
          <!-- Campaign Creator Card -->
          <div class="campaign-content-card">
            <h3 style="font-size: 1.25rem; font-weight: 600; color: #111827; margin-bottom: 16px; display: flex; align-items: center; gap: 8px;">
              👤 Campaign Creator
            </h3>
            <div style="display: flex; align-items: center; gap: 12px;">
              <div style="width: 50px; height: 50px; background: linear-gradient(135deg, #3b82f6, #8b5cf6); border-radius: 50%; display: flex; align-items: center; justify-content: center; color: white; font-weight: 700;">
                {{ campaign.creator.first_name.charAt(0) }}{{ campaign.creator.last_name.charAt(0) }}
              </div>
              <div>
                <div style="font-weight: 600; color: #111827;">{{ campaign.creator.full_name }}</div>
                <div style="font-size: 14px; color: #6b7280;">{{ campaign.creator.job_title || 'Employee' }}</div>
                <div style="font-size: 12px; color: #9ca3af;">{{ campaign.creator.department || 'Acme Corp' }}</div>
              </div>
            </div>
          </div>

          <!-- Campaign Timeline -->
          <div class="campaign-content-card">
            <h3 style="font-size: 1.25rem; font-weight: 600; color: #111827; margin-bottom: 16px; display: flex; align-items: center; gap: 8px;">
              📅 Timeline
            </h3>
            <div style="display: flex; flex-direction: column; gap: 12px;">
              <div style="display: flex; justify-content: space-between; align-items: center; padding: 8px 0; border-bottom: 1px solid #e5e7eb;">
                <span style="color: #6b7280; font-size: 14px;">Created</span>
                <span style="color: #111827; font-weight: 500; font-size: 14px;">{{ formatDate(campaign.created_at) }}</span>
              </div>
              <div v-if="campaign.start_date" style="display: flex; justify-content: space-between; align-items: center; padding: 8px 0; border-bottom: 1px solid #e5e7eb;">
                <span style="color: #6b7280; font-size: 14px;">Started</span>
                <span style="color: #111827; font-weight: 500; font-size: 14px;">{{ formatDate(campaign.start_date) }}</span>
              </div>
              <div v-if="campaign.end_date" style="display: flex; justify-content: space-between; align-items: center; padding: 8px 0;">
                <span style="color: #6b7280; font-size: 14px;">Ends</span>
                <span style="color: #111827; font-weight: 500; font-size: 14px;">{{ formatDate(campaign.end_date) }}</span>
              </div>
            </div>
          </div>

          <!-- Recent Donations -->
          <div v-if="campaign.successful_donations && campaign.successful_donations.length > 0" class="campaign-content-card">
            <h3 style="font-size: 1.25rem; font-weight: 600; color: #111827; margin-bottom: 16px; display: flex; align-items: center; gap: 8px;">
              💝 Recent Donations
            </h3>
            <div style="display: flex; flex-direction: column; gap: 12px;">
              <div
                v-for="donation in campaign.successful_donations.slice(0, 5)"
                :key="donation.id"
                style="display: flex; justify-content: space-between; align-items: center; padding: 12px; background: #f9fafb; border-radius: 8px;"
              >
                <div>
                  <div style="font-weight: 600; color: #111827; margin-bottom: 4px;">
                    {{ donation.is_anonymous ? '🎭 Anonymous' : donation.user.full_name }}
                  </div>
                  <div v-if="donation.message" style="font-size: 12px; color: #6b7280; font-style: italic;">
                    "{{ donation.message }}"
                  </div>
                </div>
                <div style="text-align: right;">
                  <div style="font-weight: 600; color: #059669; margin-bottom: 4px;">
                    ${{ formatCurrency(donation.amount) }}
                  </div>
                  <div style="font-size: 12px; color: #9ca3af;">
                    {{ formatDate(donation.created_at) }}
                  </div>
                </div>
              </div>
            </div>
            <div v-if="campaign.successful_donations.length === 0" style="text-align: center; color: #6b7280; padding: 16px; font-style: italic;">
              No donations yet. Be the first to support this campaign!
            </div>
          </div>

          <!-- Share Campaign -->
          <div class="campaign-content-card">
            <h3 style="font-size: 1.25rem; font-weight: 600; color: #111827; margin-bottom: 16px; display: flex; align-items: center; gap: 8px;">
              📤 Share Campaign
            </h3>
            <div style="display: flex; gap: 8px;">
              <button class="btn btn-secondary" style="flex: 1; font-size: 14px; padding: 8px 12px;">
                📧 Email
              </button>
              <button class="btn btn-secondary" style="flex: 1; font-size: 14px; padding: 8px 12px;">
                🔗 Copy Link
              </button>
              <button class="btn btn-secondary" style="flex: 1; font-size: 14px; padding: 8px 12px;">
                📱 Social
              </button>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Donation Modal -->
    <DonationModal
      v-if="showDonationModal"
      :campaign="campaign"
      @close="showDonationModal = false"
      @success="handleDonationSuccess"
    />
  </div>

  <div v-else class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="text-center py-12">
      <div class="text-gray-400 text-6xl mb-4">😞</div>
      <h3 class="text-lg font-medium text-gray-900 mb-2">Campaign not found</h3>
      <p class="text-gray-600 mb-6">The campaign you're looking for doesn't exist or has been removed.</p>
      <router-link to="/campaigns" class="btn-primary">
        Browse Campaigns
      </router-link>
    </div>
  </div>
</template>

<script>
import { ref, computed, onMounted } from 'vue'
import { useRoute, useRouter } from 'vue-router'
import { useAuthStore } from '../../stores/auth'
import DonationModal from '../../components/donations/DonationModal.vue'
import axios from 'axios'

export default {
  name: 'CampaignDetail',
  components: {
    DonationModal,
  },
  props: {
    slug: {
      type: String,
      required: true,
    },
  },
  setup(props) {
    const route = useRoute()
    const router = useRouter()
    const authStore = useAuthStore()
    const isLoading = ref(true)
    const campaign = ref(null)
    const showDonationModal = ref(false)

    const daysLeft = computed(() => {
      if (!campaign.value?.end_date) return null
      
      const endDate = new Date(campaign.value.end_date)
      const today = new Date()
      const diffTime = endDate - today
      const diffDays = Math.ceil(diffTime / (1000 * 60 * 60 * 24))
      
      return Math.max(0, diffDays)
    })

    const formatCurrency = (amount) => {
      return new Intl.NumberFormat('en-US').format(amount)
    }

    const formatDate = (date) => {
      return new Date(date).toLocaleDateString('en-US', {
        year: 'numeric',
        month: 'long',
        day: 'numeric',
      })
    }

    const fetchCampaign = async () => {
      isLoading.value = true
      try {
        const response = await axios.get(`/campaigns/${props.slug}`)
        campaign.value = response.data.campaign
      } catch (error) {
        console.error('Error fetching campaign:', error)
        campaign.value = null
      } finally {
        isLoading.value = false
      }
    }

    const handleDonateClick = () => {
      if (!authStore.isAuthenticated) {
        router.push('/login')
        return
      }

      if (campaign.value?.status !== 'active') {
        return
      }

      showDonationModal.value = true
    }

    const handleDonationSuccess = () => {
      showDonationModal.value = false
      // Refresh campaign data to show updated amounts
      fetchCampaign()
    }

    onMounted(() => {
      fetchCampaign()
    })

    return {
      authStore,
      isLoading,
      campaign,
      showDonationModal,
      daysLeft,
      formatCurrency,
      formatDate,
      handleDonateClick,
      handleDonationSuccess,
    }
  },
}
</script>

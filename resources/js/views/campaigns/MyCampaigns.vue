<template>
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="mb-8">
      <div class="flex justify-between items-center">
        <div>
          <h1 class="text-3xl font-bold text-gray-900">My Campaigns</h1>
          <p class="mt-2 text-gray-600">
            Manage your fundraising campaigns
          </p>
        </div>
        <router-link
          to="/campaigns/create"
          class="btn-primary"
        >
          Create New Campaign
        </router-link>
      </div>
    </div>

    <div v-if="isLoading" class="text-center py-12">
      <div class="spinner mx-auto"></div>
      <p class="mt-4 text-gray-600">Loading your campaigns...</p>
    </div>

    <div v-else-if="campaigns.length > 0" class="space-y-6">
      <div
        v-for="campaign in campaigns"
        :key="campaign.id"
        class="card"
      >
        <div class="card-body">
          <div class="flex justify-between items-start">
            <div class="flex-1">
              <div class="flex items-center space-x-3 mb-2">
                <h3 class="text-lg font-semibold text-gray-900">
                  {{ campaign.title }}
                </h3>
                <span
                  class="badge"
                  :class="{
                    'badge-warning': campaign.status === 'pending',
                    'badge-success': campaign.status === 'active',
                    'badge-gray': campaign.status === 'draft',
                    'badge-danger': campaign.status === 'cancelled'
                  }"
                >
                  {{ campaign.status }}
                </span>
              </div>
              <p class="text-gray-600 mb-4">{{ campaign.description }}</p>
              
              <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div>
                  <div class="text-sm text-gray-500">Goal</div>
                  <div class="font-semibold">${{ formatCurrency(campaign.goal_amount) }}</div>
                </div>
                <div>
                  <div class="text-sm text-gray-500">Raised</div>
                  <div class="font-semibold">${{ formatCurrency(campaign.current_amount) }}</div>
                </div>
                <div>
                  <div class="text-sm text-gray-500">Donors</div>
                  <div class="font-semibold">{{ campaign.donors_count }}</div>
                </div>
              </div>
            </div>
            
            <div class="ml-6 flex space-x-2">
              <router-link
                :to="`/campaigns/${campaign.slug}`"
                class="btn-outline"
              >
                View
              </router-link>
              <button
                v-if="campaign.status === 'draft'"
                @click="editCampaign(campaign)"
                class="btn-secondary"
              >
                Edit
              </button>
            </div>
          </div>
        </div>
      </div>
    </div>

    <div v-else class="text-center py-12">
      <div class="text-gray-400 text-6xl mb-4">📋</div>
      <h3 class="text-lg font-medium text-gray-900 mb-2">No campaigns yet</h3>
      <p class="text-gray-600 mb-6">
        Start making a difference by creating your first campaign.
      </p>
      <router-link
        to="/campaigns/create"
        class="btn-primary"
      >
        Create Your First Campaign
      </router-link>
    </div>
  </div>
</template>

<script>
import { ref, onMounted } from 'vue'
import { useRouter } from 'vue-router'
import axios from 'axios'

export default {
  name: 'MyCampaigns',
  setup() {
    const router = useRouter()
    const isLoading = ref(true)
    const campaigns = ref([])

    const formatCurrency = (amount) => {
      return new Intl.NumberFormat('en-US').format(amount)
    }

    const fetchCampaigns = async () => {
      isLoading.value = true
      try {
        const response = await axios.get('/user/campaigns')
        campaigns.value = response.data.campaigns
      } catch (error) {
        console.error('Error fetching campaigns:', error)
      } finally {
        isLoading.value = false
      }
    }

    const editCampaign = (campaign) => {
      // Navigate to edit page (would need to be implemented)
      router.push(`/campaigns/${campaign.id}/edit`)
    }

    onMounted(() => {
      fetchCampaigns()
    })

    return {
      isLoading,
      campaigns,
      formatCurrency,
      editCampaign,
    }
  },
}
</script>

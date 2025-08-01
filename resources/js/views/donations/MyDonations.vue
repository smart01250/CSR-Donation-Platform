<template>
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="mb-8">
      <h1 class="text-3xl font-bold text-gray-900">My Donations</h1>
      <p class="mt-2 text-gray-600">
        Track your contributions and impact
      </p>
    </div>

    <div v-if="isLoading" class="text-center py-12">
      <div class="spinner mx-auto"></div>
      <p class="mt-4 text-gray-600">Loading your donations...</p>
    </div>

    <div v-else>
      <!-- Stats Cards -->
      <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
        <div class="card">
          <div class="card-body text-center">
            <div class="text-3xl font-bold text-primary-600">
              ${{ formatCurrency(stats.total_donated) }}
            </div>
            <div class="text-gray-600">Total Donated</div>
          </div>
        </div>
        <div class="card">
          <div class="card-body text-center">
            <div class="text-3xl font-bold text-success-600">
              {{ stats.total_donations }}
            </div>
            <div class="text-gray-600">Donations Made</div>
          </div>
        </div>
        <div class="card">
          <div class="card-body text-center">
            <div class="text-3xl font-bold text-warning-600">
              {{ stats.campaigns_supported }}
            </div>
            <div class="text-gray-600">Campaigns Supported</div>
          </div>
        </div>
      </div>

      <!-- Donations List -->
      <div v-if="donations.length > 0" class="space-y-4">
        <h2 class="text-xl font-semibold text-gray-900 mb-4">Recent Donations</h2>
        <div
          v-for="donation in donations"
          :key="donation.id"
          class="card"
        >
          <div class="card-body">
            <div class="flex justify-between items-start">
              <div class="flex-1">
                <h3 class="font-semibold text-gray-900 mb-1">
                  {{ donation.campaign.title }}
                </h3>
                <p class="text-gray-600 text-sm mb-2">
                  {{ formatDate(donation.created_at) }}
                </p>
                <div v-if="donation.message" class="text-gray-700 text-sm">
                  "{{ donation.message }}"
                </div>
              </div>
              <div class="text-right">
                <div class="text-lg font-semibold text-gray-900">
                  ${{ formatCurrency(donation.amount) }}
                </div>
                <span
                  class="badge"
                  :class="{
                    'badge-success': donation.status === 'completed',
                    'badge-warning': donation.status === 'pending',
                    'badge-danger': donation.status === 'failed'
                  }"
                >
                  {{ donation.status }}
                </span>
              </div>
            </div>
          </div>
        </div>
      </div>

      <div v-else class="text-center py-12">
        <div class="text-gray-400 text-6xl mb-4">💝</div>
        <h3 class="text-lg font-medium text-gray-900 mb-2">No donations yet</h3>
        <p class="text-gray-600 mb-6">
          Start making a difference by supporting a campaign.
        </p>
        <router-link
          to="/campaigns"
          class="btn-primary"
        >
          Browse Campaigns
        </router-link>
      </div>
    </div>
  </div>
</template>

<script>
import { ref, onMounted } from 'vue'
import axios from 'axios'

export default {
  name: 'MyDonations',
  setup() {
    const isLoading = ref(true)
    const donations = ref([])
    const stats = ref({
      total_donated: 0,
      total_donations: 0,
      campaigns_supported: 0,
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

    const fetchData = async () => {
      isLoading.value = true
      try {
        const [donationsResponse, statsResponse] = await Promise.all([
          axios.get('/user/donations'),
          axios.get('/user/donations/stats'),
        ])

        donations.value = donationsResponse.data.donations
        stats.value = statsResponse.data.stats
      } catch (error) {
        console.error('Error fetching donations:', error)
      } finally {
        isLoading.value = false
      }
    }

    onMounted(() => {
      fetchData()
    })

    return {
      isLoading,
      donations,
      stats,
      formatCurrency,
      formatDate,
    }
  },
}
</script>

<template>
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="mb-8">
      <h1 class="text-3xl font-bold text-gray-900">Donation Management</h1>
      <p class="mt-2 text-gray-600">View and manage all donations</p>
    </div>

    <div class="mb-6 flex space-x-4">
      <select v-model="filters.status" @change="fetchDonations" class="form-select">
        <option value="">All Statuses</option>
        <option value="completed">Completed</option>
        <option value="pending">Pending</option>
        <option value="failed">Failed</option>
        <option value="refunded">Refunded</option>
      </select>
      
      <input
        v-model="filters.date_from"
        type="date"
        class="form-input"
        @change="fetchDonations"
      />
      
      <input
        v-model="filters.date_to"
        type="date"
        class="form-input"
        @change="fetchDonations"
      />
    </div>

    <div v-if="isLoading" class="text-center py-12">
      <div class="spinner mx-auto"></div>
      <p class="mt-4 text-gray-600">Loading donations...</p>
    </div>

    <div v-else-if="donations.length > 0" class="card">
      <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200">
          <thead class="bg-gray-50">
            <tr>
              <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                Donation
              </th>
              <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                Donor
              </th>
              <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                Campaign
              </th>
              <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                Amount
              </th>
              <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                Status
              </th>
              <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                Date
              </th>
            </tr>
          </thead>
          <tbody class="bg-white divide-y divide-gray-200">
            <tr v-for="donation in donations" :key="donation.id">
              <td class="px-6 py-4 whitespace-nowrap">
                <div class="text-sm font-medium text-gray-900">
                  {{ donation.donation_id }}
                </div>
                <div class="text-sm text-gray-500">
                  {{ donation.payment_method }}
                </div>
              </td>
              <td class="px-6 py-4 whitespace-nowrap">
                <div class="text-sm text-gray-900">
                  {{ donation.is_anonymous ? 'Anonymous' : donation.user.full_name }}
                </div>
                <div v-if="!donation.is_anonymous" class="text-sm text-gray-500">
                  {{ donation.user.email }}
                </div>
              </td>
              <td class="px-6 py-4 whitespace-nowrap">
                <div class="text-sm text-gray-900">{{ donation.campaign.title }}</div>
              </td>
              <td class="px-6 py-4 whitespace-nowrap">
                <div class="text-sm font-medium text-gray-900">
                  ${{ formatCurrency(donation.amount) }}
                </div>
                <div v-if="donation.fee_amount" class="text-xs text-gray-500">
                  Fee: ${{ formatCurrency(donation.fee_amount) }}
                </div>
              </td>
              <td class="px-6 py-4 whitespace-nowrap">
                <span
                  class="badge"
                  :class="{
                    'badge-success': donation.status === 'completed',
                    'badge-warning': donation.status === 'pending',
                    'badge-danger': donation.status === 'failed',
                    'badge-gray': donation.status === 'refunded'
                  }"
                >
                  {{ donation.status }}
                </span>
              </td>
              <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                {{ formatDate(donation.created_at) }}
              </td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>

    <div v-else class="text-center py-12">
      <div class="text-gray-400 text-6xl mb-4">💰</div>
      <h3 class="text-lg font-medium text-gray-900 mb-2">No donations found</h3>
      <p class="text-gray-600">No donations match your current filters.</p>
    </div>
  </div>
</template>

<script>
import { ref, onMounted } from 'vue'
import axios from 'axios'

export default {
  name: 'AdminDonations',
  setup() {
    const isLoading = ref(true)
    const donations = ref([])
    const filters = ref({
      status: '',
      date_from: '',
      date_to: '',
    })

    const formatCurrency = (amount) => {
      return new Intl.NumberFormat('en-US').format(amount)
    }

    const formatDate = (date) => {
      return new Date(date).toLocaleDateString('en-US', {
        year: 'numeric',
        month: 'short',
        day: 'numeric',
        hour: '2-digit',
        minute: '2-digit',
      })
    }

    const fetchDonations = async () => {
      isLoading.value = true
      try {
        const params = { ...filters.value }
        Object.keys(params).forEach(key => {
          if (params[key] === '') delete params[key]
        })

        const response = await axios.get('/admin/donations', { params })
        donations.value = response.data.donations
      } catch (error) {
        console.error('Error fetching donations:', error)
      } finally {
        isLoading.value = false
      }
    }

    onMounted(() => {
      fetchDonations()
    })

    return {
      isLoading,
      donations,
      filters,
      formatCurrency,
      formatDate,
      fetchDonations,
    }
  },
}
</script>

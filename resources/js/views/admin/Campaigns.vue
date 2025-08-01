<template>
  <div class="container py-8">
    <!-- Header Section -->
    <div class="admin-campaigns-header">
      <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 16px;">
        <div>
          <h1 style="font-size: 2.5rem; font-weight: 700; color: #111827; margin-bottom: 8px;">
            📋 Campaign Management
          </h1>
          <p style="color: #6b7280; font-size: 1.125rem;">
            Review and manage all campaigns
          </p>
        </div>
        <div style="display: flex; gap: 12px;">
          <router-link to="/admin" class="btn btn-secondary">
            ← Back to Dashboard
          </router-link>
          <router-link to="/campaigns/create" class="btn btn-primary">
            ✨ Create Campaign
          </router-link>
        </div>
      </div>
    </div>

    <!-- Filters Section -->
    <div class="admin-campaigns-filters">
      <div style="display: flex; gap: 16px; align-items: center; flex-wrap: wrap;">
        <div style="display: flex; align-items: center; gap: 8px;">
          <label style="font-weight: 600; color: #374151; font-size: 14px;">Status:</label>
          <select v-model="filters.status" @change="fetchCampaigns" class="form-select" style="min-width: 150px;">
            <option value="">All Statuses</option>
            <option value="pending">🟡 Pending</option>
            <option value="active">🟢 Active</option>
            <option value="completed">🔵 Completed</option>
            <option value="cancelled">🔴 Cancelled</option>
          </select>
        </div>

        <div style="flex: 1; min-width: 200px;">
          <input
            v-model="filters.search"
            type="text"
            placeholder="🔍 Search campaigns..."
            class="form-input"
            style="width: 100%;"
            @input="debouncedSearch"
          />
        </div>
      </div>
    </div>

    <div v-if="isLoading" style="text-align: center; padding: 48px 0;">
      <p style="color: #6b7280; font-size: 1.125rem;">Loading campaigns...</p>
    </div>

    <div v-else-if="campaigns.length > 0" style="display: flex; flex-direction: column; gap: 16px;">
      <div
        v-for="campaign in campaigns"
        :key="campaign.id"
        class="admin-campaign-card"
      >
        <div style="padding: 24px;">
          <div style="display: flex; justify-content: space-between; align-items: start; gap: 24px;">
            <div style="flex: 1;">
              <!-- Campaign Header -->
              <div style="display: flex; align-items: center; gap: 12px; margin-bottom: 16px; flex-wrap: wrap;">
                <h3 style="font-size: 1.25rem; font-weight: 600; color: #111827; margin: 0;">
                  {{ campaign.title }}
                </h3>
                <span
                  class="badge"
                  :class="{
                    'badge-warning': campaign.status === 'pending',
                    'badge-success': campaign.status === 'active',
                    'badge-gray': campaign.status === 'completed',
                    'badge-danger': campaign.status === 'cancelled'
                  }"
                  style="font-size: 12px; font-weight: 600;"
                >
                  {{ campaign.status.toUpperCase() }}
                </span>
                <span v-if="campaign.is_featured" class="badge badge-primary" style="font-size: 12px;">
                  ⭐ FEATURED
                </span>
              </div>

              <!-- Campaign Description -->
              <p style="color: #6b7280; margin-bottom: 16px; line-height: 1.5;">
                {{ campaign.description }}
              </p>

              <!-- Campaign Details Grid -->
              <div style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 16px; margin-bottom: 16px;">
                <div style="background: #f9fafb; padding: 12px; border-radius: 8px;">
                  <div style="font-size: 12px; color: #6b7280; font-weight: 600; margin-bottom: 4px;">CREATOR</div>
                  <div style="color: #111827; font-weight: 500;">{{ campaign.creator.full_name }}</div>
                </div>
                <div style="background: #f9fafb; padding: 12px; border-radius: 8px;">
                  <div style="font-size: 12px; color: #6b7280; font-weight: 600; margin-bottom: 4px;">CATEGORY</div>
                  <div style="color: #111827; font-weight: 500;">{{ campaign.category.name }}</div>
                </div>
                <div style="background: #f9fafb; padding: 12px; border-radius: 8px;">
                  <div style="font-size: 12px; color: #6b7280; font-weight: 600; margin-bottom: 4px;">GOAL</div>
                  <div style="color: #059669; font-weight: 600; font-size: 1.125rem;">${{ formatCurrency(campaign.goal_amount) }}</div>
                </div>
                <div style="background: #f9fafb; padding: 12px; border-radius: 8px;">
                  <div style="font-size: 12px; color: #6b7280; font-weight: 600; margin-bottom: 4px;">RAISED</div>
                  <div style="color: #3b82f6; font-weight: 600; font-size: 1.125rem;">${{ formatCurrency(campaign.current_amount) }}</div>
                </div>
              </div>
            </div>

            <!-- Action Buttons -->
            <div style="display: flex; flex-direction: column; gap: 8px; min-width: 140px;">
              <router-link
                :to="`/campaigns/${campaign.slug}`"
                class="btn btn-secondary"
                style="font-size: 14px; padding: 8px 16px; text-align: center; text-decoration: none;"
              >
                👁️ View
              </router-link>

              <button
                v-if="campaign.status === 'pending'"
                @click="approveCampaign(campaign)"
                class="btn btn-success"
                style="font-size: 14px; padding: 8px 16px;"
              >
                ✅ Approve
              </button>

              <button
                v-if="campaign.status === 'pending'"
                @click="rejectCampaign(campaign)"
                class="btn btn-danger"
                style="font-size: 14px; padding: 8px 16px;"
              >
                ❌ Reject
              </button>

              <button
                v-if="campaign.status === 'active'"
                @click="toggleFeatured(campaign)"
                class="btn"
                :class="campaign.is_featured ? 'btn-warning' : 'btn-primary'"
                style="font-size: 14px; padding: 8px 16px;"
              >
                {{ campaign.is_featured ? '⭐ Unfeature' : '⭐ Feature' }}
              </button>
            </div>
          </div>
        </div>
      </div>
    </div>

    <div v-else style="text-align: center; padding: 48px 0;">
      <div style="font-size: 4rem; margin-bottom: 16px;">📋</div>
      <h3 style="font-size: 1.25rem; font-weight: 600; color: #111827; margin-bottom: 8px;">
        No campaigns found
      </h3>
      <p style="color: #6b7280; margin-bottom: 24px;">
        No campaigns match your current filters.
      </p>
      <router-link to="/campaigns/create" class="btn btn-primary">
        ✨ Create First Campaign
      </router-link>
    </div>
  </div>
</template>

<script>
import { ref, onMounted } from 'vue'
import axios from 'axios'

export default {
  name: 'AdminCampaigns',
  setup() {
    const isLoading = ref(true)
    const campaigns = ref([])
    const filters = ref({
      status: '',
      search: '',
    })

    let searchTimeout = null

    const formatCurrency = (amount) => {
      return new Intl.NumberFormat('en-US').format(amount)
    }

    const debouncedSearch = () => {
      clearTimeout(searchTimeout)
      searchTimeout = setTimeout(() => {
        fetchCampaigns()
      }, 500)
    }

    const fetchCampaigns = async () => {
      isLoading.value = true
      try {
        const params = { ...filters.value }
        Object.keys(params).forEach(key => {
          if (params[key] === '') delete params[key]
        })

        const response = await axios.get('/admin/campaigns', { params })

        campaigns.value = response.data.campaigns || []
      } catch (error) {

        // If unauthorized, might be auth issue
        if (error.response?.status === 401) {
          console.error('Authentication failed - redirecting to login')
        }
      } finally {
        isLoading.value = false
      }
    }

    const approveCampaign = async (campaign) => {
      try {
        await axios.put(`/admin/campaigns/${campaign.id}/approve`)
        campaign.status = 'active'
        campaign.approved_at = new Date().toISOString()
      } catch (error) {
        console.error('Error approving campaign:', error)
      }
    }

    const rejectCampaign = async (campaign) => {
      const reason = prompt('Please provide a reason for rejection:')
      if (!reason) return

      try {
        await axios.put(`/admin/campaigns/${campaign.id}/reject`, {
          admin_notes: reason,
        })
        campaign.status = 'cancelled'
      } catch (error) {
        console.error('Error rejecting campaign:', error)
      }
    }

    const toggleFeatured = async (campaign) => {
      try {
        await axios.put(`/admin/campaigns/${campaign.id}/toggle-featured`)
        campaign.is_featured = !campaign.is_featured
      } catch (error) {
        console.error('Error toggling featured status:', error)
      }
    }

    onMounted(() => {
      fetchCampaigns()
    })

    return {
      isLoading,
      campaigns,
      filters,
      formatCurrency,
      debouncedSearch,
      fetchCampaigns,
      approveCampaign,
      rejectCampaign,
      toggleFeatured,
    }
  },
}
</script>

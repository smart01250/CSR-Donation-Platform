<template>
  <div class="container py-8">
    <!-- Header Section -->
    <div class="admin-header">
      <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 16px;">
        <div>
          <h1 style="font-size: 2.5rem; font-weight: 700; color: #111827; margin-bottom: 8px;">
            ⚙️ Admin Dashboard
          </h1>
          <p style="color: #6b7280; font-size: 1.125rem;">
            Overview of platform activity and management tools
          </p>
        </div>
        <div style="display: flex; gap: 12px;">
          <router-link to="/admin/campaigns" class="btn btn-primary">
            📋 Manage Campaigns
          </router-link>
          <router-link to="/admin/users" class="btn btn-secondary">
            👥 Manage Users
          </router-link>
        </div>
      </div>
    </div>

    <div v-if="isLoading" class="text-center py-16">
      <p style="color: #6b7280; font-size: 1.125rem;">Loading dashboard...</p>
    </div>

    <div v-else style="margin-top: 32px;">
      <!-- Stats Grid -->
      <div class="admin-stats-grid">
        <div class="admin-stat-card">
          <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 16px;">
            <div style="font-size: 2rem;">🎯</div>
            <div style="background: #eff6ff; color: #3b82f6; padding: 4px 8px; border-radius: 12px; font-size: 12px; font-weight: 600;">
              CAMPAIGNS
            </div>
          </div>
          <div style="font-size: 2.5rem; font-weight: 700; color: #3b82f6; margin-bottom: 8px;">
            {{ stats.total_campaigns }}
          </div>
          <div style="color: #6b7280; font-weight: 500;">Total Campaigns</div>
          <div style="margin-top: 12px; font-size: 14px; color: #059669;">
            {{ stats.pending_campaigns || 0 }} pending approval
          </div>
        </div>

        <div class="admin-stat-card">
          <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 16px;">
            <div style="font-size: 2rem;">💰</div>
            <div style="background: #f0fdf4; color: #059669; padding: 4px 8px; border-radius: 12px; font-size: 12px; font-weight: 600;">
              DONATIONS
            </div>
          </div>
          <div style="font-size: 2.5rem; font-weight: 700; color: #059669; margin-bottom: 8px;">
            ${{ formatCurrency(stats.total_donations) }}
          </div>
          <div style="color: #6b7280; font-weight: 500;">Total Donations</div>
          <div style="margin-top: 12px; font-size: 14px; color: #3b82f6;">
            {{ stats.total_donors || 0 }} donors
          </div>
        </div>

        <div class="admin-stat-card">
          <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 16px;">
            <div style="font-size: 2rem;">👥</div>
            <div style="background: #fef3c7; color: #d97706; padding: 4px 8px; border-radius: 12px; font-size: 12px; font-weight: 600;">
              USERS
            </div>
          </div>
          <div style="font-size: 2.5rem; font-weight: 700; color: #d97706; margin-bottom: 8px;">
            {{ stats.total_users }}
          </div>
          <div style="color: #6b7280; font-weight: 500;">Total Users</div>
          <div style="margin-top: 12px; font-size: 14px; color: #059669;">
            {{ stats.active_users || 0 }} active
          </div>
        </div>

        <div class="admin-stat-card">
          <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 16px;">
            <div style="font-size: 2rem;">📊</div>
            <div style="background: #fdf2f8; color: #be185d; padding: 4px 8px; border-radius: 12px; font-size: 12px; font-weight: 600;">
              ACTIVITY
            </div>
          </div>
          <div style="font-size: 2.5rem; font-weight: 700; color: #be185d; margin-bottom: 8px;">
            {{ stats.monthly_donations || 0 }}
          </div>
          <div style="color: #6b7280; font-weight: 500;">This Month</div>
          <div style="margin-top: 12px; font-size: 14px; color: #3b82f6;">
            +{{ stats.growth_rate || 0 }}% growth
          </div>
        </div>
      </div>

      <!-- Quick Actions -->
      <div style="margin-top: 48px;">
        <h2 style="font-size: 1.5rem; font-weight: 600; color: #111827; margin-bottom: 24px;">
          🚀 Quick Actions
        </h2>
        <div class="admin-actions-grid">
          <router-link to="/admin/campaigns" class="admin-action-card">
            <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 16px;">
              <div style="font-size: 2.5rem;">📋</div>
              <div v-if="stats.pending_campaigns > 0" class="badge badge-warning">
                {{ stats.pending_campaigns }} pending
              </div>
            </div>
            <h3 style="font-size: 1.25rem; font-weight: 600; color: #111827; margin-bottom: 8px;">
              Manage Campaigns
            </h3>
            <p style="color: #6b7280; margin-bottom: 16px;">
              Review and approve campaigns
            </p>
            <div style="display: flex; align-items: center; color: #3b82f6; font-weight: 500; font-size: 14px;">
              View all campaigns →
            </div>
          </router-link>

          <router-link to="/admin/users" class="admin-action-card">
            <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 16px;">
              <div style="font-size: 2.5rem;">👥</div>
              <div class="badge badge-primary">{{ stats.total_users }}</div>
            </div>
            <h3 style="font-size: 1.25rem; font-weight: 600; color: #111827; margin-bottom: 8px;">
              Manage Users
            </h3>
            <p style="color: #6b7280; margin-bottom: 16px;">
              User accounts and permissions
            </p>
            <div style="display: flex; align-items: center; color: #3b82f6; font-weight: 500; font-size: 14px;">
              Manage users →
            </div>
          </router-link>

          <router-link to="/admin/donations" class="admin-action-card">
            <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 16px;">
              <div style="font-size: 2.5rem;">💰</div>
              <div class="badge badge-success">${{ formatCurrency(stats.total_donations) }}</div>
            </div>
            <h3 style="font-size: 1.25rem; font-weight: 600; color: #111827; margin-bottom: 8px;">
              View Donations
            </h3>
            <p style="color: #6b7280; margin-bottom: 16px;">
              Transaction history and reports
            </p>
            <div style="display: flex; align-items: center; color: #3b82f6; font-weight: 500; font-size: 14px;">
              View donations →
            </div>
          </router-link>
        </div>
      </div>

      <!-- Recent Activity -->
      <div style="margin-top: 48px;">
        <h2 style="font-size: 1.5rem; font-weight: 600; color: #111827; margin-bottom: 24px;">
          📈 Recent Activity
        </h2>
        <div class="admin-activity-grid">
          <!-- Recent Donations -->
          <div class="admin-activity-card">
            <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 20px;">
              <h3 style="font-size: 1.125rem; font-weight: 600; color: #111827;">💝 Recent Donations</h3>
              <router-link to="/admin/donations" style="color: #3b82f6; font-size: 14px; text-decoration: none;">
                View all →
              </router-link>
            </div>
            <div v-if="stats.recent_donations?.length > 0" style="display: flex; flex-direction: column; gap: 16px;">
              <div
                v-for="donation in stats.recent_donations"
                :key="donation.id"
                style="display: flex; justify-content: space-between; align-items: center; padding: 12px; background: #f9fafb; border-radius: 8px;"
              >
                <div>
                  <div style="font-weight: 600; color: #111827; margin-bottom: 4px;">
                    {{ donation.user.full_name }}
                  </div>
                  <div style="font-size: 14px; color: #6b7280;">
                    {{ donation.campaign.title }}
                  </div>
                </div>
                <div style="text-align: right;">
                  <div style="font-weight: 600; color: #059669; margin-bottom: 4px;">
                    ${{ formatCurrency(donation.amount) }}
                  </div>
                  <div style="font-size: 12px; color: #6b7280;">
                    {{ formatDate(donation.created_at) }}
                  </div>
                </div>
              </div>
            </div>
            <div v-else style="text-align: center; color: #6b7280; padding: 16px;">
              No recent donations
            </div>
          </div>

          <!-- Top Campaigns -->
          <div class="admin-activity-card">
            <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 20px;">
              <h3 style="font-size: 1.125rem; font-weight: 600; color: #111827;">🏆 Top Campaigns</h3>
              <router-link to="/admin/campaigns" style="color: #3b82f6; font-size: 14px; text-decoration: none;">
                View all →
              </router-link>
            </div>
            <div v-if="stats.top_campaigns?.length > 0" style="display: flex; flex-direction: column; gap: 16px;">
              <div
                v-for="campaign in stats.top_campaigns"
                :key="campaign.id"
                style="display: flex; justify-content: space-between; align-items: center; padding: 12px; background: #f9fafb; border-radius: 8px;"
              >
                <div>
                  <div style="font-weight: 600; color: #111827; margin-bottom: 4px;">
                    {{ campaign.title }}
                  </div>
                  <div style="font-size: 14px; color: #6b7280;">
                    {{ campaign.category.name }}
                  </div>
                </div>
                <div style="text-align: right;">
                  <div style="font-weight: 600; color: #3b82f6; margin-bottom: 4px;">
                    ${{ formatCurrency(campaign.current_amount) }}
                  </div>
                  <div class="text-xs text-gray-500">
                    {{ campaign.donors_count }} donors
                  </div>
                </div>
              </div>
            </div>
            <div v-else class="text-center text-gray-500 py-4">
              No campaigns available
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script>
import { ref, onMounted } from 'vue'
import axios from 'axios'

export default {
  name: 'AdminDashboard',
  setup() {
    const isLoading = ref(true)
    const stats = ref({
      total_campaigns: 0,
      active_campaigns: 0,
      pending_campaigns: 0,
      total_donations: 0,
      total_donors: 0,
      total_users: 0,
      recent_donations: [],
      top_campaigns: [],
    })

    const formatCurrency = (amount) => {
      return new Intl.NumberFormat('en-US').format(amount)
    }

    const formatDate = (date) => {
      return new Date(date).toLocaleDateString('en-US', {
        month: 'short',
        day: 'numeric',
      })
    }

    const fetchStats = async () => {
      isLoading.value = true
      try {
        const response = await axios.get('/admin/dashboard')
        stats.value = response.data.stats
      } catch (error) {
        console.error('Error fetching dashboard stats:', error)
      } finally {
        isLoading.value = false
      }
    }

    onMounted(() => {
      fetchStats()
    })

    return {
      isLoading,
      stats,
      formatCurrency,
      formatDate,
    }
  },
}
</script>

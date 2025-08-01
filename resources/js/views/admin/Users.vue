<template>
  <div class="container py-8">
    <!-- Header Section -->
    <div class="admin-header">
      <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 16px;">
        <div>
          <h1 style="font-size: 2.5rem; font-weight: 700; color: #111827; margin-bottom: 8px;">
            👥 User Management
          </h1>
          <p style="color: #6b7280; font-size: 1.125rem;">
            Manage user accounts and permissions
          </p>
        </div>
        <div style="display: flex; gap: 12px;">
          <router-link to="/admin" class="btn btn-secondary">
            ← Back to Dashboard
          </router-link>
          <button class="btn btn-primary">
            ➕ Add User
          </button>
        </div>
      </div>
    </div>

    <!-- User Stats -->
    <div class="admin-stats-grid" style="grid-template-columns: repeat(4, 1fr); margin-bottom: 32px;">
      <div class="admin-stat-card">
        <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 16px;">
          <div style="font-size: 2rem;">👤</div>
          <div style="background: #eff6ff; color: #3b82f6; padding: 4px 8px; border-radius: 12px; font-size: 12px; font-weight: 600;">
            TOTAL
          </div>
        </div>
        <div style="font-size: 2rem; font-weight: 700; color: #3b82f6; margin-bottom: 8px;">
          {{ users.length }}
        </div>
        <div style="color: #6b7280; font-weight: 500;">Total Users</div>
      </div>

      <div class="admin-stat-card">
        <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 16px;">
          <div style="font-size: 2rem;">✅</div>
          <div style="background: #f0fdf4; color: #059669; padding: 4px 8px; border-radius: 12px; font-size: 12px; font-weight: 600;">
            ACTIVE
          </div>
        </div>
        <div style="font-size: 2rem; font-weight: 700; color: #059669; margin-bottom: 8px;">
          {{ activeUsersCount }}
        </div>
        <div style="color: #6b7280; font-weight: 500;">Active Users</div>
      </div>

      <div class="admin-stat-card">
        <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 16px;">
          <div style="font-size: 2rem;">👨‍💼</div>
          <div style="background: #fef3c7; color: #d97706; padding: 4px 8px; border-radius: 12px; font-size: 12px; font-weight: 600;">
            ADMINS
          </div>
        </div>
        <div style="font-size: 2rem; font-weight: 700; color: #d97706; margin-bottom: 8px;">
          {{ adminUsersCount }}
        </div>
        <div style="color: #6b7280; font-weight: 500;">Admin Users</div>
      </div>

      <div class="admin-stat-card">
        <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 16px;">
          <div style="font-size: 2rem;">👥</div>
          <div style="background: #fdf2f8; color: #be185d; padding: 4px 8px; border-radius: 12px; font-size: 12px; font-weight: 600;">
            EMPLOYEES
          </div>
        </div>
        <div style="font-size: 2rem; font-weight: 700; color: #be185d; margin-bottom: 8px;">
          {{ employeeUsersCount }}
        </div>
        <div style="color: #6b7280; font-weight: 500;">Employees</div>
      </div>
    </div>

    <!-- Filters Section -->
    <div class="admin-campaigns-filters">
      <div style="display: flex; gap: 16px; align-items: center; flex-wrap: wrap;">
        <div style="display: flex; align-items: center; gap: 8px;">
          <label style="font-weight: 600; color: #374151; font-size: 14px;">Role:</label>
          <select v-model="filters.role" @change="fetchUsers" class="form-select" style="min-width: 150px;">
            <option value="">All Roles</option>
            <option value="employee">👤 Employee</option>
            <option value="admin">👨‍💼 Admin</option>
            <option value="super_admin">👑 Super Admin</option>
          </select>
        </div>

        <div style="display: flex; align-items: center; gap: 8px;">
          <label style="font-weight: 600; color: #374151; font-size: 14px;">Status:</label>
          <select v-model="filters.is_active" @change="fetchUsers" class="form-select" style="min-width: 120px;">
            <option value="">All Status</option>
            <option value="true">✅ Active</option>
            <option value="false">❌ Inactive</option>
          </select>
        </div>

        <div style="flex: 1; min-width: 200px;">
          <input
            v-model="filters.search"
            type="text"
            placeholder="🔍 Search users..."
            class="form-input"
            style="width: 100%;"
            @input="debouncedSearch"
          />
        </div>
      </div>
    </div>

    <div v-if="isLoading" style="text-align: center; padding: 48px 0;">
      <p style="color: #6b7280; font-size: 1.125rem;">Loading users...</p>
    </div>

    <div v-else-if="users.length > 0" style="display: flex; flex-direction: column; gap: 16px;">
      <div
        v-for="user in users"
        :key="user.id"
        class="admin-campaign-card"
      >
        <div style="padding: 24px;">
          <div style="display: flex; justify-content: space-between; align-items: start; gap: 24px;">
            <div style="flex: 1;">
              <!-- User Header -->
              <div style="display: flex; align-items: center; gap: 16px; margin-bottom: 16px;">
                <div style="width: 60px; height: 60px; background: linear-gradient(135deg, #3b82f6, #8b5cf6); border-radius: 50%; display: flex; align-items: center; justify-content: center; color: white; font-weight: 700; font-size: 1.25rem;">
                  {{ user.first_name.charAt(0) }}{{ user.last_name.charAt(0) }}
                </div>
                <div style="flex: 1;">
                  <h3 style="font-size: 1.25rem; font-weight: 600; color: #111827; margin-bottom: 4px;">
                    {{ user.first_name }} {{ user.last_name }}
                  </h3>
                  <p style="color: #6b7280; margin-bottom: 4px;">{{ user.email }}</p>
                  <p style="font-size: 12px; color: #9ca3af;">ID: {{ user.employee_id }}</p>
                </div>
                <div style="display: flex; gap: 8px; align-items: center;">
                  <span
                    class="badge"
                    :class="{
                      'badge-primary': user.role === 'super_admin',
                      'badge-success': user.role === 'admin',
                      'badge-gray': user.role === 'employee'
                    }"
                    style="font-size: 12px; font-weight: 600;"
                  >
                    {{ getRoleIcon(user.role) }} {{ user.role.replace('_', ' ').toUpperCase() }}
                  </span>
                  <span
                    class="badge"
                    :class="{
                      'badge-success': user.is_active,
                      'badge-danger': !user.is_active
                    }"
                    style="font-size: 12px; font-weight: 600;"
                  >
                    {{ user.is_active ? '✅ ACTIVE' : '❌ INACTIVE' }}
                  </span>
                </div>
              </div>

              <!-- User Details Grid -->
              <div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 16px; margin-bottom: 16px;">
                <div style="background: #f9fafb; padding: 12px; border-radius: 8px;">
                  <div style="font-size: 12px; color: #6b7280; font-weight: 600; margin-bottom: 4px;">DEPARTMENT</div>
                  <div style="color: #111827; font-weight: 500;">{{ user.department || 'Not specified' }}</div>
                </div>
                <div style="background: #f9fafb; padding: 12px; border-radius: 8px;">
                  <div style="font-size: 12px; color: #6b7280; font-weight: 600; margin-bottom: 4px;">JOB TITLE</div>
                  <div style="color: #111827; font-weight: 500;">{{ user.job_title || 'Not specified' }}</div>
                </div>
                <div style="background: #f9fafb; padding: 12px; border-radius: 8px;">
                  <div style="font-size: 12px; color: #6b7280; font-weight: 600; margin-bottom: 4px;">LAST LOGIN</div>
                  <div style="color: #111827; font-weight: 500;">{{ formatDate(user.last_login_at) || 'Never' }}</div>
                </div>
              </div>
            </div>

            <!-- Action Buttons -->
            <div style="display: flex; flex-direction: column; gap: 8px; min-width: 140px;">
              <button
                @click="viewUserDetails(user)"
                class="btn btn-secondary"
                style="font-size: 14px; padding: 8px 16px;"
              >
                👁️ View Details
              </button>

              <button
                @click="toggleUserStatus(user)"
                :class="user.is_active ? 'btn btn-danger' : 'btn btn-success'"
                style="font-size: 14px; padding: 8px 16px;"
              >
                {{ user.is_active ? '❌ Deactivate' : '✅ Activate' }}
              </button>

              <button
                v-if="user.role !== 'super_admin'"
                @click="editUserRole(user)"
                class="btn btn-primary"
                style="font-size: 14px; padding: 8px 16px;"
              >
                🔧 Edit Role
              </button>
            </div>
          </div>
        </div>
      </div>
    </div>

    <div v-else style="text-align: center; padding: 48px 0;">
      <div style="font-size: 4rem; margin-bottom: 16px;">👥</div>
      <h3 style="font-size: 1.25rem; font-weight: 600; color: #111827; margin-bottom: 8px;">
        No users found
      </h3>
      <p style="color: #6b7280; margin-bottom: 24px;">
        No users match your current filters.
      </p>
      <button class="btn btn-primary">
        ➕ Add First User
      </button>
    </div>
  </div>
</template>

<script>
import { ref, computed, onMounted } from 'vue'
import axios from 'axios'

export default {
  name: 'AdminUsers',
  setup() {
    const isLoading = ref(true)
    const users = ref([])
    const filters = ref({
      role: '',
      is_active: '',
      search: '',
    })

    let searchTimeout = null

    // Computed properties for user statistics
    const activeUsersCount = computed(() => {
      return users.value.filter(user => user.is_active).length
    })

    const adminUsersCount = computed(() => {
      return users.value.filter(user => user.role === 'admin' || user.role === 'super_admin').length
    })

    const employeeUsersCount = computed(() => {
      return users.value.filter(user => user.role === 'employee').length
    })

    const debouncedSearch = () => {
      clearTimeout(searchTimeout)
      searchTimeout = setTimeout(() => {
        fetchUsers()
      }, 500)
    }

    const fetchUsers = async () => {
      isLoading.value = true
      try {
        const params = { ...filters.value }
        Object.keys(params).forEach(key => {
          if (params[key] === '') delete params[key]
        })

        const response = await axios.get('/admin/users', { params })
        users.value = response.data.users
      } catch (error) {
        console.error('Error fetching users:', error)
      } finally {
        isLoading.value = false
      }
    }

    const toggleUserStatus = async (user) => {
      try {
        await axios.put(`/admin/users/${user.id}/status`, {
          is_active: !user.is_active,
        })
        user.is_active = !user.is_active
      } catch (error) {
        console.error('Error updating user status:', error)
      }
    }

    const getRoleIcon = (role) => {
      switch (role) {
        case 'super_admin':
          return '👑'
        case 'admin':
          return '👨‍💼'
        case 'employee':
          return '👤'
        default:
          return '👤'
      }
    }

    const formatDate = (date) => {
      if (!date) return null
      return new Date(date).toLocaleDateString('en-US', {
        year: 'numeric',
        month: 'short',
        day: 'numeric',
      })
    }

    const viewUserDetails = (user) => {
      // TODO: Implement user details modal or page
      console.log('View user details:', user)
    }

    const editUserRole = (user) => {
      // TODO: Implement role editing modal
      console.log('Edit user role:', user)
    }

    onMounted(() => {
      fetchUsers()
    })

    return {
      isLoading,
      users,
      filters,
      activeUsersCount,
      adminUsersCount,
      employeeUsersCount,
      debouncedSearch,
      fetchUsers,
      toggleUserStatus,
      getRoleIcon,
      formatDate,
      viewUserDetails,
      editUserRole,
    }
  },
}
</script>

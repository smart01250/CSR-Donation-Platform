<template>
  <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="mb-8">
      <h1 class="text-3xl font-bold text-gray-900">Profile Settings</h1>
      <p class="mt-2 text-gray-600">
        Manage your account information and preferences
      </p>
    </div>

    <div class="space-y-6">
      <!-- Profile Information -->
      <div class="card">
        <div class="card-header">
          <h2 class="text-lg font-medium text-gray-900">Profile Information</h2>
        </div>
        <div class="card-body">
          <form @submit.prevent="updateProfile" class="space-y-4">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
              <div>
                <label for="first_name" class="block text-sm font-medium text-gray-700">
                  First Name
                </label>
                <input
                  id="first_name"
                  v-model="profileForm.first_name"
                  type="text"
                  class="form-input mt-1"
                />
              </div>
              <div>
                <label for="last_name" class="block text-sm font-medium text-gray-700">
                  Last Name
                </label>
                <input
                  id="last_name"
                  v-model="profileForm.last_name"
                  type="text"
                  class="form-input mt-1"
                />
              </div>
            </div>

            <div>
              <label for="email" class="block text-sm font-medium text-gray-700">
                Email Address
              </label>
              <input
                id="email"
                :value="authStore.user?.email"
                type="email"
                disabled
                class="form-input mt-1 bg-gray-50"
              />
              <p class="mt-1 text-sm text-gray-500">
                Email address cannot be changed
              </p>
            </div>

            <div>
              <label for="phone" class="block text-sm font-medium text-gray-700">
                Phone Number
              </label>
              <input
                id="phone"
                v-model="profileForm.phone"
                type="tel"
                class="form-input mt-1"
              />
            </div>

            <div class="flex justify-end">
              <button
                type="submit"
                :disabled="isUpdatingProfile"
                class="btn-primary"
              >
                <span v-if="isUpdatingProfile" class="spinner mr-2"></span>
                {{ isUpdatingProfile ? 'Updating...' : 'Update Profile' }}
              </button>
            </div>
          </form>
        </div>
      </div>

      <!-- Change Password -->
      <div class="card">
        <div class="card-header">
          <h2 class="text-lg font-medium text-gray-900">Change Password</h2>
        </div>
        <div class="card-body">
          <form @submit.prevent="changePassword" class="space-y-4">
            <div>
              <label for="current_password" class="block text-sm font-medium text-gray-700">
                Current Password
              </label>
              <input
                id="current_password"
                v-model="passwordForm.current_password"
                type="password"
                class="form-input mt-1"
              />
            </div>

            <div>
              <label for="password" class="block text-sm font-medium text-gray-700">
                New Password
              </label>
              <input
                id="password"
                v-model="passwordForm.password"
                type="password"
                class="form-input mt-1"
              />
            </div>

            <div>
              <label for="password_confirmation" class="block text-sm font-medium text-gray-700">
                Confirm New Password
              </label>
              <input
                id="password_confirmation"
                v-model="passwordForm.password_confirmation"
                type="password"
                class="form-input mt-1"
              />
            </div>

            <div class="flex justify-end">
              <button
                type="submit"
                :disabled="isChangingPassword"
                class="btn-primary"
              >
                <span v-if="isChangingPassword" class="spinner mr-2"></span>
                {{ isChangingPassword ? 'Changing...' : 'Change Password' }}
              </button>
            </div>
          </form>
        </div>
      </div>

      <!-- Account Information -->
      <div class="card">
        <div class="card-header">
          <h2 class="text-lg font-medium text-gray-900">Account Information</h2>
        </div>
        <div class="card-body">
          <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
              <div class="text-sm text-gray-500">Employee ID</div>
              <div class="font-medium">{{ authStore.user?.employee_id }}</div>
            </div>
            <div>
              <div class="text-sm text-gray-500">Department</div>
              <div class="font-medium">{{ authStore.user?.department || 'Not specified' }}</div>
            </div>
            <div>
              <div class="text-sm text-gray-500">Job Title</div>
              <div class="font-medium">{{ authStore.user?.job_title || 'Not specified' }}</div>
            </div>
            <div>
              <div class="text-sm text-gray-500">Role</div>
              <div class="font-medium capitalize">{{ authStore.user?.role }}</div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script>
import { ref, onMounted } from 'vue'
import { useAuthStore } from '../../stores/auth'

export default {
  name: 'Profile',
  setup() {
    const authStore = useAuthStore()
    const isUpdatingProfile = ref(false)
    const isChangingPassword = ref(false)

    const profileForm = ref({
      first_name: '',
      last_name: '',
      phone: '',
    })

    const passwordForm = ref({
      current_password: '',
      password: '',
      password_confirmation: '',
    })

    const updateProfile = async () => {
      isUpdatingProfile.value = true
      try {
        const result = await authStore.updateProfile(profileForm.value)
        if (result.success) {
          // Show success message
          console.log('Profile updated successfully')
        }
      } catch (error) {
        console.error('Error updating profile:', error)
      } finally {
        isUpdatingProfile.value = false
      }
    }

    const changePassword = async () => {
      isChangingPassword.value = true
      try {
        const result = await authStore.changePassword(passwordForm.value)
        if (result.success) {
          // Clear form and show success
          passwordForm.value = {
            current_password: '',
            password: '',
            password_confirmation: '',
          }
          console.log('Password changed successfully')
        }
      } catch (error) {
        console.error('Error changing password:', error)
      } finally {
        isChangingPassword.value = false
      }
    }

    onMounted(() => {
      // Initialize form with current user data
      if (authStore.user) {
        profileForm.value = {
          first_name: authStore.user.first_name || '',
          last_name: authStore.user.last_name || '',
          phone: authStore.user.phone || '',
        }
      }
    })

    return {
      authStore,
      profileForm,
      passwordForm,
      isUpdatingProfile,
      isChangingPassword,
      updateProfile,
      changePassword,
    }
  },
}
</script>

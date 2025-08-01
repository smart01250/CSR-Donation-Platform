import { defineStore } from 'pinia'
import axios from 'axios'

export const useAuthStore = defineStore('auth', {
  state: () => ({
    user: null,
    token: null,
    isLoading: false,
  }),

  getters: {
    isAuthenticated: (state) => !!state.token,
    isAdmin: (state) => state.user?.role === 'admin' || state.user?.role === 'super_admin',
    fullName: (state) => state.user?.full_name || '',
  },

  actions: {
    async login(credentials) {
      this.isLoading = true
      try {
        const response = await axios.post('/login', credentials)
        const { user, token } = response.data

        this.user = user
        this.token = token

        localStorage.setItem('auth_token', token)
        localStorage.setItem('user', JSON.stringify(user))

        axios.defaults.headers.common['Authorization'] = `Bearer ${token}`

        return { success: true }
      } catch (error) {
        return {
          success: false,
          message: error.response?.data?.message || 'Login failed',
        }
      } finally {
        this.isLoading = false
      }
    },

    async logout() {
      try {
        await axios.post('/logout')
      } catch (error) {
        console.error('Logout error:', error)
      }

      this.user = null
      this.token = null

      localStorage.removeItem('auth_token')
      localStorage.removeItem('user')

      delete axios.defaults.headers.common['Authorization']
    },

    async fetchUser() {
      try {
        const response = await axios.get('/user')
        this.user = response.data.user

        localStorage.setItem('user', JSON.stringify(this.user))

        return { success: true }
      } catch (error) {
        this.logout()
        return { success: false }
      }
    },

    async updateProfile(profileData) {
      this.isLoading = true
      try {
        const response = await axios.put('/user/profile', profileData)
        this.user = response.data.user

        localStorage.setItem('user', JSON.stringify(this.user))

        return {
          success: true,
          message: response.data.message,
        }
      } catch (error) {
        return {
          success: false,
          message: error.response?.data?.message || 'Profile update failed',
        }
      } finally {
        this.isLoading = false
      }
    },

    async changePassword(passwordData) {
      this.isLoading = true
      try {
        const response = await axios.put('/user/password', passwordData)
        return {
          success: true,
          message: response.data.message,
        }
      } catch (error) {
        return {
          success: false,
          message: error.response?.data?.message || 'Password change failed',
          errors: error.response?.data?.errors || {},
        }
      } finally {
        this.isLoading = false
      }
    },

    initializeAuth() {
      const token = localStorage.getItem('auth_token')
      const user = localStorage.getItem('user')

      if (token && user) {
        this.token = token
        this.user = JSON.parse(user)
        axios.defaults.headers.common['Authorization'] = `Bearer ${token}`

        this.fetchUser()
      }
    },
  },
})

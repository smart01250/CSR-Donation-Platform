<template>
  <div class="login-container">
    <div class="login-card">
      <div style="text-align: center; margin-bottom: 32px;">
        <div style="width: 80px; height: 80px; margin: 0 auto 24px; display: flex; align-items: center; justify-content: center; border-radius: 50%; background: #eff6ff; border: 2px solid #3b82f6;">
          <span style="font-size: 2.5rem;">🏢</span>
        </div>
        <h2 style="font-size: 2rem; font-weight: 700; color: #111827; margin-bottom: 8px;">
          Welcome Back
        </h2>
        <p style="color: #6b7280; font-size: 1rem;">
          Sign in to your ACME Corp CSR Platform
        </p>
      </div>

      <form @submit.prevent="handleLogin" style="margin-bottom: 32px;">
        <div style="margin-bottom: 24px;">
          <label for="email" style="display: block; font-weight: 500; color: #374151; margin-bottom: 8px; font-size: 14px;">
            Email Address
          </label>
          <input
            id="email"
            v-model="form.email"
            name="email"
            type="email"
            autocomplete="email"
            required
            class="form-input"
            placeholder="Enter your email address"
            style="width: 100%;"
          />
        </div>

        <div style="margin-bottom: 24px;">
          <label for="password" style="display: block; font-weight: 500; color: #374151; margin-bottom: 8px; font-size: 14px;">
            Password
          </label>
          <input
            id="password"
            v-model="form.password"
            name="password"
            type="password"
            autocomplete="current-password"
            required
            class="form-input"
            placeholder="Enter your password"
            style="width: 100%;"
          />
        </div>

        <div v-if="error" style="background: #fef2f2; border: 1px solid #fecaca; border-radius: 8px; padding: 12px; margin-bottom: 24px;">
          <div style="color: #dc2626; font-size: 14px;">
            {{ error }}
          </div>
        </div>

        <button
          type="submit"
          :disabled="authStore.isLoading"
          class="btn btn-primary"
          style="width: 100%; justify-content: center; font-size: 16px; padding: 14px;"
          :style="{ opacity: authStore.isLoading ? 0.5 : 1, cursor: authStore.isLoading ? 'not-allowed' : 'pointer' }"
        >
          {{ authStore.isLoading ? 'Signing in...' : 'Sign in' }}
        </button>
      </form>

      <!-- Demo Accounts -->
      <div style="background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 12px; padding: 20px; text-align: center;">
        <h3 style="font-weight: 600; color: #374151; margin-bottom: 16px; font-size: 16px;">
          🎯 Demo Accounts
        </h3>
        <div style="display: grid; gap: 12px;">
          <div style="background: white; border-radius: 8px; padding: 12px; border: 1px solid #e5e7eb;">
            <div style="font-weight: 500; color: #3b82f6; margin-bottom: 4px;">👨‍💼 Admin Account</div>
            <div style="font-family: monospace; font-size: 14px; color: #6b7280;">
              <div>📧 admin@acme.corp</div>
              <div>🔑 password</div>
            </div>
          </div>
          <div style="background: white; border-radius: 8px; padding: 12px; border: 1px solid #e5e7eb;">
            <div style="font-weight: 500; color: #059669; margin-bottom: 4px;">👨‍💻 Employee Account</div>
            <div style="font-family: monospace; font-size: 14px; color: #6b7280;">
              <div>📧 john.doe@acme.corp</div>
              <div>🔑 password</div>
            </div>
          </div>
        </div>
        <p style="margin-top: 12px; font-size: 12px; color: #9ca3af;">
          Click to copy and paste the credentials above
        </p>
      </div>
    </div>
  </div>
</template>

<script>
import { ref } from 'vue'
import { useRouter, useRoute } from 'vue-router'
import { useAuthStore } from '../../stores/auth'

export default {
  name: 'Login',
  setup() {
    const router = useRouter()
    const route = useRoute()
    const authStore = useAuthStore()
    
    const form = ref({
      email: '',
      password: '',
    })
    
    const error = ref('')

    const handleLogin = async () => {
      error.value = ''
      
      const result = await authStore.login(form.value)
      
      if (result.success) {
        const redirectTo = route.query.redirect || '/'
        router.push(redirectTo)
      } else {
        error.value = result.message
      }
    }

    return {
      form,
      error,
      authStore,
      handleLogin,
    }
  },
}
</script>

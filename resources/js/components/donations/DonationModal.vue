<template>
  <div class="donation-modal-overlay">
    <div class="donation-modal-container">
      <div class="donation-modal-backdrop" @click="$emit('close')"></div>

      <div class="donation-modal-content">
        <!-- Modal Header -->
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px; padding-bottom: 16px; border-bottom: 1px solid #e5e7eb;">
          <h3 style="font-size: 1.5rem; font-weight: 600; color: #111827; display: flex; align-items: center; gap: 8px;">
            💝 Make a Donation
          </h3>
          <button
            @click="$emit('close')"
            style="color: #6b7280; hover: color: #374151; font-size: 1.5rem; background: none; border: none; cursor: pointer; padding: 4px;"
            type="button"
          >
            ✕
          </button>
        </div>

        <!-- Campaign Info -->
        <div style="background: #f9fafb; border-radius: 12px; padding: 16px; margin-bottom: 24px;">
          <h4 style="font-weight: 600; color: #111827; margin-bottom: 8px;">{{ campaign.title }}</h4>
          <div style="display: flex; justify-content: space-between; align-items: center;">
            <span style="color: #6b7280; font-size: 14px;">Goal: ${{ formatCurrency(campaign.goal_amount) }}</span>
            <span style="color: #059669; font-weight: 600; font-size: 14px;">Raised: ${{ formatCurrency(campaign.current_amount) }}</span>
          </div>
        </div>

        <form @submit.prevent="handleSubmit" style="display: flex; flex-direction: column; gap: 20px;">
          <!-- Amount Field -->
          <div>
            <label style="display: block; font-size: 14px; font-weight: 600; color: #374151; margin-bottom: 8px;">
              💰 Donation Amount
            </label>
            <div style="position: relative;">
              <span style="position: absolute; left: 12px; top: 50%; transform: translateY(-50%); color: #6b7280; font-weight: 600;">$</span>
              <input
                v-model="form.amount"
                type="number"
                min="5"
                max="10000"
                step="0.01"
                required
                class="form-input"
                style="padding-left: 32px; font-size: 16px; font-weight: 600;"
                placeholder="0.00"
              />
            </div>
            <p style="font-size: 12px; color: #6b7280; margin-top: 4px;">Minimum donation: $5</p>
          </div>

          <!-- Message Field -->
          <div>
            <label style="display: block; font-size: 14px; font-weight: 600; color: #374151; margin-bottom: 8px;">
              💬 Message (Optional)
            </label>
            <textarea
              v-model="form.message"
              rows="3"
              maxlength="500"
              class="form-textarea"
              style="resize: vertical;"
              placeholder="Leave a message of support..."
            ></textarea>
            <p style="font-size: 12px; color: #6b7280; margin-top: 4px;">{{ form.message?.length || 0 }}/500 characters</p>
          </div>

          <!-- Anonymous Checkbox -->
          <div style="display: flex; align-items: center; gap: 8px;">
            <input
              id="is_anonymous"
              v-model="form.is_anonymous"
              type="checkbox"
              style="width: 16px; height: 16px; accent-color: #3b82f6;"
            />
            <label for="is_anonymous" style="font-size: 14px; color: #374151; cursor: pointer;">
              🎭 Make this donation anonymous
            </label>
          </div>

          <!-- Payment Method -->
          <div>
            <label style="display: block; font-size: 14px; font-weight: 600; color: #374151; margin-bottom: 8px;">
              💳 Payment Method
            </label>
            <select v-model="form.payment_method" required class="form-input" style="width: 100%;">
              <option value="">Select payment method</option>
              <option value="stripe">💳 Credit Card (Stripe)</option>
              <option value="paypal">🅿️ PayPal</option>
              <option value="bank_transfer">🏦 Bank Transfer</option>
            </select>
          </div>

          <!-- Error Message -->
          <div v-if="error" style="background: #fef2f2; border: 1px solid #fecaca; border-radius: 8px; padding: 12px;">
            <div style="color: #dc2626; font-size: 14px; font-weight: 500;">❌ {{ error }}</div>
          </div>

          <!-- Action Buttons -->
          <div style="display: flex; gap: 12px; margin-top: 24px;">
            <button
              type="button"
              @click="$emit('close')"
              class="donation-modal-btn secondary"
              style="flex: 1;"
            >
              Cancel
            </button>
            <button
              type="submit"
              :disabled="isLoading"
              class="donation-modal-btn primary"
              style="flex: 2;"
            >
              <span v-if="isLoading">⏳</span>
              <span v-else>💝</span>
              {{ isLoading ? 'Processing...' : `Donate $${form.amount || '0'}` }}
            </button>
          </div>
        </form>
      </div>
    </div>
  </div>
</template>

<script>
import { ref } from 'vue'
import axios from 'axios'

export default {
  name: 'DonationModal',
  props: {
    campaign: {
      type: Object,
      required: true,
    },
  },
  emits: ['close', 'success'],
  setup(props, { emit }) {
    const isLoading = ref(false)
    const error = ref('')
    
    const form = ref({
      amount: '',
      message: '',
      is_anonymous: false,
      payment_method: '',
    })

    const handleSubmit = async () => {
      error.value = ''
      isLoading.value = true

      try {
        const payload = {
          campaign_id: props.campaign.id,
          ...form.value,
        }



        const response = await axios.post('/donations', payload)

        emit('success', response.data.donation)
      } catch (err) {

        error.value = err.response?.data?.message || 'Failed to process donation'
      } finally {
        isLoading.value = false
      }
    }

    const formatCurrency = (amount) => {
      return new Intl.NumberFormat('en-US', {
        minimumFractionDigits: 0,
        maximumFractionDigits: 0,
      }).format(amount || 0)
    }

    return {
      form,
      isLoading,
      error,
      handleSubmit,
      formatCurrency,
    }
  },
}
</script>

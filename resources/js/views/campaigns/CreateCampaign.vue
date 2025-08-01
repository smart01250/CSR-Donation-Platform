<template>
  <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="mb-8">
      <h1 class="text-3xl font-bold text-gray-900">Create New Campaign</h1>
      <p class="mt-2 text-gray-600">
        Start a fundraising campaign to support a cause you care about.
      </p>
    </div>

    <form @submit.prevent="handleSubmit" class="space-y-6">
      <div class="card">
        <div class="card-header">
          <h2 class="text-lg font-medium text-gray-900">Campaign Details</h2>
        </div>
        <div class="card-body space-y-6">
          <!-- Title -->
          <div>
            <label for="title" class="block text-sm font-medium text-gray-700">
              Campaign Title *
            </label>
            <input
              id="title"
              v-model="form.title"
              type="text"
              required
              class="form-input mt-1"
              placeholder="Enter a compelling title for your campaign"
            />
          </div>

          <!-- Description -->
          <div>
            <label for="description" class="block text-sm font-medium text-gray-700">
              Short Description *
            </label>
            <textarea
              id="description"
              v-model="form.description"
              rows="3"
              required
              maxlength="500"
              class="form-textarea mt-1"
              placeholder="Brief description of your campaign (max 500 characters)"
            ></textarea>
            <p class="mt-1 text-sm text-gray-500">
              {{ form.description.length }}/500 characters
            </p>
          </div>

          <!-- Full Description -->
          <div>
            <label for="full_description" class="block text-sm font-medium text-gray-700">
              Detailed Description
            </label>
            <textarea
              id="full_description"
              v-model="form.full_description"
              rows="6"
              class="form-textarea mt-1"
              placeholder="Provide detailed information about your campaign, its goals, and impact"
            ></textarea>
          </div>

          <!-- Goal Amount -->
          <div>
            <label for="goal_amount" class="block text-sm font-medium text-gray-700">
              Fundraising Goal *
            </label>
            <div class="mt-1 relative rounded-md shadow-sm">
              <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                <span class="text-gray-500 sm:text-sm">$</span>
              </div>
              <input
                id="goal_amount"
                v-model="form.goal_amount"
                type="number"
                min="1"
                step="0.01"
                required
                class="form-input pl-7"
                placeholder="0.00"
              />
            </div>
          </div>

          <!-- Category -->
          <div>
            <label for="category_id" class="block text-sm font-medium text-gray-700">
              Category *
            </label>
            <select
              id="category_id"
              v-model="form.category_id"
              required
              class="form-select mt-1"
            >
              <option value="">Select a category</option>
              <option
                v-for="category in categories"
                :key="category.id"
                :value="category.id"
              >
                {{ category.name }}
              </option>
            </select>
          </div>

          <!-- End Date -->
          <div>
            <label for="end_date" class="block text-sm font-medium text-gray-700">
              Campaign End Date
            </label>
            <input
              id="end_date"
              v-model="form.end_date"
              type="date"
              :min="tomorrow"
              class="form-input mt-1"
            />
          </div>

          <!-- Tags -->
          <div>
            <label for="tags" class="block text-sm font-medium text-gray-700">
              Tags
            </label>
            <input
              id="tags"
              v-model="tagsInput"
              type="text"
              class="form-input mt-1"
              placeholder="Enter tags separated by commas (e.g., education, community, health)"
            />
            <p class="mt-1 text-sm text-gray-500">
              Separate multiple tags with commas
            </p>
          </div>
        </div>
      </div>

      <!-- Error Message -->
      <div v-if="error" class="rounded-md bg-danger-50 p-4">
        <div class="text-sm text-danger-700">
          {{ error }}
        </div>
      </div>

      <!-- Submit Button -->
      <div class="flex justify-end space-x-4">
        <router-link
          to="/campaigns"
          class="btn-outline"
        >
          Cancel
        </router-link>
        <button
          type="submit"
          :disabled="isLoading"
          class="btn-primary"
        >
          <span v-if="isLoading" class="spinner mr-2"></span>
          {{ isLoading ? 'Creating...' : 'Create Campaign' }}
        </button>
      </div>
    </form>
  </div>
</template>

<script>
import { ref, computed, onMounted } from 'vue'
import { useRouter } from 'vue-router'
import axios from 'axios'

export default {
  name: 'CreateCampaign',
  setup() {
    const router = useRouter()
    const isLoading = ref(false)
    const error = ref('')
    const categories = ref([])
    const tagsInput = ref('')

    const form = ref({
      title: '',
      description: '',
      full_description: '',
      goal_amount: '',
      category_id: '',
      end_date: '',
    })

    const tomorrow = computed(() => {
      const date = new Date()
      date.setDate(date.getDate() + 1)
      return date.toISOString().split('T')[0]
    })

    const fetchCategories = async () => {
      try {
        const response = await axios.get('/campaigns/categories')
        categories.value = response.data.categories
      } catch (err) {
        console.error('Error fetching categories:', err)
      }
    }

    const handleSubmit = async () => {
      error.value = ''
      isLoading.value = true

      try {
        const payload = {
          ...form.value,
          tags: tagsInput.value ? tagsInput.value.split(',').map(tag => tag.trim()) : [],
        }



        const response = await axios.post('/campaigns', payload)

        // Redirect to campaigns list with success message
        router.push({
          name: 'campaigns',
          query: { message: 'Campaign created successfully and is pending approval' }
        })
      } catch (err) {

        error.value = err.response?.data?.message || 'Failed to create campaign'
      } finally {
        isLoading.value = false
      }
    }

    onMounted(() => {
      fetchCategories()
    })

    return {
      form,
      categories,
      tagsInput,
      isLoading,
      error,
      tomorrow,
      handleSubmit,
    }
  },
}
</script>

<template>
  <v-container>
    <v-row justify="center">
      <v-col cols="12" md="8" lg="6">
        <v-card class="pa-6">
          <v-card-title class="text-h4 mb-4">
            Add New Product
          </v-card-title>
          
          <v-form @submit.prevent="submitProduct">
            <v-text-field
              v-model="formData.name"
              label="Product Name"
              required
              variant="outlined"
              class="mb-3"
            />
            
            <v-textarea
              v-model="formData.description"
              label="Description"
              required
              variant="outlined"
              rows="3"
              class="mb-3"
            />
            
            <v-row>
              <v-col cols="6">
                <v-text-field
                  v-model="formData.price"
                  label="Price"
                  type="number"
                  step="0.01"
                  required
                  variant="outlined"
                  class="mb-3"
                />
              </v-col>
              
              <v-col cols="6">
                <v-text-field
                  v-model="formData.quantity"
                  label="Quantity"
                  type="number"
                  required
                  variant="outlined"
                  class="mb-3"
                />
              </v-col>
            </v-row>
            
            <v-row>
              <v-col cols="6">
                <v-text-field
                  v-model="formData.category"
                  label="Category"
                  required
                  variant="outlined"
                  class="mb-3"
                />
              </v-col>
              
              <v-col cols="6">
                <v-text-field
                  v-model="formData.sku"
                  label="SKU"
                  required
                  variant="outlined"
                  class="mb-3"
                />
              </v-col>
            </v-row>
            
            <v-switch
              v-model="formData.is_active"
              label="Active Product"
              color="success"
              inset
              class="mb-4"
            />
            
            <v-row>
              <v-col cols="12" class="d-flex justify-end gap-2">
                <v-btn
                  color="grey"
                  variant="outlined"
                  @click="resetForm"
                  :disabled="loading"
                >
                  Reset
                </v-btn>
                <v-btn
                  color="primary"
                  type="submit"
                  :loading="loading"
                >
                  Add Product
                </v-btn>
              </v-col>
            </v-row>
          </v-form>
        </v-card>
      </v-col>
    </v-row>
    
    <!-- Success/Error Messages -->
    <v-snackbar
      v-model="snackbar.show"
      :color="snackbar.color"
      :timeout="5000"
      top
    >
      {{ snackbar.message }}
      <template v-slot:actions>
        <v-btn
          color="white"
          variant="text"
          @click="snackbar.show = false"
        >
          Close
        </v-btn>
      </template>
    </v-snackbar>
  </v-container>
</template>

<script setup>
import { ref, reactive } from 'vue'
import axios from 'axios'

const loading = ref(false)

const formData = reactive({
  name: '',
  description: '',
  price: '',
  quantity: '',
  category: '',
  sku: '',
  is_active: true
})

const snackbar = reactive({
  show: false,
  message: '',
  color: 'success'
})

const submitProduct = async () => {
  loading.value = true
  
  console.log('Submitting product:', formData)
  
  try {
    const response = await axios.post('http://localhost/add_product_to_inventory.php', formData, {
      headers: {
        'Content-Type': 'application/json'
      }
    })
    
    console.log('Response:', response.data)
    
    if (response.data.success) {
      showMessage('Product added successfully!', 'success')
      resetForm()
    } else {
      showMessage('Error: ' + response.data.error, 'error')
    }
  } catch (error) {
    console.error('Error:', error)
    showMessage('Error: ' + (error.response?.data?.error || error.message), 'error')
  } finally {
    loading.value = false
  }
}

const resetForm = () => {
  Object.assign(formData, {
    name: '',
    description: '',
    price: '',
    quantity: '',
    category: '',
    sku: '',
    is_active: true
  })
}

const showMessage = (message, color = 'success') => {
  snackbar.message = message
  snackbar.color = color
  snackbar.show = true
}
</script>

<style scoped>
.v-card {
  box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
}

.gap-2 {
  gap: 8px;
}
</style>

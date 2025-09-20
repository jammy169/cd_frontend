<template>
  <v-container>
    <v-row justify="center">
      <v-col cols="12" md="8" lg="6">
        <v-card class="pa-6">
          <v-card-title class="text-h4 mb-4">
            Add New Product
          </v-card-title>
          
          <v-form ref="form" v-model="valid" @submit.prevent="submitProduct">
            <v-row>
              <v-col cols="12">
                <v-text-field
                  v-model="product.name"
                  label="Product Name"
                  :rules="nameRules"
                  required
                  variant="outlined"
                />
              </v-col>
              
              <v-col cols="12">
                <v-textarea
                  v-model="product.description"
                  label="Description"
                  :rules="descriptionRules"
                  required
                  variant="outlined"
                  rows="3"
                />
              </v-col>
              
              <v-col cols="6">
                <v-text-field
                  v-model="product.price"
                  label="Price"
                  type="number"
                  step="0.01"
                  :rules="priceRules"
                  required
                  variant="outlined"
                  prefix="$"
                />
              </v-col>
              
              <v-col cols="6">
                <v-text-field
                  v-model="product.quantity"
                  label="Quantity"
                  type="number"
                  :rules="quantityRules"
                  required
                  variant="outlined"
                />
              </v-col>
              
              <v-col cols="6">
                <v-text-field
                  v-model="product.category"
                  label="Category"
                  :rules="categoryRules"
                  required
                  variant="outlined"
                />
              </v-col>
              
              <v-col cols="6">
                <v-text-field
                  v-model="product.sku"
                  label="SKU"
                  :rules="skuRules"
                  required
                  variant="outlined"
                />
              </v-col>
              
              <v-col cols="12">
                <v-switch
                  v-model="product.is_active"
                  label="Active Product"
                  color="success"
                  inset
                />
              </v-col>
            </v-row>
            
            <v-row class="mt-4">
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
                  :disabled="!valid"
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

// Form validation
const valid = ref(false)
const loading = ref(false)
const form = ref(null)

// Product data
const product = reactive({
  name: '',
  description: '',
  price: '',
  quantity: '',
  category: '',
  sku: '',
  is_active: true
})

// Snackbar for messages
const snackbar = reactive({
  show: false,
  message: '',
  color: 'success'
})

// Validation rules
const nameRules = [
  v => !!v || 'Name is required',
  v => (v && v.length >= 2) || 'Name must be at least 2 characters'
]

const descriptionRules = [
  v => !!v || 'Description is required',
  v => (v && v.length >= 10) || 'Description must be at least 10 characters'
]

const priceRules = [
  v => !!v || 'Price is required',
  v => !isNaN(v) || 'Price must be a number',
  v => parseFloat(v) > 0 || 'Price must be greater than 0'
]

const quantityRules = [
  v => !!v || 'Quantity is required',
  v => !isNaN(v) || 'Quantity must be a number',
  v => parseInt(v) >= 0 || 'Quantity must be 0 or greater'
]

const categoryRules = [
  v => !!v || 'Category is required',
  v => (v && v.length >= 2) || 'Category must be at least 2 characters'
]

const skuRules = [
  v => !!v || 'SKU is required',
  v => (v && v.length >= 3) || 'SKU must be at least 3 characters'
]

// Methods
const submitProduct = async () => {
  if (!valid.value) return
  
  loading.value = true
  
  // Debug: Log the data being sent
  const productData = {
    name: product.name,
    description: product.description,
    price: parseFloat(product.price),
    quantity: parseInt(product.quantity),
    category: product.category,
    sku: product.sku,
    is_active: product.is_active
  }
  
  console.log('Sending product data:', productData)
  
  try {
    const response = await axios.post('http://localhost/add_product.php', productData)
    
    if (response.data.success) {
      showMessage('Product added successfully!', 'success')
      resetForm()
    } else {
      showMessage('Failed to add product: ' + response.data.error, 'error')
    }
  } catch (error) {
    console.error('Error adding product:', error)
    let errorMessage = 'Failed to add product'
    
    if (error.response && error.response.data) {
      errorMessage = error.response.data.error || errorMessage
    } else if (error.message) {
      errorMessage = error.message
    }
    
    showMessage(errorMessage, 'error')
  } finally {
    loading.value = false
  }
}

const resetForm = () => {
  Object.assign(product, {
    name: '',
    description: '',
    price: '',
    quantity: '',
    category: '',
    sku: '',
    is_active: true
  })
  
  // Reset form validation
  if (form.value) {
    form.value.resetValidation()
  }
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

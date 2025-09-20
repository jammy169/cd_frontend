<template>
  <v-container>
    <v-row>
      <v-col cols="12">
        <v-card>
          <v-card-title class="d-flex justify-space-between align-center">
            <span class="text-h5">Product Inventory</span>
            <v-btn
              color="primary"
              @click="refreshProducts"
              :loading="loading"
            >
              <v-icon left>mdi-refresh</v-icon>
              Refresh
            </v-btn>
          </v-card-title>
          
          <v-card-text>
            <v-alert
              v-if="error"
              type="error"
              class="mb-4"
            >
              {{ error }}
            </v-alert>
            
            <v-data-table
              :headers="headers"
              :items="products"
              :loading="loading"
              class="elevation-1"
            >
              <template v-slot:item.price="{ item }">
                ${{ parseFloat(item.price).toFixed(2) }}
              </template>
              
              <template v-slot:item.is_active="{ item }">
                <v-chip
                  :color="item.is_active ? 'success' : 'error'"
                  small
                >
                  {{ item.is_active ? 'Active' : 'Inactive' }}
                </v-chip>
              </template>
              
              <template v-slot:item.created_at="{ item }">
                {{ formatDate(item.created_at) }}
              </template>
              
              <template v-slot:item.updated_at="{ item }">
                {{ formatDate(item.updated_at) }}
              </template>
              
              <template v-slot:item.actions="{ item }">
                <v-btn
                  color="primary"
                  size="small"
                  @click="editProduct(item)"
                  class="mr-2"
                >
                  <v-icon>mdi-pencil</v-icon>
                </v-btn>
                <v-btn
                  color="error"
                  size="small"
                  @click="deleteProduct(item)"
                >
                  <v-icon>mdi-delete</v-icon>
                </v-btn>
              </template>
            </v-data-table>
          </v-card-text>
        </v-card>
      </v-col>
    </v-row>
  </v-container>
</template>

<script setup>
import { ref, onMounted } from 'vue'
import axios from 'axios'

const products = ref([])
const loading = ref(false)
const error = ref('')

const headers = [
  { title: 'ID', key: 'id', sortable: true },
  { title: 'Name', key: 'name', sortable: true },
  { title: 'Description', key: 'description', sortable: false },
  { title: 'Price', key: 'price', sortable: true },
  { title: 'Quantity', key: 'quantity', sortable: true },
  { title: 'Category', key: 'category', sortable: true },
  { title: 'SKU', key: 'sku', sortable: true },
  { title: 'Status', key: 'is_active', sortable: true },
  { title: 'Created', key: 'created_at', sortable: true },
  { title: 'Updated', key: 'updated_at', sortable: true },
  { title: 'Actions', key: 'actions', sortable: false }
]

const fetchProducts = async () => {
  loading.value = true
  error.value = ''
  
  try {
    const response = await axios.get('http://localhost/get_products.php')
    
    if (response.data.success) {
      products.value = response.data.products
    } else {
      error.value = response.data.error || 'Failed to fetch products'
    }
  } catch (err) {
    console.error('Error fetching products:', err)
    error.value = 'Failed to fetch products: ' + err.message
  } finally {
    loading.value = false
  }
}

const refreshProducts = () => {
  fetchProducts()
}

// Expose the refresh function to parent components
defineExpose({
  refreshProducts
})

const formatDate = (dateString) => {
  if (!dateString) return ''
  const date = new Date(dateString)
  return date.toLocaleDateString() + ' ' + date.toLocaleTimeString()
}

const editProduct = (product) => {
  console.log('Edit product clicked:', product)
  // Emit event to parent component
  emit('edit-product', product)
}

const deleteProduct = async (product) => {
  console.log('Attempting to delete product:', product)
  
  if (confirm(`Are you sure you want to delete "${product.name}"?`)) {
    try {
      console.log('Sending delete request for product ID:', product.id)
      
      const response = await axios.post('http://localhost/delete_product.php', {
        id: product.id
      }, {
        headers: {
          'Content-Type': 'application/json'
        }
      })
      
      console.log('Delete response:', response.data)
      
      if (response.data.success) {
        // Refresh the product list
        fetchProducts()
        // Emit success event
        emit('product-deleted', product.name)
      } else {
        error.value = response.data.error || 'Failed to delete product'
      }
    } catch (err) {
      console.error('Error deleting product:', err)
      error.value = 'Failed to delete product: ' + err.message
    }
  }
}

// Define emits
const emit = defineEmits(['edit-product', 'product-deleted'])

onMounted(() => {
  fetchProducts()
})
</script>

<style scoped>
.v-data-table {
  background: transparent;
}
</style>

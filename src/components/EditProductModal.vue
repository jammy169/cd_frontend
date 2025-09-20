<template>
  <v-dialog v-model="show" max-width="600px" persistent>
    <v-card>
      <v-card-title class="text-h5">
        Edit Product
      </v-card-title>
      
      <v-card-text>
        <v-form ref="form" v-model="valid">
          <v-text-field
            v-model="product.name"
            label="Product Name"
            required
            variant="outlined"
            class="mb-3"
          />
          
          <v-textarea
            v-model="product.description"
            label="Description"
            required
            variant="outlined"
            rows="3"
            class="mb-3"
          />
          
          <v-row>
            <v-col cols="6">
              <v-text-field
                v-model="product.price"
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
                v-model="product.quantity"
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
                v-model="product.category"
                label="Category"
                required
                variant="outlined"
                class="mb-3"
              />
            </v-col>
            
            <v-col cols="6">
              <v-text-field
                v-model="product.sku"
                label="SKU"
                required
                variant="outlined"
                class="mb-3"
              />
            </v-col>
          </v-row>
          
          <v-switch
            v-model="product.is_active"
            label="Active Product"
            color="success"
            inset
            class="mb-4"
          />
        </v-form>
      </v-card-text>
      
      <v-card-actions>
        <v-spacer></v-spacer>
        <v-btn
          color="grey"
          variant="text"
          @click="closeModal"
          :disabled="loading"
        >
          Cancel
        </v-btn>
        <v-btn
          color="primary"
          @click="updateProduct"
          :loading="loading"
          :disabled="!valid"
        >
          Update Product
        </v-btn>
      </v-card-actions>
    </v-card>
  </v-dialog>
</template>

<script setup>
import { ref, reactive, watch } from 'vue'
import axios from 'axios'

const props = defineProps({
  modelValue: Boolean,
  product: Object
})

const emit = defineEmits(['update:modelValue', 'product-updated'])

const show = ref(false)
const loading = ref(false)
const valid = ref(false)

const product = reactive({
  id: '',
  name: '',
  description: '',
  price: '',
  quantity: '',
  category: '',
  sku: '',
  is_active: true
})

// Watch for changes in the product prop
watch(() => props.product, (newProduct) => {
  if (newProduct) {
    Object.assign(product, newProduct)
  }
}, { immediate: true })

// Watch for modal visibility
watch(() => props.modelValue, (newValue) => {
  show.value = newValue
})

const closeModal = () => {
  emit('update:modelValue', false)
}

const updateProduct = async () => {
  loading.value = true
  
  try {
    const response = await axios.post('http://localhost/edit_product.php', product, {
      headers: {
        'Content-Type': 'application/json'
      }
    })
    
    if (response.data.success) {
      emit('product-updated', product.name)
      closeModal()
    } else {
      alert('Error: ' + response.data.error)
    }
  } catch (error) {
    console.error('Error updating product:', error)
    alert('Error: ' + (error.response?.data?.error || error.message))
  } finally {
    loading.value = false
  }
}
</script>

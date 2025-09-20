<template>
  <div class="data-table-container">
    <!-- Header with Add Product Button -->
    <div class="table-header">
      <h2 class="table-title">Product Inventory</h2>
      <v-btn
        color="primary"
        variant="elevated"
        size="large"
        @click="showAddModal = true"
        class="add-product-btn"
      >
        <v-icon left>mdi-plus</v-icon>
        Add Product
      </v-btn>
    </div>



         <!-- Data Table -->
     <v-data-table
       :headers="headers"
       :items="products"
       :items-per-page="10"
       class="custom-data-table"
     />

    <!-- Add/Edit Product Modal -->
    <v-dialog
      v-model="showAddModal"
      max-width="600px"
      persistent
    >
      <v-card class="modal-card">
        <v-card-title class="modal-title">
          <v-icon left>mdi-plus-circle</v-icon>
          {{ isEditing ? 'Edit Product' : 'Add New Product' }}
        </v-card-title>

        <v-card-text>
          <v-form ref="productForm" v-model="formValid">
            <v-row>
              <v-col cols="12" md="6">
                <v-text-field
                  v-model="newProduct.name"
                  label="Product Name"
                  :rules="[rules.required]"
                  variant="outlined"
                  density="comfortable"
                />
              </v-col>
              <v-col cols="12" md="6">
                <v-text-field
                  v-model="newProduct.sku"
                  label="SKU"
                  :rules="[rules.required]"
                  variant="outlined"
                  density="comfortable"
                />
              </v-col>
              <v-col cols="12">
                <v-textarea
                  v-model="newProduct.description"
                  label="Description"
                  :rules="[rules.required]"
                  variant="outlined"
                  density="comfortable"
                  rows="3"
                />
              </v-col>
              <v-col cols="12" md="6">
                <v-text-field
                  v-model.number="newProduct.price"
                  label="Price (₱)"
                  :rules="[rules.required, rules.price]"
                  variant="outlined"
                  density="comfortable"
                  type="number"
                  min="0"
                  step="0.01"
                />
              </v-col>
              <v-col cols="12" md="6">
                <v-text-field
                  v-model.number="newProduct.quantity"
                  label="Quantity"
                  :rules="[rules.required, rules.quantity]"
                  variant="outlined"
                  density="comfortable"
                  type="number"
                  min="0"
                />
              </v-col>
              <v-col cols="12" md="6">
                <v-select
                  v-model="newProduct.category"
                  label="Category"
                  :items="categories"
                  :rules="[rules.required]"
                  variant="outlined"
                  density="comfortable"
                />
              </v-col>
              <v-col cols="12" md="6">
                <v-switch
                  v-model="newProduct.is_active"
                  label="Active Status"
                  color="success"
                  hide-details
                />
              </v-col>
            </v-row>
          </v-form>
        </v-card-text>

        <v-card-actions class="modal-actions">
          <v-spacer />
          <v-btn
            variant="outlined"
            @click="closeModal"
            class="cancel-btn"
          >
            Cancel
          </v-btn>
          <v-btn
            color="primary"
            variant="elevated"
            @click="saveProduct"
            :loading="saving"
            :disabled="!formValid"
            class="save-btn"
          >
            <v-icon left>mdi-content-save</v-icon>
            {{ isEditing ? 'Update' : 'Save' }}
          </v-btn>
        </v-card-actions>
      </v-card>
    </v-dialog>

    <!-- Delete Confirmation Dialog -->
    <v-dialog
      v-model="showDeleteDialog"
      max-width="400px"
    >
      <v-card class="delete-card">
        <v-card-title class="delete-title">
          <v-icon left color="error">mdi-alert-circle</v-icon>
          Confirm Delete
        </v-card-title>
        <v-card-text>
          Are you sure you want to delete "{{ productToDelete?.name }}"? This action cannot be undone.
        </v-card-text>
        <v-card-actions>
          <v-spacer />
          <v-btn
            variant="outlined"
            @click="showDeleteDialog = false"
          >
            Cancel
          </v-btn>
          <v-btn
            color="error"
            variant="elevated"
            @click="confirmDelete"
            :loading="deleting"
          >
            Delete
          </v-btn>
        </v-card-actions>
      </v-card>
    </v-dialog>
  </div>
</template>

<script setup>
import { ref, reactive } from 'vue'


const showAddModal = ref(false)
const showDeleteDialog = ref(false)
const formValid = ref(false)
const saving = ref(false)
const deleting = ref(false)
const isEditing = ref(false)
const editingIndex = ref(-1)
const productToDelete = ref(null)
const productForm = ref(null)

const headers = [
  { title: 'NAME', key: 'name', sortable: true },
  { title: 'DESCRIPTION', key: 'description', sortable: true },
  { title: 'PRICE', key: 'price', sortable: true },
  { title: 'QUANTITY', key: 'quantity', sortable: true },
  { title: 'CATEGORY', key: 'category', sortable: true },
  { title: 'SKU', key: 'sku', sortable: true },
  { title: 'IS_ACTIVE', key: 'is_active', sortable: true },
  { title: 'CREATED_AT', key: 'created_at', sortable: true },
  { title: 'UPDATED_AT', key: 'updated_at', sortable: true }
]

const categories = ['HOODIE', 'SHIRT', 'PANTS', 'SHOES', 'ACCESSORIES']

const rules = {
  required: v => !!v || 'This field is required',
  price: v => v > 0 || 'Price must be greater than 0',
  quantity: v => v >= 0 || 'Quantity must be 0 or greater'
}

const newProduct = reactive({
  name: '',
  description: '',
  price: 0,
  quantity: 0,
  category: '',
  sku: '',
  is_active: true
})

const products = ref([
  {
    name: 'Luffy Hoodie',
    description: 'Oxygn Luffy Hoodie Light Brown',
    price: 1799,
    quantity: 25,
    category: 'HOODIE',
    sku: 'OP-HOODIE',
    is_active: true,
    created_at: new Date('2025-08-16'),
    updated_at: new Date('2025-08-16')
  },
  {
    name: 'ACDC Black Shirt',
    description: 'ACDC Shirt Black Medium',
    price: 999,
    quantity: 93,
    category: 'SHIRT',
    sku: 'ACDC-SHIRT',
    is_active: true,
    created_at: new Date('2025-08-16'),
    updated_at: new Date('2025-08-16')
  },
  {
    name: 'Nirvana White I',
    description: 'Nirvana Shirt White',
    price: 999,
    quantity: 511,
    category: 'SHIRT',
    sku: 'NRVNA-SHIRT',
    is_active: true,
    created_at: new Date('2025-08-16'),
    updated_at: new Date('2025-08-16')
  }
])



const formatDate = (date) => {
  return date.toLocaleDateString('en-US', {
    year: 'numeric',
    month: 'short',
    day: 'numeric'
  })
}

const resetForm = () => {
  Object.assign(newProduct, {
    name: '',
    description: '',
    price: 0,
    quantity: 0,
    category: '',
    sku: '',
    is_active: true
  })
  if (productForm.value) {
    productForm.value.resetValidation()
  }
}

const openAddModal = () => {
  isEditing.value = false
  resetForm()
  showAddModal.value = true
}

const editProduct = (product) => {
  isEditing.value = true
  editingIndex.value = products.value.findIndex(p => p.sku === product.sku)
  Object.assign(newProduct, { ...product })
  showAddModal.value = true
}

const closeModal = () => {
  showAddModal.value = false
  resetForm()
  isEditing.value = false
  editingIndex.value = -1
}

const saveProduct = async () => {
  if (!formValid.value) return

  saving.value = true
  
  try {
    // Simulate API call delay
    await new Promise(resolve => setTimeout(resolve, 1000))
    
    const now = new Date()
    
    if (isEditing.value) {
      // Update existing product
      products.value[editingIndex.value] = {
        ...newProduct,
        updated_at: now
      }
    } else {
      // Add new product
      const product = {
        ...newProduct,
        created_at: now,
        updated_at: now
      }
      products.value.push(product)
    }
    
    closeModal()
  } catch (error) {
    console.error('Error saving product:', error)
  } finally {
    saving.value = false
  }
}

const deleteProduct = (product) => {
  productToDelete.value = product
  showDeleteDialog.value = true
}

const confirmDelete = async () => {
  if (!productToDelete.value) return

  deleting.value = true
  
  try {
    // Simulate API call delay
    await new Promise(resolve => setTimeout(resolve, 500))
    
    const index = products.value.findIndex(p => p.sku === productToDelete.value.sku)
    if (index > -1) {
      products.value.splice(index, 1)
    }
    
    showDeleteDialog.value = false
    productToDelete.value = null
  } catch (error) {
    console.error('Error deleting product:', error)
  } finally {
    deleting.value = false
  }
}
</script>

<style scoped>
.data-table-container {
  background: linear-gradient(135deg, #1e3a5f 0%, #2d4a6b 100%);
  min-height: 100vh;
  padding: 20px;
  font-family: 'Roboto', sans-serif;
}

.table-header {
  display: flex;
  justify-content: space-between;
  align-items: center;
  margin-bottom: 20px;
  padding: 0 10px;
}

.table-title {
  color: white;
  font-size: 2rem;
  font-weight: 600;
  margin: 0;
}

.add-product-btn {
  background: linear-gradient(135deg, #1976d2 0%, #1565c0 100%) !important;
  color: white !important;
  font-weight: 600 !important;
  text-transform: none !important;
  letter-spacing: 0.5px !important;
  box-shadow: 0 4px 12px rgba(25, 118, 210, 0.3) !important;
  border-radius: 8px !important;
  padding: 12px 24px !important;
}

.add-product-btn:hover {
  background: linear-gradient(135deg, #1565c0 0%, #0d47a1 100%) !important;
  box-shadow: 0 6px 16px rgba(25, 118, 210, 0.4) !important;
  transform: translateY(-1px) !important;
}



.custom-data-table {
  background: linear-gradient(90deg, #1e3a5f 0%, #2d4a6b 50%, #1a237e 100%);
  border-radius: 12px;
  overflow: hidden;
  box-shadow: 0 8px 32px rgba(0, 0, 0, 0.3);
  backdrop-filter: blur(10px);
}

:deep(.v-data-table) {
  background: transparent !important;
}

:deep(.v-data-table__wrapper) {
  background: transparent !important;
}

:deep(.v-data-table-header) {
  background: linear-gradient(90deg, #1e3a5f 0%, #2d4a6b 50%, #1a237e 100%) !important;
  color: white !important;
  font-weight: 600 !important;
  text-transform: uppercase !important;
  letter-spacing: 0.5px !important;
}

:deep(.v-data-table-header th) {
  color: white !important;
  font-weight: 600 !important;
  text-transform: uppercase !important;
  letter-spacing: 0.5px !important;
  border-bottom: 2px solid rgba(255, 255, 255, 0.1) !important;
  padding: 16px 12px !important;
}

:deep(.v-data-table__tbody tr) {
  background: rgba(30, 58, 95, 0.8) !important;
  border-bottom: 1px solid rgba(255, 255, 255, 0.05) !important;
  transition: background-color 0.2s ease !important;
}

:deep(.v-data-table__tbody tr:hover) {
  background: rgba(45, 74, 107, 0.9) !important;
}

:deep(.v-data-table__tbody td) {
  color: white !important;
  padding: 16px 12px !important;
  font-weight: 400 !important;
  border-bottom: 1px solid rgba(255, 255, 255, 0.05) !important;
}

.category-chip {
  background: linear-gradient(135deg, #1976d2 0%, #1565c0 100%) !important;
  color: white !important;
  font-weight: 600 !important;
  text-transform: uppercase !important;
  letter-spacing: 0.5px !important;
  box-shadow: 0 2px 8px rgba(25, 118, 210, 0.3) !important;
  border-radius: 20px !important;
  padding: 4px 12px !important;
}

.status-chip {
  background: linear-gradient(135deg, #4caf50 0%, #388e3c 100%) !important;
  color: white !important;
  font-weight: 600 !important;
  text-transform: uppercase !important;
  letter-spacing: 0.5px !important;
  box-shadow: 0 2px 8px rgba(76, 175, 80, 0.3) !important;
  border-radius: 20px !important;
  padding: 4px 12px !important;
}

.price-text {
  font-weight: 600 !important;
  color: #64b5f6 !important;
}

.date-text {
  color: #b0bec5 !important;
  font-size: 0.9em !important;
}

.action-btn {
  margin: 0 2px !important;
}

:deep(.v-data-table__tbody tr:nth-child(even)) {
  background: rgba(30, 58, 95, 0.6) !important;
}

:deep(.v-data-table__tbody tr:nth-child(even):hover) {
  background: rgba(45, 74, 107, 0.8) !important;
}

:deep(.v-data-table__tbody tr:nth-child(odd)) {
  background: rgba(30, 58, 95, 0.8) !important;
}

:deep(.v-data-table__tbody tr:nth-child(odd):hover) {
  background: rgba(45, 74, 107, 0.9) !important;
}

/* Modal Styles */
.modal-card {
  background: linear-gradient(135deg, #1e3a5f 0%, #2d4a6b 100%) !important;
  color: white !important;
}

.modal-title {
  background: linear-gradient(90deg, #1e3a5f 0%, #2d4a6b 50%, #1a237e 100%) !important;
  color: white !important;
  font-weight: 600 !important;
  border-bottom: 1px solid rgba(255, 255, 255, 0.1) !important;
}

.modal-actions {
  background: rgba(0, 0, 0, 0.2) !important;
  border-top: 1px solid rgba(255, 255, 255, 0.1) !important;
  padding: 16px 24px !important;
}

.cancel-btn {
  color: white !important;
  border-color: rgba(255, 255, 255, 0.3) !important;
  background: rgba(255, 255, 255, 0.1) !important;
}

.save-btn {
  background: linear-gradient(135deg, #4caf50 0%, #388e3c 100%) !important;
  color: white !important;
  font-weight: 600 !important;
}

.delete-card {
  background: linear-gradient(135deg, #1e3a5f 0%, #2d4a6b 100%) !important;
  color: white !important;
}

.delete-title {
  background: linear-gradient(90deg, #d32f2f 0%, #b71c1c 100%) !important;
  color: white !important;
  font-weight: 600 !important;
}

/* Form field styling */
:deep(.v-field) {
  background: rgba(255, 255, 255, 0.1) !important;
  border-radius: 8px !important;
}

:deep(.v-field__input) {
  color: white !important;
}

:deep(.v-label) {
  color: rgba(255, 255, 255, 0.8) !important;
}

:deep(.v-field--variant-outlined .v-field__outline) {
  border-color: rgba(255, 255, 255, 0.3) !important;
}

:deep(.v-field--variant-outlined .v-field__outline--focused) {
  border-color: #64b5f6 !important;
}
</style>

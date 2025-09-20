<template>
  <v-container>
    <v-row justify="center">
      <v-col cols="12" md="8">
        <v-card class="pa-6">
          <v-card-title class="text-h4 mb-4">
            Debug Test
          </v-card-title>
          
          <v-alert
            v-if="message"
            :type="alertType"
            class="mb-4"
          >
            {{ message }}
          </v-alert>
          
          <v-row>
            <v-col cols="12" class="d-flex gap-2">
              <v-btn
                color="primary"
                @click="testGet"
                :loading="loading"
              >
                Test GET Request
              </v-btn>
              
              <v-btn
                color="success"
                @click="testPost"
                :loading="loading"
              >
                Test POST Request
              </v-btn>
              
              <v-btn
                color="info"
                @click="testVue"
                :loading="loading"
              >
                Test Vue Console
              </v-btn>
            </v-col>
          </v-row>
          
          <v-divider class="my-4" />
          
          <div v-if="response">
            <h3>Response:</h3>
            <pre>{{ JSON.stringify(response, null, 2) }}</pre>
          </div>
        </v-card>
      </v-col>
    </v-row>
  </v-container>
</template>

<script setup>
import { ref } from 'vue'
import axios from 'axios'

const loading = ref(false)
const message = ref('')
const alertType = ref('info')
const response = ref(null)

const testGet = async () => {
  loading.value = true
  message.value = ''
  response.value = null
  
  try {
    console.log('Testing GET request to http://localhost/debug_test.php')
    const res = await axios.get('http://localhost/debug_test.php')
    console.log('GET Response:', res.data)
    response.value = res.data
    message.value = 'GET request successful!'
    alertType.value = 'success'
  } catch (error) {
    console.error('GET Error:', error)
    message.value = 'GET request failed: ' + error.message
    alertType.value = 'error'
  } finally {
    loading.value = false
  }
}

const testPost = async () => {
  loading.value = true
  message.value = ''
  response.value = null
  
  try {
    console.log('Testing POST request to http://localhost/debug_test.php')
    const res = await axios.post('http://localhost/debug_test.php')
    console.log('POST Response:', res.data)
    response.value = res.data
    message.value = 'POST request successful!'
    alertType.value = 'success'
  } catch (error) {
    console.error('POST Error:', error)
    message.value = 'POST request failed: ' + error.message
    alertType.value = 'error'
  } finally {
    loading.value = false
  }
}

const testVue = () => {
  console.log('Vue is working!')
  message.value = 'Vue is working! Check browser console.'
  alertType.value = 'info'
}
</script>

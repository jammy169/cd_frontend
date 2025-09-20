/**
 * main.js
 *
 * Bootstraps Vuetify and other plugins then mounts the App`
 */

// Composables
import { createApp } from 'vue'

// Plugins
import { registerPlugins } from '@/plugins'

// Components
import App from './App.vue'

// Styles
import 'unfonts.css'
import axios from 'axios'
// Note: We'll use full URLs for the PHP API calls

const app = createApp(App)

registerPlugins(app)

app.mount('#app')

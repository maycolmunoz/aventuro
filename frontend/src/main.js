import '@fontsource-variable/manrope'
import '@fontsource-variable/fraunces'
import 'vue-toastification/dist/index.css'
import './assets/main.css'

import { createApp } from 'vue'
import { createPinia } from 'pinia'

import Toast from "vue-toastification";

import App from './App.vue'
import router from './router'

const app = createApp(App)

app.use(createPinia())
app.use(router)
app.use(Toast, {
  position: 'bottom-right',
  timeout: 3200,
  closeOnClick: true,
})

app.mount('#app')

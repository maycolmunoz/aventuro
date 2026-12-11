import router from '@/router'
import client  from '@/utils/client'
import { defineStore } from 'pinia'
import { useToast } from 'vue-toastification'

const url = '/api/v1'

function readStoredUser() {
  try {
    return JSON.parse(localStorage.getItem('user'))
  } catch {
    return null
  }
}

export const useAuthStore = defineStore('auth', {
  state: () => ({
    authUser: readStoredUser(),
    authErrors: [],
    toast: useToast(),
    authToken: localStorage.getItem('token') || null,

  }),
  getters: {
    user: (state) => state.authUser,
    errors: (state) => state.authErrors,
    token: (state) => state.authToken,
  },
  actions: {
    async getUser() {
      const data = await client.get(`${url}/users`)
      this.authUser = data.data
      localStorage.setItem('user', JSON.stringify(this.authUser))
    },

    async updateUser(data = this.authUser) {
      this.authErrors = []
      try{
        await client.put(`${url}/users`, data)
        this.authUser = data
        localStorage.setItem('user', JSON.stringify(data))
        this.toast.success('Profile updated')
        
      }catch(error){
        if (error.response?.status === 422) {
          this.authErrors = error.response.data.errors
          this.toast.error('Please check the highlighted fields.')
        } else {
          this.toast.error('Profile not updated. Please try again.')
        }
      }
        
    },

    async handleLogin(data) {
      this.authErrors = []

      try {
        const res = await client.post('/api/login', {
          email: data.email,
          password: data.password
        })
        const resD = res.data;
        this.authUser = resD.user;
        this.authToken = resD.token;

        localStorage.setItem('token', resD.token)
        localStorage.setItem('user', JSON.stringify(resD.user))

        router.push('/packages')
      } catch (error) {
        if (error.response?.status === 422) {
          this.authErrors = error.response.data.errors
        } else {
          this.authErrors = [
            error.response?.data?.error ||
              error.response?.data?.message ||
              'Unable to sign in. Please try again.',
          ]
        }
      }
    },

    async handleRegister(data) {
      this.authErrors = []

      try {
        const res = await client.post('/api/register', {
          name: data.name,
          email: data.email,
          password: data.password,
          password_confirmation: data.password_confirmation
        })
        const resD = res.data;
        this.authUser = resD.user;
        this.authToken = resD.token;

        localStorage.setItem('token', resD.token)
        localStorage.setItem('user', JSON.stringify(resD.user))

        router.push('/packages')
      } catch (error) {
        if (error.response?.status === 422) {
          this.authErrors = error.response.data.errors
        } else {
          this.authErrors = [
            error.response?.data?.message || 'Unable to create your account. Please try again.',
          ]
        }
      }
    },

    clearSession() {
      this.authUser = null
      this.authToken = null
      localStorage.removeItem('user')
      localStorage.removeItem('token')
    },

    async handleLogout() {
      try {
        await client.post('/api/logout')
      } catch {
        // The token may already be invalid; clear the local session anyway.
      }

      this.clearSession()

      router.push('/')
    },


  }
})

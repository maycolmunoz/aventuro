import client from '@/utils/client'
import { defineStore } from 'pinia'
import { reactive, ref } from 'vue'
import { useRouter } from 'vue-router'

export const useFilterStore = defineStore('filter', () => {
  const router = useRouter()
  const categories = ref([])
  const countries = ref([])
  const queries = reactive({
    q: '',
    categoryId: '',
    countryCode: '',
  })

  async function getCategories() {
    if (categories.value.length > 0) return

    try {
      const cached = JSON.parse(sessionStorage.getItem('categories') || 'null')
      if (Array.isArray(cached) && cached.length > 0) {
        categories.value = cached
        return
      }
    } catch {
      // Ignore malformed cache and fetch fresh data.
    }

    const response = await client.get('/api/v1/categories')
    categories.value = response.data ?? []
    sessionStorage.setItem('categories', JSON.stringify(categories.value))
  }

  async function getCountries() {
    if (countries.value.length > 0) return

    try {
      const cached = JSON.parse(sessionStorage.getItem('countries') || 'null')
      if (Array.isArray(cached) && cached.length > 0) {
        countries.value = cached
        return
      }
    } catch {
      // Ignore malformed cache and fetch fresh data.
    }

    const response = await client.get('/api/v1/countries')
    countries.value = response.data ?? []
    sessionStorage.setItem('countries', JSON.stringify(countries.value))
  }

  function navigate() {
    const query = {}
    const term = queries.q.trim()

    if (term) query.q = term
    if (queries.categoryId !== '' && queries.categoryId != null) {
      query.categoryId = queries.categoryId
    }
    if (queries.countryCode) {
      query.countryCode = queries.countryCode
    }

    router.push({ name: 'packages', query })
  }

  function reset() {
    queries.q = ''
    queries.categoryId = ''
    queries.countryCode = ''
    router.push({ name: 'packages' })
  }

  function clearCountry() {
    queries.countryCode = ''
    navigate()
  }

  return { getCategories, getCountries, navigate, reset, clearCountry, categories, countries, queries }
})

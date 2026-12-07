import { computed, readonly } from 'vue'
import { loginRequest, logoutRequest, meRequest } from '../api/auth'
import { mapCustomer } from './map'
import type { Customer } from './types'

export function useAuth() {
  const customer = useState<Customer | null>('auth:customer', () => null)
  const loaded = useState('auth:loaded', () => false)
  const loading = useState('auth:loading', () => false)

  let loadPromise: Promise<void> | null = null

  async function load(): Promise<void> {
    if (loaded.value) {
      return
    }
    if (loadPromise !== null) {
      return loadPromise
    }

    loading.value = true
    loadPromise = (async () => {
      try {
        const response = await meRequest()
        customer.value = mapCustomer(response.customer)
      } catch {
        customer.value = null
      } finally {
        loaded.value = true
        loading.value = false
        loadPromise = null
      }
    })()

    return loadPromise
  }

  async function signIn(email: string, password: string): Promise<Customer> {
    const response = await loginRequest({ email, password })
    const current = mapCustomer(response.customer)
    customer.value = current
    loaded.value = true

    return current
  }

  async function signOut(): Promise<void> {
    await logoutRequest()
    customer.value = null
    loaded.value = true
  }

  return {
    customer: readonly(customer),
    loaded: readonly(loaded),
    loading: readonly(loading),
    isRegistered: computed(() => customer.value !== null),
    load,
    signIn,
    signOut,
  }
}

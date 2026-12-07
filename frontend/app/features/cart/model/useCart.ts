import { computed } from 'vue'
import { ApiRequestError } from '~/shared/api/client'
import { calculateCart, getCatalog } from '../api/cart'
import type { CalculateRequestDto } from '../api/types'
import { addCartItem, changeCartItemQuantity, removeCartItem } from './cart-selection'
import { mapCart, mapCatalog } from './map'
import type {
  CartCalculation,
  CartItem,
  Catalog,
  DeliveryType,
  PromoMessage,
} from './types'

interface CalculateOptions {
  keepPromoMessage?: boolean
}

let requestId = 0
let catalogPromise: Promise<void> | null = null

export function useCart() {
  const selections = useState<CartItem[]>('cart:selections', () => [])
  const catalog = useState<Catalog | null>('cart:catalog', () => null)
  const calculation = useState<CartCalculation | null>('cart:calculation', () => null)
  const promoInput = useState('cart:promo-input', () => '')
  const promoCode = useState<string | null>('cart:promo-code', () => null)
  const promoMessage = useState<PromoMessage | null>('cart:promo-message', () => null)
  const deliveryType = useState<DeliveryType>('cart:delivery-type', () => 'standard')
  const loading = useState('cart:loading', () => false)
  const catalogLoading = useState('cart:catalog-loading', () => false)
  const error = useState<string | null>('cart:error', () => null)
  const catalogError = useState<string | null>('cart:catalog-error', () => null)

  const positions = computed(() => selections.value.length)
  const isEmpty = computed(() => selections.value.length === 0)

  async function ensureCatalog(): Promise<void> {
    if (catalog.value !== null) {
      return
    }
    if (catalogPromise !== null) {
      return catalogPromise
    }

    catalogLoading.value = true
    catalogError.value = null
    catalogPromise = (async () => {
      try {
        catalog.value = mapCatalog(await getCatalog())
      } catch (cause) {
        catalogError.value = cause instanceof ApiRequestError
          ? cause.message
          : 'Не удалось загрузить каталог'
      } finally {
        catalogLoading.value = false
        catalogPromise = null
      }
    })()

    return catalogPromise
  }

  async function load(): Promise<void> {
    await ensureCatalog()
    if (selections.value.length > 0) {
      await calculate()
    }
  }

  async function calculate(options: CalculateOptions = {}): Promise<void> {
    if (selections.value.length === 0) {
      requestId++
      calculation.value = null
      error.value = null
      loading.value = false
      if (options.keepPromoMessage !== true) {
        promoMessage.value = null
      }
      return
    }

    await ensureCatalog()
    const currentCatalog = catalog.value
    if (currentCatalog === null) {
      return
    }

    const id = ++requestId
    loading.value = true
    error.value = null

    const payload: CalculateRequestDto = {
      items: selections.value.map(item => ({
        product_id: item.productId,
        quantity: item.quantity,
      })),
      delivery: { type: deliveryType.value },
    }
    if (promoCode.value !== null) {
      payload.promo_code = promoCode.value
    }

    try {
      const response = await calculateCart(payload)
      if (id !== requestId) {
        return
      }

      const mapped = mapCart(response, currentCatalog)
      calculation.value = mapped
      if (options.keepPromoMessage !== true) {
        updatePromoMessage(mapped)
      }
    } catch (cause) {
      if (id !== requestId) {
        return
      }

      const apiError = cause instanceof ApiRequestError
        ? cause
        : new ApiRequestError('Не удалось рассчитать корзину', null, 'network_error')

      if (apiError.code.startsWith('promo_code_')) {
        promoCode.value = null
        promoMessage.value = { kind: 'error', text: apiError.message }
        loading.value = false
        await calculate({ keepPromoMessage: true })
        return
      }

      error.value = apiError.message
    } finally {
      if (id === requestId) {
        loading.value = false
      }
    }
  }

  function updatePromoMessage(cart: CartCalculation): void {
    if (cart.promo === null) {
      promoMessage.value = null
      return
    }

    if (cart.promo.applied) {
      promoMessage.value = { kind: 'success', text: `Промокод ${cart.promo.code} применён` }
      return
    }

    promoMessage.value = cart.promo.reason === 'less_profitable'
      ? { kind: 'info', text: 'Промокод не применён: скидки на товары выгоднее' }
      : { kind: 'info', text: `Промокод ${cart.promo.code} не применён` }
  }

  async function addProduct(productId: string): Promise<void> {
    selections.value = addCartItem(selections.value, productId)
    await calculate()
  }

  async function incrementProduct(productId: string): Promise<void> {
    selections.value = changeCartItemQuantity(selections.value, productId, 1)
    await calculate()
  }

  async function decrementProduct(productId: string): Promise<void> {
    selections.value = changeCartItemQuantity(selections.value, productId, -1)
    await calculate()
  }

  async function removeProduct(productId: string): Promise<void> {
    selections.value = removeCartItem(selections.value, productId)
    await calculate()
  }

  async function setDelivery(type: DeliveryType): Promise<void> {
    deliveryType.value = type
    await calculate()
  }

  async function applyPromo(): Promise<void> {
    const code = promoInput.value.trim()
    promoMessage.value = null

    if (code === '') {
      promoCode.value = null
      await calculate()
      return
    }

    promoCode.value = code
    await calculate()
  }

  async function clearPromo(): Promise<void> {
    promoInput.value = ''
    promoCode.value = null
    promoMessage.value = null
    await calculate()
  }

  function setPromoInput(value: string): void {
    promoInput.value = value
  }

  return {
    selections,
    positions,
    isEmpty,
    catalog,
    catalogLoading,
    catalogError,
    calculation,
    promoInput,
    promoMessage,
    deliveryType,
    loading,
    error,
    load,
    ensureCatalog,
    calculate,
    addProduct,
    incrementProduct,
    decrementProduct,
    removeProduct,
    setDelivery,
    applyPromo,
    clearPromo,
    setPromoInput,
  }
}

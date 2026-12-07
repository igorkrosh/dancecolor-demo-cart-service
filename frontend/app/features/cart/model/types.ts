export type DeliveryType = 'standard' | 'express'

export type DiscountSource = 'registered' | 'category' | 'promo'

export interface Product {
  id: string
  name: string
  description: string
  price: number
  category: string | null
  categoryIds: string[]
  legalEntityId: string
}

export interface Discount {
  source: DiscountSource
  percent: number
  label: string
}

export interface CartLine {
  product: Product
  quantity: number
  base: number
  discount: Discount | null
  discountAmount: number
  total: number
}

export interface DeliveryOption {
  type: DeliveryType
  label: string
  price: number
  freeFrom: number | null
  note: string
}

export interface DeliveryResult {
  type: DeliveryType
  label: string
  price: number
  free: boolean
  note: string
}

export interface PromoResult {
  code: string
  applied: boolean
  reason?: 'less_profitable'
}

export interface Payment {
  legalEntityId: string
  legalEntityName: string
  amount: number
}

export interface Gift {
  threshold: number
  product: Product
}

export interface CartCalculation {
  items: CartLine[]
  subtotal: number
  discountTotal: number
  promo: PromoResult | null
  delivery: DeliveryResult
  gift: Gift | null
  total: number
  payments: Payment[]
}

export interface CartItem {
  productId: string
  quantity: number
}

export interface Catalog {
  products: Product[]
  deliveryOptions: DeliveryOption[]
}

export type PromoMessageKind = 'success' | 'info' | 'error'

export interface PromoMessage {
  kind: PromoMessageKind
  text: string
}

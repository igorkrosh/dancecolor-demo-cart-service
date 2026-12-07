export type LegalEntityId = 'sport' | 'merch'

export type DeliveryType = 'standard' | 'express'

export interface DemoProduct {
  id: string
  name: string
  description: string
  price: number
  category: string
  legalEntityId: LegalEntityId
}

export interface CartLine {
  product: DemoProduct
  quantity: number
  discountLabel: string | null
  discountAmount: number
  total: number
}

export interface DeliveryOption {
  type: DeliveryType
  label: string
  price: number
  note: string
}

export interface Payment {
  legalEntityId: LegalEntityId
  legalEntityName: string
  amount: number
}

export interface CartDemo {
  items: CartLine[]
  gift: DemoProduct | null
  giftThreshold: number
  subtotal: number
  discountTotal: number
  delivery: DeliveryOption
  total: number
  payments: Payment[]
}

export type DeliveryTypeDto = 'standard' | 'express'

export interface ProductDto {
  id: string
  name: string
  description: string
  price: number
  category: string | null
  category_ids: string[]
  legal_entity_id: string
}

export interface DeliveryOptionDto {
  type: string
  price: number
  free_from: number | null
}

export interface CatalogDto {
  products: ProductDto[]
  delivery: DeliveryOptionDto[]
}

export interface CalculateRequestDto {
  items: Array<{ product_id: string; quantity: number }>
  promo_code?: string
  delivery: { type: DeliveryTypeDto }
}

export interface DiscountDto {
  source: string
  percent: number
  label: string
}

export interface CartLineDto {
  product: ProductDto
  quantity: number
  base: number
  discount: DiscountDto | null
  discount_amount: number
  total: number
}

export interface PromoResultDto {
  code: string
  applied: boolean
  reason?: string
}

export interface DeliveryResultDto {
  type: string
  price: number
  free: boolean
}

export interface GiftDto {
  threshold: number
  product: ProductDto
}

export interface PaymentDto {
  legal_entity_id: string
  legal_entity_name: string
  amount: number
}

export interface CalculateResponseDto {
  items: CartLineDto[]
  subtotal: number
  discount_total: number
  promo: PromoResultDto | null
  delivery: DeliveryResultDto
  gift: GiftDto | null
  total: number
  payments: PaymentDto[]
}

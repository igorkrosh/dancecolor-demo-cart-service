import { formatRoubles } from '~/shared/lib/money'
import type {
  CalculateResponseDto,
  CatalogDto,
  DeliveryOptionDto,
  DiscountDto,
  PaymentDto,
  ProductDto,
} from '../api/types'
import type {
  CartCalculation,
  CartLine,
  Catalog,
  DeliveryOption,
  DeliveryType,
  Discount,
  DiscountSource,
  Payment,
  Product,
  PromoResult,
} from './types'

const deliveryLabels: Record<DeliveryType, string> = {
  standard: 'Стандартная',
  express: 'Экспресс',
}

function isDiscountSource(value: string): value is DiscountSource {
  return value === 'registered' || value === 'category' || value === 'promo'
}

function mapDeliveryType(value: string): DeliveryType {
  return value === 'express' ? 'express' : 'standard'
}

export function mapProduct(dto: ProductDto): Product {
  return {
    id: dto.id,
    name: dto.name,
    description: dto.description,
    price: dto.price,
    category: dto.category,
    categoryIds: dto.category_ids,
    legalEntityId: dto.legal_entity_id,
  }
}

function mapDiscount(dto: DiscountDto): Discount {
  return {
    source: isDiscountSource(dto.source) ? dto.source : 'category',
    percent: dto.percent,
    label: dto.label,
  }
}

function mapDeliveryOption(dto: DeliveryOptionDto): DeliveryOption {
  const type = mapDeliveryType(dto.type)
  const note = type === 'express'
    ? 'Доставим в день заказа, платно всегда'
    : dto.free_from === null
      ? 'Стоимость зависит от заказа'
      : `Бесплатно от ${formatRoubles(dto.free_from)}`

  return {
    type,
    label: deliveryLabels[type],
    price: dto.price,
    freeFrom: dto.free_from,
    note,
  }
}

export function mapCatalog(dto: CatalogDto): Catalog {
  return {
    products: dto.products.map(mapProduct),
    deliveryOptions: dto.delivery.map(mapDeliveryOption),
  }
}

function mapLine(dto: CalculateResponseDto['items'][number]): CartLine {
  return {
    product: mapProduct(dto.product),
    quantity: dto.quantity,
    base: dto.base,
    discount: dto.discount === null ? null : mapDiscount(dto.discount),
    discountAmount: dto.discount_amount,
    total: dto.total,
  }
}

function mapPromo(dto: CalculateResponseDto['promo']): PromoResult | null {
  if (dto === null) {
    return null
  }

  return {
    code: dto.code,
    applied: dto.applied,
    ...(dto.reason === 'less_profitable' ? { reason: 'less_profitable' as const } : {}),
  }
}

function mapPayments(dto: PaymentDto[]): Payment[] {
  return dto.map(payment => ({
    legalEntityId: payment.legal_entity_id,
    legalEntityName: payment.legal_entity_name,
    amount: payment.amount,
  }))
}

export function mapCart(dto: CalculateResponseDto, catalog: Catalog): CartCalculation {
  const type = mapDeliveryType(dto.delivery.type)
  const option = catalog.deliveryOptions.find(item => item.type === type)

  return {
    items: dto.items.map(mapLine),
    subtotal: dto.subtotal,
    discountTotal: dto.discount_total,
    promo: mapPromo(dto.promo),
    delivery: {
      type,
      label: option?.label ?? deliveryLabels[type],
      price: dto.delivery.price,
      free: dto.delivery.free,
      note: option?.note ?? (dto.delivery.free ? 'Бесплатно' : ''),
    },
    gift: dto.gift === null
      ? null
      : {
          threshold: dto.gift.threshold,
          product: mapProduct(dto.gift.product),
        },
    total: dto.total,
    payments: mapPayments(dto.payments),
  }
}

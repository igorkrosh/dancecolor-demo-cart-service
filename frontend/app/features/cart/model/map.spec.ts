import { describe, expect, it } from 'vitest'
import type { CalculateResponseDto, CatalogDto, ProductDto } from '../api/types'
import { mapCart, mapCatalog } from './map'

const product: ProductDto = {
  id: 'p1',
  name: 'Протеин Whey 900 г',
  description: 'Сывороточный протеин',
  price: 3200,
  category: 'Протеин',
  category_ids: ['protein'],
  legal_entity_id: 'sport',
}

const gift: ProductDto = {
  id: 'p7',
  name: 'Бутылка для воды 1 л',
  description: 'Подарок',
  price: 0,
  category: 'Подарки',
  category_ids: ['gifts'],
  legal_entity_id: 'merch',
}

const catalogDto: CatalogDto = {
  products: [product],
  delivery: [
    { type: 'standard', price: 390, free_from: 5000 },
    { type: 'express', price: 590, free_from: null },
  ],
}

const normalize = (value: string) => value.replace(/[\u00A0\u202F]/g, ' ')

describe('mapCatalog', () => {
  it('maps products to camelCase', () => {
    const catalog = mapCatalog(catalogDto)

    expect(catalog.products[0]).toEqual({
      id: 'p1',
      name: 'Протеин Whey 900 г',
      description: 'Сывороточный протеин',
      price: 3200,
      category: 'Протеин',
      categoryIds: ['protein'],
      legalEntityId: 'sport',
    })
  })

  it('builds delivery labels and notes', () => {
    const catalog = mapCatalog(catalogDto)

    expect(catalog.deliveryOptions[0]?.label).toBe('Стандартная')
    expect(normalize(catalog.deliveryOptions[0]?.note ?? '')).toBe('Бесплатно от 5 000 ₽')
    expect(catalog.deliveryOptions[1]?.label).toBe('Экспресс')
    expect(catalog.deliveryOptions[1]?.note).toBe('Доставим в день заказа, платно всегда')
  })
})

describe('mapCart', () => {
  const cartDto: CalculateResponseDto = {
    items: [
      {
        product,
        quantity: 2,
        base: 6400,
        discount: { source: 'category', percent: 10, label: 'Акция «Питание» · 10%' },
        discount_amount: 640,
        total: 5760,
      },
    ],
    subtotal: 6400,
    discount_total: 640,
    promo: { code: 'SPORT10', applied: false, reason: 'less_profitable' },
    delivery: { type: 'standard', price: 0, free: true },
    gift: { threshold: 7000, product: gift },
    total: 5760,
    payments: [
      { legal_entity_id: 'sport', legal_entity_name: 'ООО «СпортПит»', amount: 5760 },
    ],
  }

  it('maps lines, gift and payments', () => {
    const cart = mapCart(cartDto, mapCatalog(catalogDto))

    expect(cart.items[0]?.discount).toEqual({
      source: 'category',
      percent: 10,
      label: 'Акция «Питание» · 10%',
    })
    expect(cart.items[0]?.discountAmount).toBe(640)
    expect(cart.gift?.threshold).toBe(7000)
    expect(cart.gift?.product.id).toBe('p7')
    expect(cart.payments).toEqual([
      { legalEntityId: 'sport', legalEntityName: 'ООО «СпортПит»', amount: 5760 },
    ])
    expect(cart.total).toBe(5760)
  })

  it('keeps promo state and delivery note', () => {
    const cart = mapCart(cartDto, mapCatalog(catalogDto))

    expect(cart.promo).toEqual({ code: 'SPORT10', applied: false, reason: 'less_profitable' })
    expect(cart.delivery.type).toBe('standard')
    expect(cart.delivery.label).toBe('Стандартная')
    expect(cart.delivery.price).toBe(0)
    expect(cart.delivery.free).toBe(true)
    expect(normalize(cart.delivery.note)).toBe('Бесплатно от 5 000 ₽')
  })
})

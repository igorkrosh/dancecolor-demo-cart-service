import { describe, expect, it } from 'vitest'
import { addCartItem, changeCartItemQuantity, removeCartItem } from './cart-selection'

describe('cart selection', () => {
  it('adds a product once and increments it on repeat', () => {
    const first = addCartItem([], 'p1')
    const second = addCartItem(first, 'p1')
    const third = addCartItem(second, 'p4')

    expect(first).toEqual([{ productId: 'p1', quantity: 1 }])
    expect(second).toEqual([{ productId: 'p1', quantity: 2 }])
    expect(third).toEqual([
      { productId: 'p1', quantity: 2 },
      { productId: 'p4', quantity: 1 },
    ])
  })

  it('changes quantity and removes a line at zero', () => {
    const items = [
      { productId: 'p1', quantity: 1 },
      { productId: 'p4', quantity: 2 },
    ]

    expect(changeCartItemQuantity(items, 'p1', 1)).toEqual([
      { productId: 'p1', quantity: 2 },
      { productId: 'p4', quantity: 2 },
    ])
    expect(changeCartItemQuantity(items, 'p1', -1)).toEqual([
      { productId: 'p4', quantity: 2 },
    ])
  })

  it('removes a product explicitly', () => {
    const items = [
      { productId: 'p1', quantity: 1 },
      { productId: 'p4', quantity: 2 },
    ]

    expect(removeCartItem(items, 'p4')).toEqual([{ productId: 'p1', quantity: 1 }])
  })
})

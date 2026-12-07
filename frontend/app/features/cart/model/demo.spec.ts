import { describe, expect, it } from 'vitest'
import { demoCart, demoCatalog } from './demo'

describe('demo cart', () => {
  it('keeps catalog prices as integers', () => {
    for (const product of demoCatalog) {
      expect(Number.isInteger(product.price)).toBe(true)
      expect(product.price).toBeGreaterThan(0)
    }
  })

  it('calculates every line from price and quantity', () => {
    for (const line of demoCart.items) {
      const base = line.product.price * line.quantity
      expect(line.total).toBe(base - line.discountAmount)
    }
  })

  it('adds lines up to the subtotal and discounts', () => {
    const subtotal = demoCart.items.reduce((sum, line) => sum + line.product.price * line.quantity, 0)
    const discountTotal = demoCart.items.reduce((sum, line) => sum + line.discountAmount, 0)

    expect(demoCart.subtotal).toBe(subtotal)
    expect(demoCart.discountTotal).toBe(discountTotal)
  })

  it('calculates the order total', () => {
    expect(demoCart.total).toBe(demoCart.subtotal - demoCart.discountTotal + demoCart.delivery.price)
  })

  it('splits the total between two legal entities', () => {
    expect(demoCart.payments).toHaveLength(2)
    expect(demoCart.payments.reduce((sum, payment) => sum + payment.amount, 0)).toBe(demoCart.total)
  })

  it('adds the gift for free', () => {
    expect(demoCart.gift).not.toBeNull()
    expect(demoCart.gift?.price).toBe(0)
  })
})

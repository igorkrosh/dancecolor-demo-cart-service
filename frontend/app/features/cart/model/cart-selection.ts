import type { CartItem } from './types'

export function addCartItem(items: readonly CartItem[], productId: string): CartItem[] {
  const existing = items.find(item => item.productId === productId)
  if (existing === undefined) {
    return [...items, { productId, quantity: 1 }]
  }

  return items.map(item =>
    item.productId === productId
      ? { ...item, quantity: item.quantity + 1 }
      : item,
  )
}

export function changeCartItemQuantity(
  items: readonly CartItem[],
  productId: string,
  delta: number,
): CartItem[] {
  return items.flatMap((item) => {
    if (item.productId !== productId) {
      return [item]
    }

    const quantity = item.quantity + delta
    return quantity > 0 ? [{ ...item, quantity }] : []
  })
}

export function removeCartItem(items: readonly CartItem[], productId: string): CartItem[] {
  return items.filter(item => item.productId !== productId)
}

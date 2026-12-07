import { describe, expect, it } from 'vitest'
import { formatRoubles } from './money'

const normalize = (value: string) => value.replace(/[\u00A0\u202F]/g, ' ')

describe('formatRoubles', () => {
  it('groups thousands and adds the ruble sign', () => {
    expect(normalize(formatRoubles(1234))).toBe('1 234 ₽')
  })

  it('formats zero', () => {
    expect(normalize(formatRoubles(0))).toBe('0 ₽')
  })
})

import { describe, expect, it } from 'vitest'
import { ApiRequestError, toApiError } from './client'

describe('toApiError', () => {
  it('reads the backend error contract', () => {
    const error = toApiError({
      status: 422,
      data: {
        error: {
          code: 'unknown_product',
          message: 'Товар «p99» не найден',
          details: { product_id: 'p99' },
        },
      },
    })

    expect(error).toBeInstanceOf(ApiRequestError)
    expect(error.status).toBe(422)
    expect(error.code).toBe('unknown_product')
    expect(error.message).toBe('Товар «p99» не найден')
    expect(error.details).toEqual({ product_id: 'p99' })
  })

  it('uses a network error when the response is missing', () => {
    const error = toApiError(new Error('offline'))

    expect(error.status).toBeNull()
    expect(error.code).toBe('network_error')
    expect(error.message).toBe('Не удалось связаться с сервером')
  })

  it('marks unauthorized responses without a body', () => {
    const error = toApiError({ status: 401 })

    expect(error.status).toBe(401)
    expect(error.code).toBe('unauthorized')
    expect(error.message).toBe('Ошибка запроса (401)')
  })

  it('returns an existing ApiRequestError unchanged', () => {
    const original = new ApiRequestError('Нет', 500, 'internal_error')

    expect(toApiError(original)).toBe(original)
  })
})

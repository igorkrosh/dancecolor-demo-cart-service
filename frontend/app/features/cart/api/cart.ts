import { apiRequest } from '~/shared/api/client'
import type { CalculateRequestDto, CalculateResponseDto, CatalogDto } from './types'

export function getCatalog(): Promise<CatalogDto> {
  return apiRequest<CatalogDto>('/catalog')
}

export function calculateCart(payload: CalculateRequestDto): Promise<CalculateResponseDto> {
  return apiRequest<CalculateResponseDto>('/cart/calculate', {
    method: 'POST',
    body: payload,
  })
}

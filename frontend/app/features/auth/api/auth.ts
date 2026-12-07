import { apiRequest } from '~/shared/api/client'
import type { CustomerResponseDto, LoginRequestDto } from './types'

export function loginRequest(payload: LoginRequestDto): Promise<CustomerResponseDto> {
  return apiRequest<CustomerResponseDto>('/auth/login', {
    method: 'POST',
    body: payload,
  })
}

export function meRequest(): Promise<CustomerResponseDto> {
  return apiRequest<CustomerResponseDto>('/auth/me')
}

export async function logoutRequest(): Promise<void> {
  await apiRequest('/auth/logout', { method: 'POST' })
}

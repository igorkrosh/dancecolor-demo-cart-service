import type { CustomerDto } from '../api/types'
import type { Customer } from './types'

export function mapCustomer(dto: CustomerDto): Customer {
  return {
    id: dto.id,
    email: dto.email,
    name: dto.name,
  }
}

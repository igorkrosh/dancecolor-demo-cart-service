export interface CustomerDto {
  id: string
  email: string
  name: string
}

export interface CustomerResponseDto {
  customer: CustomerDto
}

export interface LoginRequestDto {
  email: string
  password: string
}

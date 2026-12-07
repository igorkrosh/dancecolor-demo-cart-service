import { $fetch, type FetchOptions } from 'ofetch'

type ApiMethod = 'GET' | 'POST' | 'PUT' | 'PATCH' | 'DELETE'

type ApiRequestOptions = Omit<FetchOptions<'json'>, 'method'> & {
  method?: ApiMethod
}

export interface ApiErrorDetails {
  [key: string]: unknown
}

interface ApiErrorBody {
  code?: string
  message?: string
  details?: ApiErrorDetails
}

export class ApiRequestError extends Error {
  constructor(
    message: string,
    public readonly status: number | null,
    public readonly code: string,
    public readonly details?: ApiErrorDetails,
  ) {
    super(message)
    this.name = 'ApiRequestError'
  }
}

function isRecord(value: unknown): value is Record<string, unknown> {
  return typeof value === 'object' && value !== null && !Array.isArray(value)
}

function errorStatus(error: unknown): number | null {
  if (!isRecord(error)) {
    return null
  }

  const status = error.status
  if (typeof status === 'number') {
    return status
  }

  const statusCode = error.statusCode
  return typeof statusCode === 'number' ? statusCode : null
}

function errorBody(data: unknown): ApiErrorBody {
  if (!isRecord(data) || !isRecord(data.error)) {
    return {}
  }

  const body: ApiErrorBody = {}
  if (typeof data.error.code === 'string') {
    body.code = data.error.code
  }
  if (typeof data.error.message === 'string') {
    body.message = data.error.message
  }
  if (isRecord(data.error.details)) {
    body.details = data.error.details
  }

  return body
}

export function toApiError(error: unknown): ApiRequestError {
  if (error instanceof ApiRequestError) {
    return error
  }

  const status = errorStatus(error)
  const body = errorBody(isRecord(error) ? error.data : undefined)
  const code = body.code ?? (status === null ? 'network_error' : status === 401 ? 'unauthorized' : 'http_error')
  const message = body.message
    ?? (status === null ? 'Не удалось связаться с сервером' : `Ошибка запроса (${status})`)

  return new ApiRequestError(message, status, code, body.details)
}

export async function apiRequest<T>(path: string, options: ApiRequestOptions = {}): Promise<T> {
  try {
    return await $fetch<T>(path, {
      baseURL: '/api',
      credentials: 'same-origin',
      ...options,
    })
  } catch (error) {
    throw toApiError(error)
  }
}

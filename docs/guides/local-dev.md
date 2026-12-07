# Локальный запуск

> Статус: каркас. Docker-конфиги и код появятся в следующих задачах; ниже —
> целевой сценарий.

## Требования
- Docker и Docker Compose.

## Подготовка
```bash
cp .env.example .env
```

## Запуск
```bash
docker compose up --build
```

Открыть `http://localhost:8080`.

## Проверка
```bash
curl http://localhost:8080/healthz
curl http://localhost:8080/api/healthz
```
Оба ответа — `{"status":"ok"}`.

## Вход
Демо-покупатель задаётся в `backend/data/customers.json`.
Пример: `customer@example.com` / `demo123` (будет добавлен).
```bash
curl -c cookies.txt -X POST http://localhost:8080/api/auth/login \
  -H 'Content-Type: application/json' \
  -d '{"email":"customer@example.com","password":"demo123"}'
```
Сессия — httpOnly-cookie `cart_session`.

## Расчёт корзины
```bash
curl -b cookies.txt -X POST http://localhost:8080/api/cart/calculate \
  -H 'Content-Type: application/json' \
  -d '{"items":[{"product_id":"p1","quantity":2}],"promo_code":"SPORT10","delivery":{"type":"standard"}}'
```

## Тесты
```bash
docker compose exec backend composer test
docker compose exec backend composer stan
docker compose exec frontend npm run test
```

## Порты
- `WEB_PORT` (8080) — Caddy, наружу.
- `API_PORT` (8080) — backend внутри сети.
- `FRONTEND_PORT` (3000) — Nuxt внутри сети.

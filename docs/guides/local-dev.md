# Локальный запуск

> Статус: готовы Caddy и вёрстка frontend. Backend — следующая задача; пока
> `/` открывается, а `/api` отвечает 502. Экраны корзины и входа работают на
> демо-данных, без запросов к API.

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
Оба ответа — `{"status":"ok"}` (второй — после появления backend; до этого 502).
Можно поднять только Caddy и frontend: `docker compose up --build frontend caddy`.

## Frontend без Docker
```bash
cd frontend
npm install
npm run dev
```
Nuxt откроется на `http://localhost:3000`. Запросы к `/api` пока не используются.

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

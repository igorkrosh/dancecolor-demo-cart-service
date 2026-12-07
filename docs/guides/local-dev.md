# Локальный запуск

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
Оба ответа — `{"status":"ok"}`: первый отдаёт Caddy, второй проксируется в backend.

Можно поднять только API и прокси: `docker compose up --build backend caddy`.

## Вход
Демо-покупатель — `customer@example.com` / `demo123`
(`backend/data/customers.json`).
```bash
curl -c cookies.txt -X POST http://localhost:8080/api/auth/login \
  -H 'Content-Type: application/json' \
  -d '{"email":"customer@example.com","password":"demo123"}'

curl -b cookies.txt http://localhost:8080/api/auth/me
curl -b cookies.txt -X POST http://localhost:8080/api/auth/logout
```
Сессия — httpOnly-cookie `cart_session`.

## Каталог
```bash
curl http://localhost:8080/api/catalog
```
Товары, видимые категории, промокоды, варианты доставки и порог подарка.

## Расчёт корзины
```bash
curl -b cookies.txt -X POST http://localhost:8080/api/cart/calculate \
  -H 'Content-Type: application/json' \
  -d '{"items":[{"product_id":"p1","quantity":2},{"product_id":"p4","quantity":1}],
       "promo_code":"SPORT10",
       "delivery":{"type":"standard"}}'
```
Без cookie запрос считается гостевым. Контракт и ошибки — `docs/api/openapi.yaml`.

## Backend без Docker
```bash
cd backend
composer install
php -S 0.0.0.0:8080 -t public public/index.php
```
Caddy снимает префикс `/api`, поэтому напрямую к backend пути идут без него:
`/healthz`, `/auth/login`, `/cart/calculate`, `/catalog`.

## Frontend без Docker
```bash
cd frontend
npm install
npm run dev
```
Nuxt откроется на `http://localhost:3000`. Запросы к `/api` проксируются на
`http://localhost:8080` через `nitro.devProxy`, поэтому backend и Caddy должны
быть запущены (`docker compose up -d backend caddy`).

## Тесты
```bash
docker compose exec backend composer test
docker compose exec backend composer stan
docker compose exec backend composer cs-check

cd frontend
npm run test
npm run lint
npm run typecheck
```

## Переменные окружения
- `APP_NAME` — префикс контейнеров, по умолчанию `dancecolor`.
- `WEB_PORT` (8080) — Caddy, наружу.
- `API_PORT` (8080) — backend внутри сети compose.
- `FRONTEND_PORT` (3000) — Nuxt внутри сети compose.
- `APP_ENV` (`prod`) — `dev` включает отладочный режим backend.
- `SESSION_SECURE` (`false`) — ставить cookie сессии только по HTTPS.

Значения по умолчанию — в `.env.example`.

# AGENTS.md — Infrastructure

## Что это
Окружение сервиса: Caddy как reverse proxy и `docker-compose.yml` в корне.
Базы данных нет; данные — JSON в `backend/data/`.

## Структура
- `caddy/Caddyfile` — маршрутизация:
  - `/healthz` — живость самого Caddy;
  - `/api/healthz` — рерайт на `/healthz` backend;
  - `/api/*` — `backend:${API_PORT}`;
  - `/` — `frontend:${FRONTEND_PORT}`.
- `caddy/entrypoint.sh` — подготовка переменных Caddy (если понадобится).
- `docker-compose.yml` (корень) — сервисы `caddy`, `backend`, `frontend`.

## Порты
- `WEB_PORT` — наружу, Caddy (по умолчанию 8080).
- `API_PORT` — внутренний порт backend (8080).
- `FRONTEND_PORT` — внутренний порт Nuxt (3000).
Наружу публикуется только Caddy.

## Конвенции
- Секреты — только через env; `.env` не коммитится.
- TLS/локальный CA не настраиваем: тестовый сервис работает по HTTP.
- Caddyfile — единый, без дублирования dev/prod.
- Образы — multi-stage, запуск под непривилегированным пользователем.
- Не добавлять БД и тома с данными.

## Скилы
- Docker/Compose — `docker-patterns`, `docker-compose-patterns`.
- Многоступенчатые образы — `multi-stage-dockerfile`, `docker-build-strategies`.

## Перед коммитом
- `docker compose config` — без ошибок.

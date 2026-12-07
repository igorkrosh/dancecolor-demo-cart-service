# AGENTS.md — Infrastructure

## Что это
Окружение сервиса: Caddy как reverse proxy и `docker-compose.yml` в корне.
Базы данных нет; данные — JSON в `backend/data/`.

## Структура
- `caddy/Caddyfile` — маршрутизация; монтируется в контейнер read-only:
  - `/healthz` — живость самого Caddy, JSON `{"status":"ok"}`;
  - `/api/*` — `backend:${API_PORT}`, префикс `/api` снимается
    (`handle_path`), поэтому `/api/healthz` доходит до backend как `/healthz`;
  - `/` — `frontend:${FRONTEND_PORT}`.
- `docker-compose.yml` (корень) — сервисы `caddy` и `frontend`; `backend`
  добавит его задача.
- `frontend` — образ из `frontend/Dockerfile`, Nuxt на внутреннем
  `${FRONTEND_PORT}` (3000), healthcheck через `wget`; наружу порт не
  публикуется.
- Имена — `${APP_NAME}-<service>` (`APP_NAME` из env, по умолчанию
  `dancecolor`): проект compose, сеть и контейнеры не зависят от имени каталога.
- Образ — `caddy:2.11.9-alpine` (версия зафиксирована), запуск под
  непривилегированным `65532:65532`; healthcheck — `curl` на `/healthz`.
- `entrypoint.sh` не нужен: переменные Caddy берёт из env compose.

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

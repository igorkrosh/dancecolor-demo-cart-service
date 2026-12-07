# Сервис корзины

Сервис считает корзину интернет-магазина: цены по строкам, скидки, доставку,
подарок и сумму каждого из двух платежей. Каталог и покупатели — JSON-файлы,
базы данных нет. Тестовое задание.

## Стек
- Бэкенд: PHP 8.2 + Yii2, REST/JSON.
- Фронтенд: Nuxt 4 (Vue 3, TypeScript), Tailwind CSS, shadcn-vue, SPA.
- Окружение: Docker Compose + Caddy.
- Документация: `docs/`, контракт — `docs/api/openapi.yaml`.

## Состав репозитория
- `backend/` — API.
- `frontend/` — страница корзины и входа.
- `infrastructure/` — Caddy и конфиги окружения.
- `docs/` — архитектура, правила, ADR, OpenAPI.

## Быстрый старт
```bash
cp .env.example .env
docker compose up --build
```

Открыть `http://localhost:8080`. API доступно через Caddy под `/api`:
- `POST /api/auth/login`, `POST /api/auth/logout`, `GET /api/auth/me`;
- `GET /api/catalog`;
- `POST /api/cart/calculate`;
- `GET /api/healthz`.

Демо-покупатель: `customer@example.com` / `demo123`
(`backend/data/customers.json`). Подробнее — `docs/guides/local-dev.md`.

Фронтенд пока работает на демо-данных: подключение к API — следующий шаг.

## Тесты
```bash
docker compose exec backend composer test
docker compose exec backend composer stan
docker compose exec backend composer cs-check
docker compose exec frontend npm run test
```

## Решения по неоднозначным правилам
Кратко; подробно — `docs/domain.md`.
- Скидки не складываются: на строку максимум одна; промокод — альтернатива заказу.
- «Зарегистрирован» — аутентифицированный покупатель; гость без сессии.
- Округление — целые рубли, половина вверх по строке.
- Даты — Europe/Moscow, границы включительно.
- Бесплатная доставка и подарок — от итога после скидок; экспресс платный всегда.
- Платежи — по юрлицам товаров, остаток округления — большему платежу.

## Что не успели и как бы сделали
- Фронтенд пока на демо-фикстуре: следующим шагом добавить API-клиент в
  `frontend/app/shared/api`, заменить `features/cart/model/demo.ts` ответами
  `GET /api/catalog` и `POST /api/cart/calculate`, включить вход и `me`.
- Регистрация и восстановление пароля не нужны были по заданию; при
  необходимости — отдельная фича `customer` и хранение пользователей.
- Заказы не сохраняются: сервис только считает корзину. При необходимости —
  новая фича `order` и БД вместо JSON.

## Сколько ушло времени
TBD.

## Использование ИИ
TBD — что делал ИИ, что правил вручную; выгрузка переписки прикладывается
отдельным файлом.

## Документация
- [Архитектура](docs/architecture.md)
- [Правила корзины](docs/domain.md)
- [Локальный запуск](docs/guides/local-dev.md)
- [Контракт API](docs/api/openapi.yaml)

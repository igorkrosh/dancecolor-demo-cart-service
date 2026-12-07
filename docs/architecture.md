# Архитектура

## Обзор
Сервис корзины: принимает состав корзины, считает цены, скидки, доставку,
подарок и делит оплату между двумя юрлицами. Бэкенд — REST API на PHP/Yii2;
фронтенд — SPA на Nuxt 4; внешний вход — Caddy. Базы данных нет: каталог и
покупатели — JSON-файлы.

## Контекст
Акторы:
- Покупатель — через страницу корзины (`frontend/`).
- Гость — без входа; корзина доступна, скидки 5% нет.
- Зарегистрированный покупатель — вход по email/паролю, сессия.
Внешних систем нет.

## Контейнеры
| Контейнер | Назначение | Технологии |
|---|---|---|
| `caddy` | reverse proxy; `/api` → backend, `/` → frontend | Caddy |
| `backend` | REST API | PHP 8.2, Yii2 |
| `frontend` | страница корзины и входа | Nuxt 4, Vue 3, TypeScript, Tailwind CSS, shadcn-vue |

Наружу смотрит только Caddy. БД нет.

## Поток запроса
1. Браузер → Caddy → Nuxt: страница корзины.
2. Логин: `POST /api/auth/login` → backend проверяет пароль по `customers.json`,
   ставит httpOnly-cookie `cart_session`.
3. Каталог: `GET /api/catalog` → товары, категории, доставка, порог подарка.
4. Расчёт: `POST /api/cart/calculate` → backend достаёт покупателя из сессии,
   валидирует корзину, читает каталог.
5. `cart` (оркестратор) вызывает `pricing` (две модели скидок), `delivery`
   (порог и экспресс), `payment` (разделение по юрлицам).
6. Ответ: строки, скидки, доставка, подарок, итог, платежи.

## Бэкенд: фичи и shared
Feature-first (ADR-0003). Уровни:
| Уровень | Фичи | Ответственность |
|---|---|---|
| 0 | `customer`, `catalog` | Покупатель и сессия; товары, категории, акции, юрлица |
| 1 | `pricing`, `delivery`, `payment` | Скидки; доставка и порог; разделение платежей |
| 2 | `cart` | Оркестратор, DTO, валидация, HTTP |
| Платформа | `shared` | clock, money, http |

Внутри фичи: `Model/` (домен), `Service.php` (логика), `Repository.php`
(данные), `Http/` (контроллер, DTO), тесты. Зависимости — строго вниз; импорт
между фичами — через публичный контракт. Сборка — в `config/web.php`.

## Фронтенд: фичи и shared
SPA (ADR-0007), UI — shadcn-vue и Tailwind CSS 4 (ADR-0008). Слои:
`app/pages` → `app/layouts` → `app/features` → `app/shared`.
- `pages/` — проводка: `index` (корзина), `login`.
- `features/auth` — форма входа, `me`, выход, состояние покупателя.
- `features/cart` — каталог, строки, промокод, доставка, результат, расчёт.
- `shared/` — UI-компоненты shadcn-vue (`shared/ui`), API-клиент (`shared/api`),
  форматирование.

Данные фронтенда: DTO API в `features/*/api` (snake_case), view-модели в
`features/*/model` (camelCase), маппинг — в `model/map.ts`. Состояние входа и
корзины — Nuxt `useState`; в Docker запросы идут через Caddy, в `npm run dev` —
через `nitro.devProxy` на `localhost:8080`.

## Аутентификация
- Предзаданные покупатели в `backend/data/customers.json`, пароли — `password_hash`.
- `POST /api/auth/login`, `POST /api/auth/logout`, `GET /api/auth/me`.
- Сессия — httpOnly-cookie `cart_session`, `SameSite=Lax`; JWT нет.
- Покупатель в расчёте — только из сессии. Гость — без 5%.
- Одна реплика бэкенда: файловые сессии в `backend/runtime/sessions`.
- Обоснование — ADR-0006.

## Данные
`backend/data/catalog.json`:
- `registered_discount_percent` — скидка зарегистрированного покупателя;
- `products` — id, name, description, price (int), category_ids, legal_entity_id;
- `categories` — id, name, parent_id, hidden;
- `promotions` — id, category_id, percent, starts_at, ends_at;
- `promo_codes` — code, percent, starts_at, ends_at, min_amount;
- `legal_entities` — id, name;
- `delivery` — standard_price, express_price, free_from;
- `gift` — threshold, product_id.

`backend/data/customers.json` — список покупателей: id, email, name,
password_hash. Подарочный товар хранится в `products` с ценой 0 и не попадает
в каталог на витрине. Точные данные — в файлах `backend/data/`.
Обоснование JSON — ADR-0004.

## Деньги и время
- Целые рубли (`int`), половина вверх.
- Europe/Moscow, даты включительно.
- Обоснование — ADR-0005.

## Ошибки и здоровье
- Ошибки — JSON `{"error":{"code","message","details?"}}`.
- `GET /healthz` — backend; наружу `/api/healthz`.
- `GET /healthz` Caddy — автономно.
- `GET /healthz` frontend — если понадобится; наружу не проксируется.

## Открытые вопросы
- Нужен ли деплой-конфиг (прод) или достаточно локального compose.
- Стоит ли выносить каталог в БД при росте.
- Нужна ли регистрация покупателей (сейчас предзаданные).

## Связанные решения
- ADR-0001: монорепозиторий.
- ADR-0002: PHP + Yii2.
- ADR-0003: feature-first бэкенда.
- ADR-0004: каталог в JSON.
- ADR-0005: деньги, время, округление.
- ADR-0006: аутентификация покупателя.
- ADR-0007: feature-first фронтенда.
- ADR-0008: shadcn-vue и Tailwind CSS.

# AGENTS.md — Frontend (Nuxt 4)

## Что это
Страница корзины и вход покупателя. Стек: Nuxt 4, Vue 3, TypeScript, Tailwind
CSS 4, shadcn-vue. Режим — SPA (`ssr: false`): проще с httpOnly-cookie сессии,
без проксирования cookie на SSR. Структура — фича-ориентированная.
Обоснование — ADR-0007, UI-кит — ADR-0008.

Статус: корзина, вход и расчёт подключены к API. Бизнес-правила во
фронтенде не дублируются: цены, скидки, доставку, подарок и платежи
считает backend.

## Команды (из каталога frontend/)
| Задача | Команда |
|---|---|
| Установка зависимостей | `npm install` |
| Dev-сервер | `npm run dev` |
| Сборка | `npm run build` |
| Запуск сборки | `npm run preview` |
| Линтер | `npm run lint` |
| Проверка типов | `npm run typecheck` |
| Тесты | `npm run test` |
| Сборка образа | `docker compose up --build frontend` |

## Структура
```
frontend/
├── app/
│   ├── app.vue
│   ├── assets/css/tailwind.css  # Tailwind и токены темы shadcn
│   ├── layouts/default.vue      # каркас: шапка, гость/вход
│   ├── pages/
│   │   ├── index.vue            # корзина (тонкая проводка)
│   │   └── login.vue            # вход
│   ├── features/
│   │   ├── auth/                # index.ts, components, api, model
│   │   └── cart/                # index.ts, components, api, model
│   └── shared/
│       ├── api/                 # $fetch-клиент, обработка ошибок
│       ├── ui/                  # сгенерированные shadcn-vue компоненты
│       └── lib/                 # форматирование денег, cn, утилиты
├── public/
├── components.json              # конфигурация shadcn-vue CLI
├── nuxt.config.ts  package.json  tsconfig.json  eslint.config.mjs  vitest.config.ts
├── Dockerfile  .dockerignore
└── AGENTS.md
```

Слои и зависимости — строго вниз:
`app/pages` → `app/layouts` → `app/features` → `app/shared`.
- `pages/` — только проводка: реэкспорт/композиция фичи, без логики.
- `layouts/` — каркасы страниц.
- `features/` — домен: `index.ts` (публичный контракт), `components/`,
  `api/` (запросы и DTO), `model/` (типы и логика).
- `shared/` — платформа без бизнес-логики.
- Фичи не импортируют друг друга напрямую; общее — только через `shared`.
- Компоненты фичи импортируются явно; глобально автоимпортируются только
  `shared/ui`.

## UI
- Компоненты shadcn-vue лежат в `app/shared/ui` и коммитятся в репозиторий.
- Новые компоненты — через `npx shadcn-vue@latest add <name>`; алиасы заданы
  в `components.json`.
- `app/shared/ui` исключён из ESLint как вендорный код, но проверяется
  `npm run typecheck`.
- Иконки — `@lucide/vue`, стили — Tailwind-утилиты и токены темы.

## Данные и API
- Бэкенд — `/api` на том же origin через Caddy; CORS не нужен.
- Запросы — только через `shared/api/client.ts` (`ofetch`, `baseURL: '/api'`,
  `credentials: 'same-origin'`); компоненты не вызывают `$fetch` напрямую.
- Ошибки API — `{"error":{"code","message","details?"}}`; клиент приводит их
  к `ApiRequestError`, UI показывает `message`.
- Сессия — httpOnly-cookie `cart_session`; JS её не читает и не хранит токен.
- `features/auth`: DTO в `api/`, `useAuth` в `model/` — состояние покупателя
  через `useState`, `me` при старте, вход/выход.
- `features/cart`: DTO в `api/`, `useCart` в `model/` — выбор товаров,
  промокод, доставка, расчёт; DTO snake_case мапятся в camelCase в `model/map.ts`.
- Состояние корзины — `useState`, переживает переход на `/login` и обратно;
  перезагрузка страницы его очищает (демо-ограничение).
- Деньги приходят целыми рублями; форматирование — `shared/lib/money.ts`.
- Локальный `npm run dev` проксирует `/api` на `http://localhost:8080`
  через `nitro.devProxy`; в Docker маршрут замыкает Caddy.

## Экраны
- `/` — корзина: каталог, количество, промокод, тип доставки, расчёт;
  строки, скидки, доставка, подарок, итог, платежи. Доступна гостю.
  Корзина стартует пустой, расчёт пересчитывается автоматически при
  добавлении товара, изменении количества, доставки и промокода.
- `/login` — email/пароль; после входа — редирект на `/`.
- В шапке — текущий покупатель и «Выйти» либо ссылка «Войти».
- «Зарегистрирован» определяет сервер по сессии; фронт не передаёт флаг.
- Ошибка промокода показывается рядом с полем, корзина пересчитывается без
  него; невыгодный промокод возвращает `applied: false` с пояснением.

## Конвенции
- Composition API + `<script setup lang="ts">`.
- Типы — в `model/` фичи; DTO API — в `api/`.
- Никаких `any` без причины; проверка `npm run typecheck`.
- UI — shadcn-vue из `shared/ui`; свои стили — минимально.
- Не дублировать бизнес-правила: расчёт делает бэкенд.

## Тесты
- Vitest: маппинг DTO каталога и расчёта, нормализация ошибок API,
  операции выбора товаров; `shared/lib/money.spec.ts`.
- E2E и компонентных тестов нет: бизнес-логика покрыта backend-тестами.

## Скилы
- Nuxt 4 — `nuxt`, `nuxt4-patterns`.
- Vue 3 — `vue-best-practices`.
- Pinia — `vue-pinia-best-practices` (только если появится общий стор).
- Vue Router — `vue-router-best-practices`.
- Docker — `docker-patterns`, `multi-stage-dockerfile`.

## Перед коммитом
- `npm run lint`, `npm run typecheck`, `npm run test` — без ошибок.
- `docker compose config` — без ошибок; образ frontend собирается.

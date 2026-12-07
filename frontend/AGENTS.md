# AGENTS.md — Frontend (Nuxt 4)

## Что это
Страница корзины и вход покупателя. Стек: Nuxt 4, Vue 3, TypeScript.
Режим — SPA (`ssr: false`): проще с httpOnly-cookie сессии, без проксирования
cookie на SSR. Структура — фича-ориентированная. Обоснование — ADR-0007.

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
│   ├── layouts/default.vue      # каркас: шапка, покупатель, выход
│   ├── pages/
│   │   ├── index.vue            # корзина (тонкая проводка)
│   │   └── login.vue            # вход
│   ├── features/
│   │   ├── auth/                # index.ts, components, api, model
│   │   └── cart/                # index.ts, components, api, model
│   └── shared/
│       ├── api/                 # $fetch-клиент, обработка ошибок
│       ├── ui/                  # общие UI-компоненты
│       └── lib/                 # форматирование денег, утилиты
├── public/
├── nuxt.config.ts  package.json  tsconfig.json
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

## Данные и API
- Бэкенд — `/api` на том же origin через Caddy; CORS не нужен.
- Запросы — только через `shared/api`; компоненты не вызывают `$fetch` напрямую.
- Сессия — httpOnly-cookie `cart_session`; JS её не читает и не хранит токен.
- `credentials: 'same-origin'` (по умолчанию для same-origin).
- Деньги приходят целыми рублями; форматирование — `Intl.NumberFormat('ru-RU')`.
- Ошибки API — `{"error":{"code","message"}}`; показывать `message`.

## Экраны
- `/` — корзина: каталог, количество, промокод, тип доставки, расчёт;
  строки, скидки, доставка, подарок, итог, платежи. Доступна гостю.
- `/login` — email/пароль; после входа — редирект на `/`.
- В шапке — текущий покупатель и «Выйти» либо ссылка «Войти».
- «Зарегистрирован» определяет сервер по сессии; фронт не передаёт флаг.

## Конвенции
- Composition API + `<script setup lang="ts">`.
- Типы — в `model/` фичи; DTO API — в `api/`.
- Никаких `any` без причины; проверка `npm run typecheck`.
- Стили — минимальные, без UI-кита на старте.
- Не дублировать бизнес-правила: расчёт делает бэкенд.

## Скилы
- Nuxt 4 — `nuxt`, `nuxt4-patterns`.
- Vue 3 — `vue-best-practices`.
- Pinia — `vue-pinia-best-practices` (только если появится общий стор).
- Vue Router — `vue-router-best-practices`.

## Перед коммитом
- `npm run lint`, `npm run typecheck`, `npm run test` — без ошибок.

# AGENTS.md — Frontend (Nuxt 4)

## Что это
Страница корзины и вход покупателя. Стек: Nuxt 4, Vue 3, TypeScript, Tailwind
CSS 4, shadcn-vue. Режим — SPA (`ssr: false`): проще с httpOnly-cookie сессии,
без проксирования cookie на SSR. Структура — фича-ориентированная.
Обоснование — ADR-0007, UI-кит — ADR-0008.

Статус: свёрстаны корзина и вход на демо-данных. API-клиент, авторизация и
расчёт — следующий шаг; бизнес-правила во фронтенде не дублируются.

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
├── nuxt.config.ts  package.json  tsconfig.json  eslint.config.mjs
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
- Запросы — только через `shared/api`; компоненты не вызывают `$fetch` напрямую.
- Сессия — httpOnly-cookie `cart_session`; JS её не читает и не хранит токен.
- `credentials: 'same-origin'` (по умолчанию для same-origin).
- Деньги приходят целыми рублями; форматирование — `shared/lib/money.ts`.
- Ошибки API — `{"error":{"code","message"}}`; показывать `message`.
- Пока вёрстка использует демо-фикстуру `features/cart/model/demo.ts`
  (`shortcut:`); после подключения API её заменит ответ бэкенда.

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
- UI — shadcn-vue из `shared/ui`; свои стили — минимально.
- Не дублировать бизнес-правила: расчёт делает бэкенд.

## Скилы
- Nuxt 4 — `nuxt`, `nuxt4-patterns`.
- Vue 3 — `vue-best-practices`.
- Pinia — `vue-pinia-best-practices` (только если появится общий стор).
- Vue Router — `vue-router-best-practices`.
- Docker — `docker-patterns`, `multi-stage-dockerfile`.

## Перед коммитом
- `npm run lint`, `npm run typecheck`, `npm run test` — без ошибок.
- `docker compose config` — без ошибок; образ frontend собирается.

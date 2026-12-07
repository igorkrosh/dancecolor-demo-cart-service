# AGENTS.md — Backend (PHP + Yii2)

## Что это
API сервиса корзины: принимает корзину, считает скидки, доставку, подарок и
делит оплату между двумя юрлицами. Стек: PHP 8.2 + Yii2, REST/JSON.
Базы данных нет: каталог и покупатели — JSON-файлы в `data/`.
Пространство имён: `App\` → `src/` (PSR-4).

## Команды (из каталога backend/)
| Задача | Команда |
|---|---|
| Установка зависимостей | `composer install` |
| Тесты | `composer test` |
| Статический анализ | `composer stan` |
| Формат | `composer cs-fix` |
| Проверка формата | `composer cs-check` |
| Локальный запуск | `php -S 0.0.0.0:8080 -t public public/index.php` |
| Сборка образа | `docker compose up --build backend` |

## Структура
Фича-ориентированная (feature-first): код группируется по фичам, технические
слои живут внутри фичи. Общая инфраструктура — в `shared/`. Обоснование — ADR-0003.

```
backend/
├── public/index.php          # точка входа
├── config/
│   ├── web.php               # компоненты, DI, composition root
│   ├── params.php            # env и параметры
│   └── routes.php            # правила URL → контроллеры
├── src/
│   ├── shared/
│   │   ├── clock/            # Clock-порт, Europe/Moscow
│   │   ├── json/             # строгий разбор JSON-данных
│   │   ├── money/            # целые рубли, округление
│   │   └── http/             # JSON-ответы, ошибки, health, порт Authenticator
│   ├── customer/             # ур. 0: покупатель, пароль, сессия
│   ├── catalog/              # ур. 0: товары, категории, акции, юрлица, JSON
│   ├── pricing/              # ур. 1: две модели скидок
│   ├── delivery/             # ур. 1: доставка, порог, экспресс
│   ├── payment/              # ур. 1: разделение на два платежа
│   └── cart/                 # ур. 2: оркестратор, DTO, валидация, HTTP
├── data/
│   ├── catalog.json          # каталог, промокоды и правила магазина
│   └── customers.json        # демо-покупатели (password_hash)
├── tests/
│   ├── Unit/
│   ├── Integration/
│   └── Support/              # фикстуры и подделки для тестов
├── composer.json  phpunit.xml.dist  phpstan.neon  phpstan-bootstrap.php  .php-cs-fixer.dist.php
├── Dockerfile  .dockerignore
└── AGENTS.md
```

Внутри фичи (по мере появления кода):
- `Model/` — доменные типы и инварианты, без Yii;
- `Service.php` — бизнес-логика, без HTTP;
- `Repository.php` — чтение JSON/данных;
- `Http/` — контроллер, DTO запроса/ответа, маппинг ошибок;
- тесты — в `tests/Unit` и `tests/Integration`.

## Уровни и границы
- Уровень 0 — `customer`, `catalog`.
- Уровень 1 — `pricing`, `delivery`, `payment`; зависят от уровня 0 вниз.
- Уровень 2 — `cart`: оркестратор, зависит от 0 и 1.
- `shared` — платформа без бизнес-логики.
- Импорт между фичами — только вниз и через публичный контракт (доменные типы и
  интерфейс сервиса); внутренности фичи наружу не экспортируются.
- Сборка зависимостей — только в `config/web.php` (composition root).
- Порт объявляет потребитель; реализацию внедряет `config/web.php`.
  Пример: `shared/http` объявляет `Authenticator`, `customer` реализует.
- Глобалы и `init()` не использовать.

## Аутентификация
- `POST /api/auth/login` — email + пароль, `password_verify` по `data/customers.json`.
- Успех — httpOnly-cookie `cart_session` (`SameSite=Lax`, `Secure` из env).
- `POST /api/auth/logout`, `GET /api/auth/me`.
- Покупатель в `cart` берётся только из сессии; тело запроса его не задаёт.
- Гость без сессии — не зарегистрирован, 5% не получает.
- «Зарегистрирован» = аутентифицирован; отдельного флага нет.
- Сессии файловые в `runtime/sessions`; каталог создаётся при старте.
- CSRF для JSON-API выключен (ADR-0006).
- Подробности — ADR-0006.

## Деньги и время
- Все суммы — целые рубли (`int`), без float.
- Проценты считаются по строке, округление половина вверх до рубля.
- Итог — сумма округлённых строк; платежи сходятся с итогом.
- Время — `Europe/Moscow`; даты акций и промокодов включительно.
- «Сейчас» берётся из `shared/clock`, в тестах — фиксированные часы.

## API
- REST/JSON. Caddy снимает префикс `/api`, внутри backend пути без него:

  | Метод | Путь внутри | Назначение |
  |---|---|---|
  | `GET` | `/healthz` | healthcheck |
  | `POST` | `/auth/login` | вход |
  | `POST` | `/auth/logout` | выход |
  | `GET` | `/auth/me` | текущий покупатель |
  | `GET` | `/catalog` | каталог и правила магазина |
  | `POST` | `/cart/calculate` | расчёт корзины |

- Наружу — те же пути с `/api` (`/api/cart/calculate`).
- Ошибки — JSON `{"error":{"code","message","details?"}}`.
- Контракт — `docs/api/openapi.yaml`; меняешь API — обновляй спеку.

## Окружение и Docker
- Переменные: `APP_ENV` (dev/prod), `SESSION_SECURE`, путь к JSON — в `params.php`.
- Образ — multi-stage: `composer:2` ставит зависимости, `php:8.2-cli-alpine`
  запускает встроенный сервер под непривилегированным пользователем.
- `composer.json` фиксирует `config.platform.php = 8.2`, чтобы lock-файл
  не подтянул пакеты, требующие PHP новее целевой версии.
- Внутренний порт — `API_PORT` (по умолчанию 8080); наружу не публикуется.

## Конвенции
- `declare(strict_types=1);` в PHP-файлах.
- PSR-12, имена классов — PascalCase, методы — camelCase, константы — UPPER_SNAKE.
- Каталоги фич — строчные (`cart`, `pricing`).
- JSON-поля API — snake_case.
- Каталог и покупатели читаются через репозитории фич, не напрямую из контроллеров.
- Конфигурация — из env/`config/params.php`, не хардкодить.
- Секреты — только из env; демо-данные в JSON не считать секретами.
- Не добавлять БД и миграции: источник данных — JSON (ADR-0004).

## Тесты
- PHPUnit; юнит-тесты — `tests/Unit`, интеграционные — `tests/Integration`.
- Тесты рядом с поведением: скидки, округление, даты, платежи, auth.
- Внешних сервисов нет; тесты не требуют сети и БД.
- Фиксированные часы вместо `now()` в тестах.

## Скилы
- Yii2 и внутренности фреймворка — `yii2-expert`.
- PHP 8.2, PSR, SOLID — `php-pro`, `php-best-practices`.
- Docker/Compose — `docker-patterns`, `multi-stage-dockerfile`.

## Перед коммитом
- `composer test`, `composer stan`, `composer cs-check` — без ошибок.
- `docs/api/openapi.yaml` и затронутые `docs/` обновлены.

# FORRIS TRAVEL — Техническое задание (ТЗ) для дальнейшей разработки

**Версия:** 2.0
**Дата:** 08 марта 2026
**Базовый документ:** FORRIS_TRAVEL_TZ.docx (v1.0, Февраль 2025)

---

## 1. ОБЗОР ТЕКУЩЕГО СОСТОЯНИЯ ПРОЕКТА

### 1.1 Технологический стек

| Компонент       | Технология                                     |
|-----------------|------------------------------------------------|
| Backend         | PHP 8.2+, Laravel 11.x                        |
| База данных     | MySQL 8.0 (в dev — SQLite)                     |
| Frontend        | Blade Templates + Alpine.js 3.x + Tailwind CSS 4.x |
| Сборка          | Vite 6.x                                       |
| API Auth        | Laravel Sanctum                                |
| Роли/Права      | Spatie Laravel Permission 6.x                  |
| Медиа           | Spatie Media Library 11.x                      |
| Изображения     | Intervention Image                             |
| Excel-экспорт   | Maatwebsite Excel 3.x                          |
| SEO             | Spatie Sitemap 7.x, Spatie Sluggable 3.x       |
| Платёжные системы | Click Merchant API v2, Payme Business API     |

### 1.2 Что уже реализовано

#### Модели данных (23 модели) — ГОТОВО
- `User`, `Tour`, `TourTranslation`, `TourDate`, `TourImage`
- `Hotel`, `HotelTranslation`, `HotelRoom`, `HotelImage`
- `Flight`, `Country`, `City`
- `Booking`, `BookingPassenger`, `Payment`
- `BlogPost`, `BlogPostTranslation`
- `Review`, `PromoCode`, `Banner`, `Setting`
- `VisaRequest`

#### Миграции БД (28 миграций) — ГОТОВО
Все основные таблицы созданы, включая `soft_deletes` для туров и `status_history` для бронирований.

#### Маршрутизация — ГОТОВО
**Публичная часть:**
- Главная (`/`), Туры (`/tours`, `/tours/{slug}`), Авиабилеты (`/flights`)
- Отели (`/hotels`, `/hotels/{slug}`), Блог (`/blog`, `/blog/{slug}`)
- Статичные страницы: О нас (`/about`), Контакты (`/contacts`), Визы (`/visa`)
- Переключатель языка (`/lang/{locale}`)
- SEO: `/robots.txt`, `/sitemap.xml`

**Личный кабинет (auth):**
- Дашборд (`/cabinet`), Бронирования (`/cabinet/bookings`), Профиль (`/cabinet/profile`)
- Booking wizard: выбор тура → пассажиры → итог → подтверждение → успех

**Платежи (auth):**
- Инициация: `/payment/click/{booking}`, `/payment/payme/{booking}`
- Возврат: `/payment/return`

**Админ-панель (auth + admin middleware):**
- Дашборд, CRUD: Туры, Отели, Рейсы, Блог, Промокоды, Баннеры
- Управление: Бронирования, Пользователи, Платежи, Визы, Настройки
- Дополнительно: Bulk-операции, загрузка/удаление изображений, экспорт бронирований

**API (`/api/v1`):**
- Auth: login, register, logout, me (Sanctum)
- Webhooks: Click (prepare/complete), Payme (JSON-RPC 2.0)

#### Blade-шаблоны — ГОТОВО
- 3 layout'а: `app.blade.php`, `admin.blade.php`, `auth.blade.php`
- 7 компонентов: header, footer, search-box, tour-card, hotel-card, flight-card, blog-card
- Email-шаблоны: booking-confirmed, payment-received, contact-form
- Все публичные страницы, личный кабинет, полная админ-панель

#### Middleware — ГОТОВО
- `AdminMiddleware` — доступ к CMS
- `ClientMiddleware` — доступ к личному кабинету
- `SetLocaleMiddleware` — переключение языка из сессии

#### Платёжная интеграция — ГОТОВО
- `ClickController` — prepare/complete (Merchant API v2)
- `PaymeController` — JSON-RPC 2.0
- `PaymentController` — инициация оплаты и страница возврата

#### Тесты — ЧАСТИЧНО
- `BookingWizardTest`, `PaymentTest` (Feature)
- `BookingModelTest`, `PaymentModelTest` (Unit)

#### Деплой — ГОТОВО
- `deploy.sh`, `nginx.conf`, `setup.sh`, `supervisor-worker.conf`

---

## 2. ЧТО НЕ РЕАЛИЗОВАНО / ТРЕБУЕТ ДОРАБОТКИ

На основе анализа ТЗ v1.0 и текущего кода выявлены следующие пробелы:

### 2.1 Мультиязычность (i18n) — НЕ РЕАЛИЗОВАНО
**Статус:** Middleware для локали есть, но lang-файлы отсутствуют.

**Задачи:**
- [ ] Создать файлы переводов для 3 языков: `ru`, `uz`, `en`
- [ ] Перевести все Blade-шаблоны на использование `__()` / `@lang()`
- [ ] Реализовать управление переводами контента в CMS (туры, отели, блог)
- [ ] Добавить переключатель языка в header (по ТЗ: таблетка RU/UZ/EN)
- [ ] Настроить SEO meta-теги для каждого языка

### 2.2 Уведомления — НЕ РЕАЛИЗОВАНО
**Статус:** Email-шаблоны созданы, но отправка не настроена.

**Задачи:**
- [ ] Настроить SMTP/Mailgun для отправки email
- [ ] Интегрировать SMS-рассылку через Eskiz.uz или SMS.uz API
- [ ] Реализовать push-уведомления в личном кабинете (база + UI)
- [ ] Telegram-бот для уведомления менеджеров о новых заявках (опционально)
- [ ] Уведомления: регистрация, смена статуса бронирования, оплата, напоминания

### 2.3 Поисковые API-эндпоинты — НЕ РЕАЛИЗОВАНО
**Статус:** В ТЗ описаны REST API для поиска, но в `routes/api.php` они отсутствуют.

**Задачи:**
- [ ] `GET /api/v1/tours/search` — поиск туров (направление, дата, туристы, бюджет, тип)
- [ ] `GET /api/v1/tours/{slug}` — детали тура
- [ ] `GET /api/v1/flights/search` — поиск авиабилетов
- [ ] `GET /api/v1/hotels/search` — поиск отелей
- [ ] `GET /api/v1/hotels/{slug}` — детали отеля
- [ ] `GET /api/v1/promo/{code}` — проверка промокода
- [ ] `GET /api/v1/countries` — справочник стран
- [ ] `GET /api/v1/cities` — справочник городов (с autocomplete)
- [ ] `POST /api/v1/bookings` — создание бронирования через API
- [ ] `GET /api/v1/user/bookings` — бронирования текущего пользователя

### 2.4 AJAX-поиск на фронтенде — НЕ РЕАЛИЗОВАНО
**Статус:** Компонент `search-box.blade.php` существует, но AJAX-логика не реализована.

**Задачи:**
- [ ] Реализовать Alpine.js компонент поиска с табами (Туры / Авиабилеты / Отели)
- [ ] Autocomplete для городов/аэропортов
- [ ] Date-picker интеграция (Flatpickr)
- [ ] Фильтрация без перезагрузки (AJAX через Axios)
- [ ] Сортировка результатов (цена, рейтинг, популярность)

### 2.5 Личный кабинет — ТРЕБУЕТ ДОРАБОТКИ
**Статус:** Базовые страницы есть, но неполный функционал.

**Задачи:**
- [ ] Раздел «Документы» (`/cabinet/documents`) — управление паспортными данными путешественников
- [ ] Раздел «Платежи» (`/cabinet/payments`) — история платежей и чеки
- [ ] Загрузка/обновление аватара пользователя
- [ ] Статистика на дашборде: предстоящие поездки, общая сумма покупок

### 2.6 Система отзывов — НЕ РЕАЛИЗОВАНО
**Статус:** Модель `Review` создана, но контроллеры и UI отсутствуют.

**Задачи:**
- [ ] CRUD для отзывов (создание авторизованными пользователями)
- [ ] Модерация отзывов в админ-панели (is_approved)
- [ ] Полиморфные отзывы для туров и отелей (`reviewable_type/id`)
- [ ] Виджет отзывов на страницах туров и отелей
- [ ] Средний рейтинг и количество отзывов

### 2.7 Redis и кэширование — НЕ НАСТРОЕНО
**Статус:** В `.env.example` указан SQLite/database, Redis не используется.

**Задачи:**
- [ ] Настроить Redis для кэша, сессий и очередей
- [ ] Добавить кэширование: каталог туров, справочники стран/городов, настройки
- [ ] Настроить `QUEUE_CONNECTION=redis` для фоновых задач
- [ ] Добавить переменные в `.env.example`: `REDIS_*`, `CACHE_STORE=redis`

### 2.8 Полнотекстовый поиск — НЕ РЕАЛИЗОВАНО
**Статус:** Laravel Scout упомянут в ТЗ, но не установлен и не настроен.

**Задачи:**
- [ ] Установить `laravel/scout` + драйвер (Meilisearch или database)
- [ ] Добавить `Searchable` trait к моделям: Tour, Hotel, Flight, BlogPost
- [ ] Реализовать общий поиск по сайту

### 2.9 Дополнительные услуги при бронировании — НЕ РЕАЛИЗОВАНО
**Статус:** В ТЗ указан wizard с доп.услугами, но в коде нет.

**Задачи:**
- [ ] Модель и миграция для дополнительных услуг (трансфер, страховка, экскурсии)
- [ ] Шаг wizard'а: выбор доп.услуг
- [ ] Пересчёт итоговой стоимости

### 2.10 Бронирование отелей и авиабилетов — НЕ РЕАЛИЗОВАНО
**Статус:** Booking wizard работает только для туров.

**Задачи:**
- [ ] Реализовать бронирование отелей (выбор номера, даты, гости)
- [ ] Реализовать бронирование авиабилетов (выбор рейса, пассажиры)
- [ ] Унифицировать booking wizard для всех типов (`tour`, `flight`, `hotel`)

### 2.11 Рассрочка и оффлайн-платежи — НЕ РЕАЛИЗОВАНО
**Статус:** В ТЗ указаны наличные, банковский перевод и рассрочка.

**Задачи:**
- [ ] UI для выбора способа оплаты (Click, Payme, наличные, банк, рассрочка)
- [ ] Логика «ожидает подтверждения» для оффлайн-платежей
- [ ] Настройка рассрочки в CMS (график платежей)

### 2.12 SEO-оптимизация — ЧАСТИЧНО
**Статус:** Sitemap генерация есть, но мета-теги и structured data нет.

**Задачи:**
- [ ] Dynamic meta-теги (title, description, og:image) для всех страниц
- [ ] JSON-LD structured data для туров, отелей, отзывов
- [ ] Управление SEO-полями из CMS (admin/settings)
- [ ] Canonical URLs для мультиязычных страниц

### 2.13 Безопасность — ТРЕБУЕТ ДОРАБОТКИ
**Задачи:**
- [ ] Throttle middleware для логина (5 попыток/мин) — проверить
- [ ] Content Security Policy заголовки
- [ ] Rate limiting на API-эндпоинты
- [ ] Валидация MIME-типов при загрузке файлов
- [ ] Шифрование sensitive полей (паспортные данные)

### 2.14 Мониторинг и логирование — НЕ НАСТРОЕНО
**Задачи:**
- [ ] Установить Laravel Telescope для dev-среды
- [ ] Настроить Sentry для production
- [ ] Health check endpoint (`/api/health`)

### 2.15 Тесты — ТРЕБУЕТ РАСШИРЕНИЯ
**Статус:** 4 теста (2 Feature + 2 Unit), покрытие минимальное.

**Задачи:**
- [ ] Unit-тесты для всех моделей (скоупы, касты, связи)
- [ ] Feature-тесты для всех публичных маршрутов
- [ ] Feature-тесты для админ-панели (CRUD операции)
- [ ] Feature-тесты для API-эндпоинтов
- [ ] Тесты для платёжных интеграций (mock Click/Payme)
- [ ] Настроить CI pipeline (GitHub Actions)

---

## 3. ПЛАН ДАЛЬНЕЙШЕЙ РАЗРАБОТКИ (приоритизация)

### Фаза 1 — Критические функции (MVP completion)
| # | Задача | Приоритет | Оценка |
|---|--------|-----------|--------|
| 1 | API-эндпоинты поиска (туры, отели, рейсы) | Критический | — |
| 2 | AJAX-поиск на фронтенде (Alpine.js + Axios) | Критический | — |
| 3 | Мультиязычность (ru, uz, en) — lang-файлы + Blade | Критический | — |
| 4 | Бронирование отелей и авиабилетов | Критический | — |
| 5 | Настройка email-уведомлений | Критический | — |

### Фаза 2 — Бизнес-функции
| # | Задача | Приоритет | Оценка |
|---|--------|-----------|--------|
| 6 | Система отзывов (CRUD + модерация) | Высокий | — |
| 7 | Кабинет: документы + история платежей | Высокий | — |
| 8 | Оффлайн-платежи и рассрочка | Высокий | — |
| 9 | Дополнительные услуги при бронировании | Средний | — |
| 10 | SMS-уведомления (Eskiz.uz) | Средний | — |

### Фаза 3 — Качество и масштабирование
| # | Задача | Приоритет | Оценка |
|---|--------|-----------|--------|
| 11 | Redis (кэш, сессии, очереди) | Средний | — |
| 12 | Полнотекстовый поиск (Scout) | Средний | — |
| 13 | SEO: мета-теги, JSON-LD, canonical | Средний | — |
| 14 | Расширение тестового покрытия | Средний | — |
| 15 | CI/CD pipeline (GitHub Actions) | Средний | — |

### Фаза 4 — Продвинутые функции
| # | Задача | Приоритет | Оценка |
|---|--------|-----------|--------|
| 16 | Telegram-бот для менеджеров | Низкий | — |
| 17 | Push-уведомления в кабинете | Низкий | — |
| 18 | Telescope + Sentry | Низкий | — |
| 19 | Безопасность (CSP, шифрование, rate limiting) | Средний | — |
| 20 | Интеграция GDS (Sabre/Amadeus) — опционально | Низкий | — |

---

## 4. ДИЗАЙН-СИСТЕМА (справка)

Полная дизайн-спецификация содержится в `FORRIS_TZ_Design_Appendix.docx`. Ключевые параметры:

| Параметр | Значение |
|----------|----------|
| Основной цвет | Navy Deep `#0F1E3C` |
| Акцент | Blue `#1D56CE` |
| CTA | Gold `#C9932A` |
| Шрифт заголовков | Barlow Condensed (Google Fonts) |
| Шрифт текста | Barlow (Google Fonts) |
| Border-radius | 12px (карточки) |
| Breakpoints | Стандартные Tailwind CSS |

---

## 5. КОНФИГУРАЦИЯ ОКРУЖЕНИЯ

Необходимо дополнить `.env.example`:

```env
# === Database ===
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=forris_travel
DB_USERNAME=root
DB_PASSWORD=

# === Redis ===
REDIS_HOST=127.0.0.1
REDIS_PASSWORD=null
REDIS_PORT=6379
CACHE_STORE=redis
SESSION_DRIVER=redis
QUEUE_CONNECTION=redis

# === Mail ===
MAIL_MAILER=smtp
MAIL_HOST=smtp.mailgun.org
MAIL_PORT=587
MAIL_USERNAME=
MAIL_PASSWORD=
MAIL_FROM_ADDRESS=info@forristravel.uz
MAIL_FROM_NAME="FORRIS TRAVEL"

# === Payment: Click ===
CLICK_MERCHANT_ID=
CLICK_SERVICE_ID=
CLICK_SECRET_KEY=

# === Payment: Payme ===
PAYME_MERCHANT_ID=
PAYME_SECRET_KEY=

# === SMS (Eskiz.uz) ===
ESKIZ_EMAIL=
ESKIZ_PASSWORD=
ESKIZ_FROM=

# === Telegram Bot ===
TELEGRAM_BOT_TOKEN=
TELEGRAM_CHAT_ID=

# === Monitoring ===
SENTRY_LARAVEL_DSN=
```

---

## 6. СТРУКТУРА БАЗЫ ДАННЫХ (текущая)

Полная ER-диаграмма соответствует ТЗ v1.0, раздел 4. Реализовано 28 миграций:

- **Пользователи:** `users` (с ролями через Spatie Permission)
- **Каталог:** `tours`, `tour_translations`, `tour_dates`, `tour_images`, `flights`, `hotels`, `hotel_translations`, `hotel_rooms`, `hotel_images`
- **Справочники:** `countries`, `cities`
- **Продажи:** `bookings`, `booking_passengers`, `payments`
- **Контент:** `blog_posts`, `blog_post_translations`, `banners`, `settings`
- **Заявки:** `visa_requests`, `reviews`, `promo_codes`
- **Системные:** `cache`, `jobs`, `personal_access_tokens`, `media`, `permissions/roles`

---

*Документ подготовлен на основе анализа исходного кода проекта и оригинального ТЗ (FORRIS_TRAVEL_TZ.docx v1.0).*

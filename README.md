# Lab 6 — Laravel + Keycloak: Auth & Authorization
## Фесенко Владислав Юрійович
## Група:6.1213-2пі
## Мета
Реалізувати API підписників (Subscribers) в Laravel з аутентифікацією через Keycloak та авторизацією за ролями.

## Стек
- Laravel 11 + PHP 8.3
- Keycloak 24.0.1 (Docker, http://localhost:8080)
- Пакет: `robsontenorio/laravel-keycloak-guard`
- БД: SQLite (для лаби)

## Keycloak налаштування
- **Realm:** `laravel-lab`
- **Client:** `subscriber-app` (confidential)
- **Client Secret:** береться з Keycloak -> Clients -> subscriber-app -> Credentials (не зберігати в репозиторії!)
- **Ролі (Realm Roles):**
    - `SubscriberApiViewer` — тільки читання
    - `SubscriberApiWriter` — створення / зміна
- **Користувачі:**
    - `viewer` / `123456` -> роль `SubscriberApiViewer`
    - `writer` / `123456` -> роль `SubscriberApiWriter`

> В завданні згадуються дві пари ролей — `SubscriberApi...` та `ProductsApi...`. Для виконання використано `SubscriberApiViewer / SubscriberApiWriter`, відповідно до пункту про створення клієнта `subscriber-app`.

## .env (приклад)
```env
KEYCLOAK_REALM=laravel-lab
KEYCLOAK_BASE_URL=http://localhost:8080
KEYCLOAK_CLIENT_ID=subscriber-app
KEYCLOAK_CLIENT_SECRET=YOUR_SECRET_FROM_KEYCLOAK
KEYCLOAK_REALM_PUBLIC_KEY=YOUR_RAW_PUBLIC_KEY_WITHOUT_BEGIN_END
KEYCLOAK_ALLOWED_RESOURCES=account
KEYCLOAK_LOAD_USER_FROM_DATABASE=false

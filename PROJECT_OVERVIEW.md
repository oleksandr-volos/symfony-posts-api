# Огляд проєкту

## Ціль проєкту

Цей проєкт є Symfony API для керування постами з JWT-авторизацією.

Основна бізнес-логіка зосереджена навколо сутності `Post`: API дозволяє отримувати список постів, переглядати один пост, створювати, оновлювати та видаляти пости. Пост має назву, опис, контент, дату публікації, статус і прив'язку до категорії. У доменній моделі також є `Category`, `Tag`, `User` і `RefreshToken`.

Проєкт використовує:

- Symfony 8
- Doctrine ORM
- PostgreSQL
- JWT authentication через `lexik/jwt-authentication-bundle`
- refresh tokens через `gesdinet/jwt-refresh-token-bundle`
- Docker/FrankenPHP для локального запуску

## Авторизація

У `config/packages/security.yaml` налаштовані такі правила:

- `/api/auth/login` доступний публічно.
- `/api/auth/register` доступний публічно.
- Інші маршрути під `/api` потребують JWT-токен і роль `IS_AUTHENTICATED_FULLY`.

Для захищених маршрутів потрібно передавати заголовок:

```http
Authorization: Bearer <jwt_token>
```

## Використані маршрути

| Метод | Шлях | Назва route | Контролер / джерело | Доступ | Призначення |
| --- | --- | --- | --- | --- | --- |
| `POST` | `/api/auth/register` | `api_auth_register` | `App\Controller\AuthController::register` | Публічний | Реєстрація користувача за `email` і `password`, повертає користувача та JWT-токен. |
| `POST` | `/api/auth/login` | `api_auth_login` | `config/routes.yaml`, обробляється Symfony security `json_login` | Публічний | Логін користувача за `email` і `password`, повертає JWT-токен. |
| `POST` | `/api/auth/me` | `api_auth_me` | `App\Controller\AuthController::me` | JWT | Повертає поточного авторизованого користувача. |
| `POST` | `/api/auth/refresh` | `api_auth_refresh` | `config/routes.yaml`, firewall `api_token_refresh` | JWT refresh token | Оновлення JWT через refresh-token firewall. |
| `POST` | `/api/token/refresh` | `gesdinet_jwt_refresh_token` | `config/routes/gesdinet_jwt_refresh_token.yaml` | JWT refresh token | Стандартний endpoint bundle для оновлення JWT refresh token. |
| `GET` | `/api/posts` | `posts_index` | `App\Controller\PostController::index` | JWT | Отримати список усіх постів. |
| `GET` | `/api/posts/{post}` | `posts_show` | `App\Controller\PostController::show` | JWT | Отримати один пост за ідентифікатором. |
| `POST` | `/api/posts` | `posts_store` | `App\Controller\PostController::store` | JWT | Створити новий пост. |
| `PATCH` | `/api/posts/{post}` | `posts_update` | `App\Controller\PostController::update` | JWT | Оновити існуючий пост. |
| `DELETE` | `/api/posts/{post}` | `posts_destroy` | `App\Controller\PostController::destroy` | JWT | Видалити пост. |

## Дані для створення або оновлення поста

Маршрути `POST /api/posts` і `PATCH /api/posts/{post}` очікують JSON з такими полями:

```json
{
  "title": "Post title",
  "description": "Short description",
  "content": "Post content",
  "published_at": "2026-05-12T10:00:00+00:00",
  "status": 1,
  "category_id": 1
}
```

Валідація:

- `title` обов'язковий, довжина від 1 до 255 символів.
- `description` може бути `null`, але якщо переданий, не має бути порожнім після `trim`.
- `content` може бути `null`, але якщо переданий, не має бути порожнім після `trim`.
- `published_at` має перетворюватися у `DateTimeImmutable`.
- `status` обов'язковий integer.
- `category_id` обов'язковий і має відповідати існуючій сутності `Category`.

## Примітка щодо перевірки route list

Команда `php bin/console debug:router` локально не запускається, бо встановлений PHP `8.3.6`, а залежності проєкту вимагають PHP `>=8.4.18`.

Маршрути в цьому документі зібрані напряму з:

- `src/Controller/PostController.php`
- `src/Controller/AuthController.php`
- `config/routes.yaml`
- `config/routes/gesdinet_jwt_refresh_token.yaml`
- `config/packages/security.yaml`

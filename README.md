# Laravel Social Network

Социальная сеть, построенная на базе **Laravel 13** (backend) и **Vue 3** (frontend). Приложение предоставляет полноценный функционал социальных сетей: публикации, комментарии, лайки, репосты, подписки и аутентификация.

## Стек технологий

- **Backend:** Laravel 13, PHP 8.3, Laravel Sanctum (API-аутентификация)
- **Frontend:** Vue 3 (Options API), Vue Router, Axios
- **CSS:** Tailwind CSS
- **База данных:** Eloquent ORM, миграции

## Функционал

### Пользователи
- Регистрация и авторизация
- Профили пользователей
- Подписки на других пользователей (following/followers)
- Статистика пользователей

### Публикации
- Создание постов с текстом и изображениями
- Лента постов (все / свои / подписок)
- Лайки и репосты
- Комментарии (в том числе вложенные)
- Хронологический порядок с относительным временем («2 часа назад»)

### API
- RESTful API для всех операций
- Аутентификация через Laravel Sanctum
- CSRF-защита для web-маршрутов

## Структура проекта

```
├── app/
│   ├── Http/
│   │   ├── Controllers/      # Контроллеры (Post, User, PostImage)
│   │   ├── Requests/         # Form Request валидация
│   │   └── Resources/        # API Resources
│   ├── Models/               # Eloquent модели
│   │   ├── User.php          # Пользователи
│   │   ├── Post.php          # Публикации
│   │   ├── Comment.php       # Комментарии
│   │   ├── PostImage.php     # Изображения постов
│   │   ├── LikedPost.php     # Лайки
│   │   └── SubscriberFollowing.php # Подписки
│   └── Services/             # Бизнес-логика (Post, Comment, User, PostImage)
├── resources/js/
│   ├── components/           # Vue-компоненты
│   │   ├── Post/             # Компоненты постов (Index, Show, Store, Comment, Repost)
│   │   └── User/             # Компоненты пользователей (Index, Login, Registration, Stat)
│   ├── views/                # Страницы-обёртки
│   └── router/               # Vue Router конфигурация
├── routes/
│   ├── api.php               # API-маршруты (требуют аутентификации)
│   ├── web.php               # Web-маршруты (сессия + CSRF)
│   └── console.php           # Artisan команды
├── database/
│   ├── migrations/           # Миграции БД
│   ├── factories/            # Фабрики для тестирования
│   └── seeders/              # Сидеры
└── tests/                    # PHPUnit тесты
```

## API endpoints

Все API-маршруты требуют аутентификации (Sanctum):

| Метод | Endpoint | Описание |
|-------|----------|----------|
| `GET` | `/api/users` | Список пользователей |
| `GET` | `/api/users/{user}/posts` | Посты пользователя |
| `POST` | `/api/users/{user}/toggle_following` | Подписаться/отписаться |
| `GET` | `/api/users/following_posts` | Посты подписок |
| `POST` | `/api/users/stats` | Статистика пользователя |
| `GET` | `/api/posts` | Лента постов |
| `POST` | `/api/posts` | Создать пост |
| `POST` | `/api/posts/{post}/toggle_like` | Поставить/убрать лайк |
| `POST` | `/api/posts/{post}/repost` | Репост |
| `POST` | `/api/posts/{post}/comment` | Добавить комментарий |
| `GET` | `/api/posts/{post}/comment` | Список комментариев |
| `POST` | `/api/post_images` | Загрузить изображение |

## Установка

### Требования

- PHP 8.3+
- Composer
- Node.js & npm
- База данных (MySQL / PostgreSQL)

### Шаги

```bash
# Клонировать репозиторий
git clone <repo-url>
cd laravel-socialnetwork

# Установить PHP-зависимости
composer install

# Скопировать .env и сгенерировать ключ
cp .env.example .env
php artisan key:generate

# Настроить базу данных в .env

# Запустить миграции
php artisan migrate

# Установить JS-зависимости и собрать фронтенд
npm install
npm run build

# Запустить dev-сервер
npm run dev
```

## Разработка

```bash
# Запустить все серверы (Laravel + Queue + Vite)
npm run dev

# Запустить тесты
npm run test

# Собрать для продакшена
npm run build
```

## Архитектура

### Backend (Laravel 13)

Проект использует новую структуру Laravel 13 с `bootstrap/app.php` вместо Kernel. Бизнес-логика вынесена в сервисы (`app/Services/`), контроллеры отвечают только за HTTP-взаимодействие. Валидация через Form Request, ответы API трансформируются через API Resources.

### Frontend (Vue 3)

Frontend построен на Options API с Vue Router для навигации. Используется паттерн Views + Components: страницы-обёртки в `views/` рендерят бизнес-компоненты из `components/`. Axios используется для взаимодействия с API, токен авторизации хранится в `localStorage`.

## Лицензия

MIT

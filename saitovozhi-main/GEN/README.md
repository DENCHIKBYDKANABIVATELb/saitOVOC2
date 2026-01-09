# Farm Marketplace - Мини-маркетплейс фермерских продуктов

Мини-маркетплейс для продажи фермерских продуктов с современным веб-интерфейсом и API.

## 🚀 Технологический стек

- **Backend**: Laravel 10 + PHP 8.2
- **Frontend**: Blade + Livewire
- **База данных**: PostgreSQL
- **Платежи**: Stripe + ЮKassa
- **Роли/модерация**: Spatie Permission
- **Файловое хранилище**: S3 (MinIO)
- **Кэширование**: Redis
- **Деплой**: Docker Compose

## 📋 Функциональность

### Для покупателей:
- Просмотр каталога продуктов
- Поиск и фильтрация товаров
- Корзина покупок
- Оформление заказов
- Отслеживание статуса заказа
- Оставление отзывов
- Профиль пользователя

### Для фермеров:
- Управление продуктами
- Просмотр заказов
- Статистика продаж
- Профиль фермы

### Для администраторов:
- Модерация продуктов и фермеров
- Управление заказами
- Статистика платформы
- Управление категориями

## 🛠 Установка и запуск

### Предварительные требования

- Docker и Docker Compose
- Git

### Быстрый старт

1. **Клонирование репозитория**
```bash
git clone <repository-url>
cd farm-marketplace
```

2. **Настройка окружения**
```bash
cp env.example .env
```

3. **Запуск через Docker Compose**
```bash
docker-compose up -d
```

4. **Установка зависимостей Laravel**
```bash
docker-compose exec app composer install
```

5. **Генерация ключа приложения**
```bash
docker-compose exec app php artisan key:generate
```

6. **Запуск миграций и сидеров**
```bash
docker-compose exec app php artisan migrate --seed
```

7. **Создание символической ссылки для хранилища**
```bash
docker-compose exec app php artisan storage:link
```

### Доступ к приложению

- **Веб-приложение**: http://localhost
- **API**: http://localhost/api/v1
- **MinIO (S3)**: http://localhost:9001
- **PostgreSQL**: localhost:5432
- **Redis**: localhost:6379

### Учетные данные по умолчанию

**MinIO:**
- Username: `minioadmin`
- Password: `minioadmin123`

**PostgreSQL:**
- Database: `farm_marketplace`
- Username: `farm_user`
- Password: `farm_password`

## 🔧 Конфигурация

### Переменные окружения

Основные настройки в файле `.env`:

```env
# База данных
DB_CONNECTION=pgsql
DB_HOST=db
DB_DATABASE=farm_marketplace
DB_USERNAME=farm_user
DB_PASSWORD=farm_password

# Redis
REDIS_HOST=redis

# S3/MinIO
AWS_ACCESS_KEY_ID=minioadmin
AWS_SECRET_ACCESS_KEY=minioadmin123
AWS_BUCKET=farm-marketplace
AWS_ENDPOINT=http://minio:9000

# Платежи
STRIPE_KEY=your_stripe_key
STRIPE_SECRET=your_stripe_secret
STRIPE_WEBHOOK_SECRET=your_webhook_secret

YUKASSA_SHOP_ID=your_shop_id
YUKASSA_SECRET_KEY=your_secret_key
YUKASSA_WEBHOOK_SECRET=your_webhook_secret
```

## 📚 API Документация

### Аутентификация

Все защищенные endpoints требуют Bearer токен в заголовке:
```
Authorization: Bearer {token}
```

### Основные endpoints

#### Продукты
- `GET /api/v1/products` - Список продуктов
- `GET /api/v1/products/{id}` - Детали продукта
- `GET /api/v1/products/featured` - Рекомендуемые продукты

#### Заказы
- `GET /api/v1/orders` - Список заказов пользователя
- `POST /api/v1/orders` - Создание заказа
- `GET /api/v1/orders/{id}` - Детали заказа

#### Корзина
- `GET /api/v1/cart` - Содержимое корзины
- `POST /api/v1/cart/add` - Добавить в корзину
- `PATCH /api/v1/cart/update` - Обновить количество
- `DELETE /api/v1/cart/remove` - Удалить из корзины

#### Платежи
- `POST /api/v1/payment/stripe` - Оплата через Stripe
- `POST /api/v1/payment/yukassa` - Оплата через ЮKassa

## 🗄 Структура базы данных

### Основные таблицы:
- `users` - Пользователи системы
- `farmers` - Профили фермеров
- `categories` - Категории продуктов
- `products` - Продукты
- `orders` - Заказы
- `order_items` - Позиции заказов
- `cart_items` - Корзина покупок
- `reviews` - Отзывы о продуктах

## 🔐 Роли и права доступа

### Роли:
- `admin` - Администратор системы
- `farmer` - Фермер
- `customer` - Покупатель

### Основные права:
- Просмотр продуктов
- Создание заказов
- Управление продуктами (фермеры)
- Модерация контента (админы)

## 🚀 Деплой в продакшн

1. **Настройка сервера**
```bash
# Обновление переменных окружения для продакшна
cp .env.production .env
```

2. **Оптимизация**
```bash
docker-compose exec app php artisan config:cache
docker-compose exec app php artisan route:cache
docker-compose exec app php artisan view:cache
```

3. **SSL сертификаты**
Добавьте SSL сертификаты в папку `docker/nginx/ssl/`

## 📝 Разработка

### Добавление новых функций

1. Создайте миграцию: `php artisan make:migration`
2. Обновите модель
3. Создайте контроллер и API endpoints
4. Добавьте тесты
5. Обновите документацию

### Тестирование

```bash
docker-compose exec app php artisan test
```

## 🤝 Вклад в проект

1. Форкните репозиторий
2. Создайте ветку для новой функции
3. Внесите изменения
4. Добавьте тесты
5. Создайте Pull Request

## 📄 Лицензия

MIT License

## 📞 Поддержка

При возникновении вопросов создайте Issue в репозитории или обратитесь к команде разработки.

---

**Farm Marketplace** - Свежие продукты от фермеров! 🌱


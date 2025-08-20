# Task Manager API

**Установка**

1)     cd task-manager
2) Создайте .env
   1)     cp .env.example .env

Содержимое

    APP_NAME=TaskManager
    APP_ENV=local
    APP_KEY=base64:GENERATE_KEY_LATER
    APP_DEBUG=true
    APP_URL=http://localhost:8080
    
    LOG_CHANNEL=stack
    LOG_LEVEL=debug
    
    DB_CONNECTION=pgsql
    DB_HOST=db
    DB_PORT=5432
    DB_DATABASE=task_manager
    DB_USERNAME=laravel
    DB_PASSWORD=secret

3)      docker-compose up -d --build
4)      docker-compose exec app composer install
5)
        docker-compose exec app php artisan key:generate
        docker-compose exec app php artisan migrate

**Аутентификация**

В проекте реализована Sanctum-аутентификация.

Регистрация

      POST /api/register
 
      {
      "name": "User Name",
      "email": "user@example.com",
      "password": "123456"
      }

Восстановление токена

      POST /api/reset-token
      
      {
      "email": "user@example.com",
      "password": "123456"
      }

Все TaskApi требуют заголовка:

      Authorization: Bearer <token>

**Postman**

В папке postman лежит готовая коллекция

**Тестирование**

Запуск тестов:

    docker-compose exec app php artisan test

**Что было реализовано**

1) API
   2)  Создание задачи: POST /api/tasks
   3) Получение списка задач с фильтрацией по status и сортировкой по due_date: GET /api/tasks
   4) Обновление задачи: PUT /api/tasks/{id}
   5) Удаление задачи: DELETE /api/tasks/{id}
2)  Аутентификация - Sanctum и тестовые ручки для регистрации
3) Тесты
   4) Feature-тесты на создание задачи, получение списка, обновление и удаление


   



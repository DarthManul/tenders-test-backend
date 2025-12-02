# Инструкция по запуску приложения

1. Скопировать .env.example в .env
2. Заполнить значения в .env:
    * APP_PORT - порт, на котором будет приложение
    * DB_EXTERNAL_PORT - порт MYSQL (например, для PHPStorm)
    * DB_PORT
    * DB_DATABASE
    * DB_USERNAME
    * DB_PASSWORD
3. composer install
4. Запустить контейнеры (docker-compose up -d) и внутри него:
5. docker-compose exec php php artisan key:generate
6. docker-compose exec php php artisan migrate
7. docker-compose exec php php artisan db:seed (создание пользователя)
8. docker-compose exec php php artisan php artisan app:seed-tenders-from-csv test_task_data.csv (заполнение БД)

Дальнейшее взаимодействие возможно, например, через постман

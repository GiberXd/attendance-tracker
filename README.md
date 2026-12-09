# Attendance Tracker

Веб-приложение на Yii2 для регистрации опозданий и отсутствий сотрудников.
Интерфейс на русском языке; база данных — MySQL.

## Что установить

- [Laragon](https://laragon.org/download/) с PHP 8.2 или новее и MySQL 8 / MariaDB.
- [Composer](https://getcomposer.org/download/).
- Браузер.

В PHP должны быть включены расширения `pdo_mysql`, `mbstring`, `intl` и
`openssl`. Laragon обычно уже содержит PHP и MySQL; Composer устанавливает
библиотеки проекта.

## Установка и запуск на Windows

Склонируйте проект и откройте PowerShell. Все команды ниже выполняются из
корневой папки проекта — там, где находятся `composer.json` и файл `yii`.

```powershell
git clone https://github.com/GiberXd/attendance-tracker.git
cd attendance-tracker
composer install
```

Создайте базу данных. В стандартной установке Laragon у пользователя `root`
пустой пароль:

```powershell
mysql -u root -e "CREATE DATABASE AttendanceTracker_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
```

Если у MySQL задан пароль, добавьте `-p` к команде `mysql`; база должна быть
создана до миграции. Приложение читает настройки подключения из переменных
`DB_HOST`, `DB_PORT`, `DB_NAME`, `DB_USER`, `DB_PASSWORD`. Значения по
умолчанию: `localhost`, `3306`, `AttendanceTracker_db`, `root`, пустой пароль.
Если у вас другие настройки, задайте их в этом окне PowerShell до следующих
команд, например:

```powershell
$env:DB_HOST = "127.0.0.1"
$env:DB_PORT = "3306"
$env:DB_NAME = "AttendanceTracker_db"
$env:DB_USER = "root"
$env:DB_PASSWORD = ""
```

Создайте таблицы и демонстрационные записи:

```powershell
php yii migrate --interactive=0
php yii demo/seed
```

Запустите локальный веб-сервер из той же корневой папки:

```powershell
php yii serve --docroot="web" --port=8080
```

Откройте в браузере **http://localhost:8080**.

Если команда `php` не найдена, запустите Laragon Terminal или добавьте PHP из
папки Laragon в `PATH`. Например, полный путь может выглядеть так:

```powershell
& "C:\laragon\bin\php\php-8.3.30-Win32-vs16-x64\php.exe" yii migrate --interactive=0
```

## Демо-вход

Команда `php yii demo/seed` создаёт эти аккаунты и три демонстрационные заявки
с разными статусами. При повторном запуске существующие аккаунты не меняют
пароли и роли.

| Роль | Логин | Пароль |
| --- | --- | --- |
| Администратор | `admin@attendance.test` | `AdminDemo2026!` |
| Сотрудник | `employee@attendance.test` | `EmployeeDemo2026!` |

Это демонстрационные учётные данные для локальной проверки. Не используйте их
на общедоступном сервере. Команда отказывается создавать демо-данные при
`YII_ENV=prod`.

## Роли и доступ

При самостоятельной регистрации создаётся сотрудник. Для регистрации
администратора требуется код приглашения `ADMIN_SIGNUP_CODE`. Перед запуском
сервера задайте свой код в PowerShell:

```powershell
$env:ADMIN_SIGNUP_CODE = "ваш-длинный-случайный-код"
php yii serve --docroot="web" --port=8080
```

Без настроенного кода регистрация администратора закрыта. Дополнительного
администратора можно создать из корневой папки командой `php yii admin/create`;
команда запросит имя, email и пароль.

## Что проверить в браузере

1. Войти как сотрудник, добавить опоздание или отсутствие и проверить, что
   новая заявка ожидает подтверждения.
2. Отредактировать свою ожидающую заявку; открыть заявку другого сотрудника
   нельзя.
3. Выйти и войти как администратор: посмотреть все заявки, отфильтровать их
   по сотруднику, дате, типу и статусу.
4. Подтвердить одну заявку и отклонить другую с комментарием.
5. Снова войти как сотрудник и проверить статусы. Подтверждённую заявку уже
   нельзя изменить.
6. Проверить, что незарегистрированный посетитель при открытии личного кабинета
   перенаправляется на страницу входа.

## Тесты

Из корневой папки проекта выполните:

```powershell
php -d session.use_cookies=0 vendor\bin\codecept run --no-interaction
```

Тестовая конфигурация использует отдельную базу `yii2basic_test`, не базу
демонстрационных данных. Подготовьте её один раз из корневой папки проекта:

```powershell
mysql -u root -e "CREATE DATABASE IF NOT EXISTS yii2basic_test CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
$env:DB_NAME = "yii2basic_test"
php yii migrate --interactive=0
$env:DB_NAME = "AttendanceTracker_db"
```

Затем запускайте тесты:

```powershell
php -d session.use_cookies=0 vendor\bin\codecept run --no-interaction
```

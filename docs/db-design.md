# Проектирование базы данных портала «Конференции.РФ»

## 1. Назначение базы данных

База данных предназначена для веб-приложения «Конференции.РФ», которое позволяет пользователям подавать и обрабатывать заявки на бронирование помещений для проведения мероприятий.

Система хранит информацию о пользователях, ролях, помещениях, заявках, способах оплаты, статусах заявок и отзывах.

## 2. Сущности и их назначение

1. **users** — пользователи портала, включая администраторов.
2. **roles** — справочник ролей пользователей.
3. **rooms** — помещения, доступные для проведения мероприятий.
4. **payment_methods** — справочник способов оплаты.
5. **statuses** — справочник статусов заявок.
6. **bookings** — заявки пользователей на бронирование помещений.
7. **reviews** — отзывы о проведённых мероприятиях.

### Справочники

К справочникам относятся:

- **roles** — роли пользователей: пользователь, администратор.
- **payment_methods** — способы оплаты: при очном посещении, переводом по СБП.
- **statuses** — статусы заявок: новая, мероприятие назначено, завершено.

Справочники позволяют хранить повторяющиеся значения отдельно и использовать их через внешние ключи.

## 3. Структура таблиц

### 3.1. Таблица roles — роли пользователей

| Поле | Тип данных | Ограничения | Назначение |
|---|---|---|---|
| id | TINYINT UNSIGNED | PK, AUTO_INCREMENT | Идентификатор роли |
| name | VARCHAR(50) | UNIQUE, NOT NULL | Название роли |

### 3.2. Таблица users — пользователи

| Поле | Тип данных | Ограничения | Назначение |
|---|---|---|---|
| id | INT UNSIGNED | PK, AUTO_INCREMENT | Идентификатор пользователя |
| role_id | TINYINT UNSIGNED | FK, NOT NULL | Роль пользователя |
| login | VARCHAR(50) | UNIQUE, NOT NULL | Логин |
| full_name | VARCHAR(150) | NOT NULL | ФИО пользователя |
| phone | VARCHAR(20) | NOT NULL | Номер телефона |
| password_hash | VARCHAR(255) | NOT NULL | Хеш пароля |

### 3.3. Таблица rooms — помещения

| Поле | Тип данных | Ограничения | Назначение |
|---|---|---|---|
| id | INT UNSIGNED | PK, AUTO_INCREMENT | Идентификатор помещения |
| name | VARCHAR(100) | UNIQUE, NOT NULL | Название помещения |

### 3.4. Таблица payment_methods — способы оплаты

| Поле | Тип данных | Ограничения | Назначение |
|---|---|---|---|
| id | TINYINT UNSIGNED | PK, AUTO_INCREMENT | Идентификатор способа оплаты |
| name | VARCHAR(100) | UNIQUE, NOT NULL | Название способа оплаты |

### 3.5. Таблица statuses — статусы заявок

| Поле | Тип данных | Ограничения | Назначение |
|---|---|---|---|
| id | TINYINT UNSIGNED | PK, AUTO_INCREMENT | Идентификатор статуса |
| name | VARCHAR(50) | UNIQUE, NOT NULL | Название статуса |

### 3.6. Таблица bookings — заявки на бронирование

| Поле | Тип данных | Ограничения | Назначение |
|---|---|---|---|
| id | INT UNSIGNED | PK, AUTO_INCREMENT | Идентификатор заявки |
| user_id | INT UNSIGNED | FK, NOT NULL | Пользователь, подавший заявку |
| room_id | INT UNSIGNED | FK, NOT NULL | Забронированное помещение |
| status_id | TINYINT UNSIGNED | FK, NOT NULL | Статус заявки |
| payment_method_id | TINYINT UNSIGNED | FK, NOT NULL | Способ оплаты |
| start_date | DATE | NOT NULL | Дата проведения мероприятия |
| created_at | DATETIME | NOT NULL, DEFAULT CURRENT_TIMESTAMP | Дата и время создания заявки |

### 3.7. Таблица reviews — отзывы

| Поле | Тип данных | Ограничения | Назначение |
|---|---|---|---|
| id | INT UNSIGNED | PK, AUTO_INCREMENT | Идентификатор отзыва |
| booking_id | INT UNSIGNED | FK, UNIQUE, NOT NULL | Заявка, к которой относится отзыв |
| rating | TINYINT UNSIGNED | NOT NULL, CHECK (rating BETWEEN 1 AND 5) | Оценка от 1 до 5 |
| comment | TEXT | NULL | Текст отзыва |

## 4. Связи между таблицами

1. **roles — users:** одна роль может принадлежать многим пользователям. Связь 1:N. Внешний ключ `users.role_id`.
2. **users — bookings:** один пользователь может создать много заявок. Связь 1:N. Внешний ключ `bookings.user_id`.
3. **rooms — bookings:** одно помещение может быть указано во многих заявках. Связь 1:N. Внешний ключ `bookings.room_id`.
4. **statuses — bookings:** один статус может быть назначен многим заявкам. Связь 1:N. Внешний ключ `bookings.status_id`.
5. **payment_methods — bookings:** один способ оплаты может использоваться во многих заявках. Связь 1:N. Внешний ключ `bookings.payment_method_id`.
6. **bookings — reviews:** одна заявка может иметь не более одного отзыва. Связь 1:0..1. Внешний ключ `reviews.booking_id`, имеющий ограничение UNIQUE.

## 5. ER-схема базы данных

```mermaid
erDiagram
    ROLES ||--o{ USERS : "имеет"
    USERS ||--o{ BOOKINGS : "создает"
    ROOMS ||--o{ BOOKINGS : "бронируется"
    STATUSES ||--o{ BOOKINGS : "определяет"
    PAYMENT_METHODS ||--o{ BOOKINGS : "используется"
    BOOKINGS ||--o| REVIEWS : "получает"

    ROLES {
        tinyint id PK
        varchar name UK
    }
    USERS {
        int id PK
        tinyint role_id FK
        varchar login UK
        varchar full_name
        varchar phone
        varchar password_hash
    }
    ROOMS {
        int id PK
        varchar name UK
    }
    PAYMENT_METHODS {
        tinyint id PK
        varchar name UK
    }
    STATUSES {
        tinyint id PK
        varchar name UK
    }
    BOOKINGS {
        int id PK
        int user_id FK
        int room_id FK
        tinyint status_id FK
        tinyint payment_method_id FK
        date start_date
        datetime created_at
    }
    REVIEWS {
        int id PK
        int booking_id FK,UK
        tinyint rating
        text comment
    }
```


# 6. Дополнительное задание: база данных салона красоты

## 6.1. Сущности и их назначение

1. **clients** — клиенты салона.
2. **masters** — мастера салона.
3. **services** — справочник услуг.
4. **appointments** — записи клиентов на услуги.
5. **reviews** — отзывы клиентов о посещении салона.

## 6.2. Структура таблиц

### Таблица clients — клиенты

| Поле | Тип данных | Ограничения | Назначение |
|---|---|---|---|
| id | INT UNSIGNED | PK, AUTO_INCREMENT | Идентификатор клиента |
| full_name | VARCHAR(150) | NOT NULL | ФИО клиента |
| phone | VARCHAR(20) | NOT NULL | Номер телефона |

### Таблица masters — мастера

| Поле | Тип данных | Ограничения | Назначение |
|---|---|---|---|
| id | INT UNSIGNED | PK, AUTO_INCREMENT | Идентификатор мастера |
| full_name | VARCHAR(150) | NOT NULL | ФИО мастера |
| specialization | VARCHAR(100) | NOT NULL | Специализация мастера |

### Таблица services — услуги

| Поле | Тип данных | Ограничения | Назначение |
|---|---|---|---|
| id | INT UNSIGNED | PK, AUTO_INCREMENT | Идентификатор услуги |
| name | VARCHAR(100) | UNIQUE, NOT NULL | Название услуги |
| price | DECIMAL(10,2) | NOT NULL | Стоимость услуги |

### Таблица appointments — записи на услуги

| Поле | Тип данных | Ограничения | Назначение |
|---|---|---|---|
| id | INT UNSIGNED | PK, AUTO_INCREMENT | Идентификатор записи |
| client_id | INT UNSIGNED | FK, NOT NULL | Клиент |
| master_id | INT UNSIGNED | FK, NOT NULL | Мастер |
| service_id | INT UNSIGNED | FK, NOT NULL | Услуга |
| appointment_date | DATETIME | NOT NULL | Дата и время записи |
| created_at | DATETIME | NOT NULL, DEFAULT CURRENT_TIMESTAMP | Дата и время создания записи |

### Таблица reviews — отзывы клиентов

| Поле | Тип данных | Ограничения | Назначение |
|---|---|---|---|
| id | INT UNSIGNED | PK, AUTO_INCREMENT | Идентификатор отзыва |
| appointment_id | INT UNSIGNED | FK, UNIQUE, NOT NULL | Запись, к которой относится отзыв |
| rating | TINYINT UNSIGNED | NOT NULL, CHECK (rating BETWEEN 1 AND 5) | Оценка от 1 до 5 |
| comment | TEXT | NULL | Текст отзыва |

## 6.3. Связи между таблицами

1. **clients — appointments:** один клиент может иметь много записей. Связь 1:N. Внешний ключ `appointments.client_id`.
2. **masters — appointments:** один мастер может обслуживать много записей. Связь 1:N. Внешний ключ `appointments.master_id`.
3. **services — appointments:** одна услуга может встречаться во многих записях. Связь 1:N. Внешний ключ `appointments.service_id`.
4. **appointments — reviews:** одна запись может иметь не более одного отзыва. Связь 1:0..1. Внешний ключ `reviews.appointment_id` с ограничением UNIQUE.

## 6.4. ER-схема салона красоты

```mermaid
erDiagram
    CLIENTS ||--o{ APPOINTMENTS : "записывается"
    MASTERS ||--o{ APPOINTMENTS : "проводит"
    SERVICES ||--o{ APPOINTMENTS : "оказывается"
    APPOINTMENTS ||--o| REVIEWS : "получает"

    CLIENTS {
        int id PK
        varchar full_name
        varchar phone
    }
    MASTERS {
        int id PK
        varchar full_name
        varchar specialization
    }
    SERVICES {
        int id PK
        varchar name UK
        decimal price
    }
    APPOINTMENTS {
        int id PK
        int client_id FK
        int master_id FK
        int service_id FK
        datetime appointment_date
        datetime created_at
    }
    REVIEWS {
        int id PK
        int appointment_id FK,UK
        tinyint rating
        text comment
    }     
```
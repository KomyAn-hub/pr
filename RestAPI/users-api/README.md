# REST API — Керування користувачами

## Структура проекту

```
users-api/
├── index.php     ← основний файл API
├── users.json    ← база даних (JSON-файл)
├── .htaccess     ← перенаправлення запитів (Apache)
└── README.md     ← документація
```

---

## Запуск

### Варіант 1: Вбудований PHP-сервер (без Apache)
```bash
php -S localhost:8000
```

### Варіант 2: Apache (XAMPP / OpenServer / хостинг)
Покладіть файли в папку htdocs або public_html.  
Файл .htaccess автоматично перенаправить усі запити до index.php.

---

## Ендпоінти

| Метод  | URL           | Опис                          |
|--------|---------------|-------------------------------|
| GET    | /users        | Список усіх користувачів      |
| GET    | /users/{id}   | Користувач за ID              |
| POST   | /users        | Створити нового користувача   |
| PUT    | /users/{id}   | Оновити дані користувача      |
| DELETE | /users/{id}   | Видалити користувача          |

---

## Приклади запитів (curl)

### GET — усі користувачі
```bash
curl -X GET http://localhost:8000/users
```

### GET — конкретний користувач
```bash
curl -X GET http://localhost:8000/users/1
```

### POST — створити користувача
```bash
curl -X POST http://localhost:8000/users \
  -H "Content-Type: application/json" \
  -d '{"name": "Тарас Шевченко", "email": "taras@example.com"}'
```

### PUT — оновити користувача
```bash
curl -X PUT http://localhost:8000/users/1 \
  -H "Content-Type: application/json" \
  -d '{"name": "Нове Ім'\''я", "email": "new@example.com"}'
```

### DELETE — видалити користувача
```bash
curl -X DELETE http://localhost:8000/users/1
```

---

## Формат відповідей

### Успішний список (200)
```json
[
  { "id": 1, "name": "Марк Цукерберг", "email": "olena@example.com" },
  { "id": 2, "name": "Цюця Пуця",  "email": "mykola@example.com" }
]
```

### Успішний об'єкт (200 / 201)
```json
{ "id": 3, "name": "Іванна Бойко", "email": "ivanna@example.com" }
```

### Помилка (4xx)
```json
{ "error": "Опис помилки" }
```

### Успішне видалення (200)
```json
{ "message": "Користувача з ID 1 успішно видалено" }
```

---

## HTTP-коди відповідей

| Код | Ситуація                          |
|-----|-----------------------------------|
| 200 | Успішний GET / PUT / DELETE       |
| 201 | Успішний POST (ресурс створено)   |
| 400 | Невалідні вхідні дані             |
| 404 | Користувача або маршрут не знайдено |
| 405 | Метод не підтримується            |
| 409 | Конфлікт (email вже існує)        |
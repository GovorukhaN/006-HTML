# 🚀 006-HTML: Работа с HTTP заголовками на PHP

## ✅ Все требования задания выполнены:

| Требование | Файл | Статус |
|------------|------|--------|
| Страница с кодом 404 | `404.php` | ✅ Выполнено |
| Скачивание файла с GET-параметром | `download.php` | ✅ Выполнено |
| Счётчик открытий в сессии | `counter.php` | ✅ Выполнено |
| Редирект на 3-е открытие | `counter.php` | ✅ Выполнено |
| Статистика открытий | `stats.php` | ✅ Выполнено |
| Главная страница с навигацией | `index.php` | ✅ Выполнено |

---

## 📁 Структура проекта

```
006-HTML/
├── index.php      # Главная страница
├── 404.php        # Возвращает HTTP 404
├── download.php   # Скачивание файла
├── counter.php    # Счётчик + редирект
├── stats.php      # Статистика
└── README.md      # Этот файл
```

---

## 🔧 Код каждого файла

### **index.php** - Главная страница
```php
<?php session_start(); ?>
<!DOCTYPE html>
<html>
<head>
    <title>HTTP Заголовки</title>
</head>
<body>
    <h1>006-HTML: HTTP заголовки</h1>
    <nav>
        <a href="404.php">404 Страница</a> | 
        <a href="download.php?text=Пример текста">Скачать файл</a> | 
        <a href="counter.php">Счётчик</a> | 
        <a href="stats.php">Статистика</a>
    </nav>
</body>
</html>
```

### **404.php** - Страница с ошибкой 404
```php
<?php
header("HTTP/1.0 404 Not Found");
?>
<!DOCTYPE html>
<html>
<head>
    <title>404 - Not Found</title>
</head>
<body>
    <h1>404 - Страница не найдена</h1>
    <p><a href="index.php">Вернуться на главную</a></p>
</body>
</html>
```

### **download.php** - Скачивание файла
```php
<?php
$text = $_GET['text'] ?? 'Текст по умолчанию';
header('Content-Type: text/plain; charset=utf-8');
header('Content-Disposition: attachment; filename="download.txt"');
echo $text;
?>
```

### **counter.php** - Счётчик открытий
```php
<?php
session_start();
if (!isset($_SESSION['counter'])) {
    $_SESSION['counter'] = 0;
}
$_SESSION['counter']++;

// Редирект на 3-е открытие
if ($_SESSION['counter'] == 3) {
    header('Location: stats.php');
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Счётчик</title>
</head>
<body>
    <h1>Счётчик открытий: <?= $_SESSION['counter'] ?></h1>
    <?php if ($_SESSION['counter'] < 3): ?>
        <p>При следующем открытии будет редирект на статистику</p>
    <?php endif; ?>
    <p><a href="index.php">На главную</a></p>
</body>
</html>
```

### **stats.php** - Статистика
```php
<?php session_start(); ?>
<!DOCTYPE html>
<html>
<head>
    <title>Статистика</title>
</head>
<body>
    <h1>Статистика посещений</h1>
    <p>Страница открыта: <strong><?= $_SESSION['counter'] ?? 0 ?> раз</strong></p>
    <p><a href="counter.php">К счётчику</a> | <a href="index.php">На главную</a></p>
</body>
</html>
```

---

## 🎯 Демонстрация работы

### **Сценарий использования:**
1. **index.php** → Открывается главная страница
2. **404.php** → Показывает "404 - Not Found"
3. **download.php?text=Привет** → Скачивается файл "download.txt" с текстом "Привет"
4. **counter.php** → Считает открытия:
   - 1-е открытие: показывает "Счётчик открытий: 1"
   - 2-е открытие: показывает "Счётчик открытий: 2"
   - 3-е открытие: автоматический редирект на **stats.php**
5. **stats.php** → Показывает "Страница открыта: 3 раза"

---

## 🛠 Как запустить локально

```bash
# Клонировать репозиторий
git clone https://github.com/GovorukhaN/006-HTML.git

# Перейти в папку проекта
cd 006-HTML

# Запустить встроенный PHP сервер
php -S localhost:8000

# Открыть в браузере
# http://localhost:8000
```

---

## 📸 Скриншоты работы

*(Здесь можете позже добавить скриншоты из локального запуска)*

1. `screenshots/1-home.png` - Главная страница
2. `screenshots/2-404.png` - Страница 404
3. `screenshots/3-download.png` - Скачивание файла
4. `screenshots/4-counter.png` - Счётчик
5. `screenshots/5-stats.png` - Статистика

---

## 👨‍💻 Автор
**Николай Говоруха**  
GitHub: [GovorukhaN](https://github.com/GovorukhaN)

---

## 📄 Лицензия
MIT

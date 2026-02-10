<?php
declare(strict_types=1);

// Устанавливаем заголовок HTML
header('Content-Type: text/html; charset=utf-8');
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>HTTP Задание - Главная</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { 
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; 
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }
        .container {
            background: white;
            padding: 40px;
            border-radius: 15px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.1);
            max-width: 600px;
            width: 90%;
        }
        h1 {
            color: #333;
            margin-bottom: 30px;
            text-align: center;
            font-size: 28px;
        }
        .links {
            display: flex;
            flex-direction: column;
            gap: 15px;
        }
        .link-item {
            background: #f8f9fa;
            padding: 15px 20px;
            border-radius: 10px;
            border-left: 5px solid #667eea;
            transition: all 0.3s ease;
        }
        .link-item:hover {
            background: #e9ecef;
            transform: translateX(5px);
            border-left-color: #764ba2;
        }
        .link-item a {
            text-decoration: none;
            color: #333;
            font-size: 18px;
            display: block;
        }
        .link-item .description {
            font-size: 14px;
            color: #666;
            margin-top: 5px;
        }
        .param {
            background: #e9ecef;
            padding: 2px 6px;
            border-radius: 4px;
            font-family: monospace;
            font-size: 12px;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>📚 HTTP Задание - Навигация</h1>
        
        <div class="links">
            <div class="link-item">
                <a href="404.php">1. Страница с ошибкой 404</a>
                <div class="description">Возвращает код ответа 404 (Not Found)</div>
            </div>
            
            <div class="link-item">
                <a href="download.php?text=Пример%20текста%20для%20скачивания">2. Скачивание файла</a>
                <div class="description">
                    Открывает диалог сохранения файла с текстом из параметра 
                    <span class="param">?text=...</span>
                </div>
            </div>
            
            <div class="link-item">
                <a href="counter.php">3. Счётчик открытий</a>
                <div class="description">
                    Считает открытия в сессии. При каждом 3-м открытии перенаправляет на страницу статистики
                </div>
            </div>
            
            <div class="link-item">
                <a href="stats.php">4. Статистика</a>
                <div class="description">
                    Показывает, сколько раз была открыта страница счётчика
                </div>
            </div>
        </div>
    </div>
</body>
</html>
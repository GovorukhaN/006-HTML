<?php
declare(strict_types=1);

// Запускаем сессию
session_start();

// Инициализируем счётчик если его нет
if (!isset($_SESSION['page_counter'])) {
    $_SESSION['page_counter'] = 0;
}

// Увеличиваем счётчик
$_SESSION['page_counter']++;

// Получаем текущее значение
$count = $_SESSION['page_counter'];

// Если счётчик кратен 3 - делаем редирект
if ($count % 3 === 0) {
    header('Location: stats.php');
    exit;
}

// Устанавливаем заголовок HTML
header('Content-Type: text/html; charset=utf-8');
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Счётчик открытий</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { 
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; 
            background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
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
            text-align: center;
            max-width: 500px;
            width: 90%;
        }
        h1 {
            color: #333;
            margin-bottom: 20px;
            font-size: 28px;
        }
        .counter {
            font-size: 72px;
            font-weight: bold;
            color: #4facfe;
            margin: 30px 0;
            text-shadow: 2px 2px 0 rgba(0,0,0,0.1);
        }
        .message {
            font-size: 18px;
            color: #666;
            margin-bottom: 30px;
            line-height: 1.5;
        }
        .links {
            display: flex;
            gap: 15px;
            justify-content: center;
            flex-wrap: wrap;
        }
        .link {
            display: inline-block;
            padding: 10px 20px;
            border-radius: 50px;
            text-decoration: none;
            font-weight: bold;
            transition: all 0.3s ease;
        }
        .primary {
            background: #4facfe;
            color: white;
        }
        .primary:hover {
            background: #3a9bf5;
            transform: translateY(-2px);
        }
        .secondary {
            background: #f8f9fa;
            color: #333;
        }
        .secondary:hover {
            background: #e9ecef;
        }
        .notice {
            background: #fff3cd;
            color: #856404;
            padding: 15px;
            border-radius: 10px;
            margin-top: 20px;
            font-size: 14px;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>🔢 Счётчик открытий</h1>
        
        <div class="counter"><?php echo $count; ?></div>
        
        <div class="message">
            Эта страница была открыта <strong><?php echo $count; ?> раз</strong> в текущей сессии.
            <?php if ($count % 3 === 2): ?>
                <br><br>Следующее открытие приведёт к автоматическому перенаправлению на страницу статистики!
            <?php endif; ?>
        </div>
        
        <div class="links">
            <a href="counter.php" class="link primary">Обновить страницу (+1 к счётчику)</a>
            <a href="index.php" class="link secondary">На главную</a>
        </div>
        
        <div class="notice">
            📌 Подсказка: Откройте страницу 3 раза подряд, и вы будете перенаправлены на страницу статистики
        </div>
    </div>
</body>
</html>
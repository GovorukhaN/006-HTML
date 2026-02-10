<?php
declare(strict_types=1);

// Запускаем сессию
session_start();

// Получаем значение счётчика или устанавливаем 0
$count = $_SESSION['page_counter'] ?? 0;

// Устанавливаем заголовок HTML
header('Content-Type: text/html; charset=utf-8');
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Статистика открытий</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { 
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; 
            background: linear-gradient(135deg, #43e97b 0%, #38f9d7 100%);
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
        .stats {
            background: linear-gradient(135deg, #43e97b 0%, #38f9d7 100%);
            color: white;
            padding: 30px;
            border-radius: 10px;
            margin: 30px 0;
        }
        .number {
            font-size: 72px;
            font-weight: bold;
            margin-bottom: 10px;
            text-shadow: 2px 2px 0 rgba(0,0,0,0.1);
        }
        .label {
            font-size: 20px;
            opacity: 0.9;
        }
        .message {
            font-size: 16px;
            color: #666;
            margin-bottom: 30px;
            line-height: 1.6;
        }
        .links {
            display: flex;
            gap: 15px;
            justify-content: center;
            flex-wrap: wrap;
        }
        .link {
            display: inline-block;
            padding: 12px 25px;
            border-radius: 50px;
            text-decoration: none;
            font-weight: bold;
            transition: all 0.3s ease;
        }
        .primary {
            background: #43e97b;
            color: white;
        }
        .primary:hover {
            background: #32d76a;
            transform: translateY(-2px);
        }
        .secondary {
            background: #f8f9fa;
            color: #333;
        }
        .secondary:hover {
            background: #e9ecef;
        }
        .session-info {
            background: #e9ecef;
            padding: 15px;
            border-radius: 10px;
            margin-top: 20px;
            font-size: 14px;
            color: #666;
            text-align: left;
        }
        .session-info code {
            background: white;
            padding: 2px 6px;
            border-radius: 4px;
            font-family: monospace;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>📊 Статистика открытий</h1>
        
        <div class="message">
            Здесь отображается информация о том, сколько раз была открыта страница счётчика в текущей сессии.
        </div>
        
        <div class="stats">
            <div class="number"><?php echo $count; ?></div>
            <div class="label">открытий страницы</div>
        </div>
        
        <div class="message">
            <?php if ($count === 0): ?>
                Страница счётчика ещё не была открыта в этой сессии.
            <?php elseif ($count % 3 === 0): ?>
                Вы были перенаправлены сюда после <?php echo $count; ?>-го открытия страницы счётчика!
            <?php else: ?>
                Страница счётчика была открыта <?php echo $count; ?> раз.
                Откройте её ещё <?php echo 3 - ($count % 3); ?> раз для автоматического перенаправления сюда.
            <?php endif; ?>
        </div>
        
        <div class="links">
            <a href="counter.php" class="link primary">Перейти к счётчику</a>
            <a href="index.php" class="link secondary">На главную</a>
        </div>
        
        <div class="session-info">
            <strong>Информация о сессии:</strong><br>
            ID сессии: <code><?php echo session_id(); ?></code><br>
            Для сброса счётчика закройте браузер или очистите cookie сессии.
        </div>
    </div>
</body>
</html>
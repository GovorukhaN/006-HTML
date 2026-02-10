<?php
declare(strict_types=1);

// Получаем текст из GET-параметра
$text = $_GET['text'] ?? 'Текст по умолчанию';

// Очищаем текст от опасных символов (базовая защита)
$text = htmlspecialchars($text, ENT_QUOTES, 'UTF-8');

// Устанавливаем заголовки для скачивания файла
header('Content-Type: text/plain; charset=utf-8');
header('Content-Disposition: attachment; filename="downloaded_file.txt"');
header('Content-Length: ' . strlen($text));

// Отправляем текст
echo $text;
exit; // Важно! Прекращаем выполнение скрипта после отправки файла
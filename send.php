<?php
/**
 * Скрипт отправки заявок в Telegram
 * ПЦ Черёмушки - stroi46.ru
 */

// Настройки Telegram
$botToken = '8778201064:AAG-oHq_B-7Ks_tl_l9tufsvgke3JufnebI';
$chatId = '611398687';

// Защита от спама - простая проверка
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit('Method not allowed');
}

// Получаем данные
$name = isset($_POST['name']) ? trim($_POST['name']) : '';
$phone = isset($_POST['phone']) ? trim($_POST['phone']) : '';

// Валидация
if (empty($name) || empty($phone)) {
    http_response_code(400);
    exit('Заполните все поля');
}

// Очистка данных
$name = htmlspecialchars($name, ENT_QUOTES, 'UTF-8');
$phone = htmlspecialchars($phone, ENT_QUOTES, 'UTF-8');

// Формируем сообщение
$message = "🔔 *Новая заявка с сайта!*\n\n";
$message .= "👤 *Имя:* {$name}\n";
$message .= "📞 *Телефон:* {$phone}\n";
$message .= "⏰ *Время:* " . date('d.m.Y H:i') . "\n";
$message .= "🌐 *Источник:* stroi46.ru";

// Отправляем в Telegram
$url = "https://api.telegram.org/bot{$botToken}/sendMessage";

$data = [
    'chat_id' => $chatId,
    'text' => $message,
    'parse_mode' => 'Markdown'
];

$options = [
    'http' => [
        'method' => 'POST',
        'header' => 'Content-Type: application/x-www-form-urlencoded',
        'content' => http_build_query($data),
        'timeout' => 10
    ]
];

$context = stream_context_create($options);
$result = @file_get_contents($url, false, $context);

if ($result === false) {
    http_response_code(500);
    exit('Ошибка отправки');
}

// Успех
http_response_code(200);
echo 'OK';
?>

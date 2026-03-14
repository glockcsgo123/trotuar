<?php
header('Content-Type: application/json');

// Простая защита - можно добавить пароль
// if ($_POST['password'] !== 'ваш_пароль') { die(json_encode(['success' => false, 'error' => 'Неверный пароль'])); }

// Проверяем наличие файла
if (!isset($_FILES['photo']) || $_FILES['photo']['error'] !== UPLOAD_ERR_OK) {
    echo json_encode(['success' => false, 'error' => 'Файл не загружен']);
    exit;
}

// Получаем имя файла
$filename = isset($_POST['filename']) ? basename($_POST['filename']) : '';
if (empty($filename)) {
    echo json_encode(['success' => false, 'error' => 'Имя файла не указано']);
    exit;
}

// Проверяем расширение
$allowed = ['jpg', 'jpeg', 'png', 'webp', 'gif'];
$ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
if (!in_array($ext, $allowed)) {
    echo json_encode(['success' => false, 'error' => 'Недопустимый формат']);
    exit;
}

// Проверяем что это изображение
$imageInfo = getimagesize($_FILES['photo']['tmp_name']);
if ($imageInfo === false) {
    echo json_encode(['success' => false, 'error' => 'Это не изображение']);
    exit;
}

// Проверяем размер (макс 10 МБ)
if ($_FILES['photo']['size'] > 10 * 1024 * 1024) {
    echo json_encode(['success' => false, 'error' => 'Файл слишком большой']);
    exit;
}

// Путь для сохранения
$uploadDir = __DIR__ . '/img/';
$uploadPath = $uploadDir . $filename;

// Создаём папку если нет
if (!is_dir($uploadDir)) {
    mkdir($uploadDir, 0755, true);
}

// Перемещаем файл
if (move_uploaded_file($_FILES['photo']['tmp_name'], $uploadPath)) {
    echo json_encode(['success' => true]);
} else {
    echo json_encode(['success' => false, 'error' => 'Ошибка сохранения']);
}

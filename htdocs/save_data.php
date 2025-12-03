<?php
// Встановлюємо заголовок, що відповідь буде у форматі JSON
header('Content-Type: application/json');

// Отримуємо JSON-дані, які надіслав Javascript
$jsonData = file_get_contents('php://input');

// Перевіряємо, чи дані отримано
if (!$jsonData) {
    echo json_encode(['status' => 'error', 'message' => 'Немає даних']);
    exit;
}

// Декодуємо JSON 
$data = json_decode($jsonData);
if (json_last_error() !== JSON_ERROR_NONE) {
    echo json_encode(['status' => 'error', 'message' => 'Некоректний JSON']);
    exit;
}

// Зберігаємо дані у файл data.json
$result = file_put_contents('data.json', json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));

if ($result === false) {
    echo json_encode(['status' => 'error', 'message' => 'Не вдалося записати файл']);
} else {
    echo json_encode(['status' => 'success']);
}
?>
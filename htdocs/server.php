<?php
session_start();

$action = $_POST['action'] ?? $_GET['action'] ?? '';

// Очищення історії
if ($action === 'clear') {
    $_SESSION['logs'] = [];
    echo "Cleared";
    exit;
}

// Логування події (Миттєвий запис)
if ($action === 'log') {
    $id = $_POST['id'];
    $msg = $_POST['msg'];
    $clientTime = $_POST['time']; // Час з браузера
    
    $serverTime = microtime(true); // Точний час сервера
    
    $_SESSION['logs'][] = [
        'id' => $id,
        'msg' => $msg,
        'client_time' => $clientTime,
        'server_time' => $serverTime,
        'formatted_srt' => date("H:i:s", (int)$serverTime) . "." . round(($serverTime - (int)$serverTime)*1000)
    ];
    exit;
}

// Отримання логів для таблиці
if ($action === 'get_logs') {
    header('Content-Type: application/json');
    echo json_encode($_SESSION['logs'] ?? []);
    exit;
}
?>
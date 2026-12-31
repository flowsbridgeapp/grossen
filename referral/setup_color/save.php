<?php
/* ============================================================
   save.php — эндпоинт сохранения цветовой схемы в theme.json
   ------------------------------------------------------------
   Принимает JSON:
     {
       "action": "save" | "reset",
       "preset": "default" | "neutral" | "colorful" | "strict" | "custom",
       "colors": { "--ref-...": "#hex", ... }
     }
   Возвращает JSON:
     { "ok": true, "preset": "...", "colors": {...} }
   ============================================================ */

header('Content-Type: application/json; charset=utf-8');

/* Разрешаем только POST */
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['ok' => false, 'error' => 'Method Not Allowed']);
    exit;
}

/* --- Конфигурация --- */
$presetsFile = __DIR__ . '/presets.php';
$themeFile   = __DIR__ . '/theme.json';
$presets     = require $presetsFile;

/* Whitelist допустимых CSS-переменных.
   Всё, что не в списке, будет отброшено. */
$allowedKeys = array_keys($presets['default']['colors']);

/* --- Чтение входных данных --- */
$raw = file_get_contents('php://input');
$input = json_decode($raw, true);

if (!is_array($input)) {
    http_response_code(400);
    echo json_encode(['ok' => false, 'error' => 'Invalid JSON']);
    exit;
}

$action = $input['action'] ?? 'save';
$preset = $input['preset'] ?? 'custom';

/* --- Валидация пресета --- */
if ($preset !== 'custom' && !isset($presets[$preset])) {
    http_response_code(400);
    echo json_encode(['ok' => false, 'error' => 'Unknown preset']);
    exit;
}

/* --- Обработка действий --- */
if ($action === 'reset') {
    /* Сброс: удаляем файл, возвращаем дефолт. */
    if (file_exists($themeFile)) {
        @unlink($themeFile);
    }
    echo json_encode([
        'ok'     => true,
        'preset' => 'default',
        'colors' => $presets['default']['colors'],
    ]);
    exit;
}

/* --- Сборка цветов --- */
if ($preset === 'custom') {
    /* Кастомная схема — берём цвета из payload. */
    $incoming = $input['colors'] ?? [];
    if (!is_array($incoming)) {
        http_response_code(400);
        echo json_encode(['ok' => false, 'error' => 'Invalid colors']);
        exit;
    }

    $colors = [];
    foreach ($incoming as $key => $value) {
        /* Ключ — в whitelist и валидный формат переменной. */
        if (!in_array($key, $allowedKeys, true)) continue;
        if (!preg_match('/^--ref-[a-z0-9-]+$/', $key)) continue;
        /* Значение — валидный HEX (3, 4, 6 или 8 цифр). */
        if (!preg_match('/^#[0-9A-Fa-f]{3,8}$/', (string)$value)) continue;
        $colors[$key] = strtoupper($value);
    }

    /* Если хоть один ключ потерян — предупреждаем. */
    if (count($colors) < count($allowedKeys)) {
        /* Дозаполняем дефолтом пропущенные. */
        foreach ($presets['default']['colors'] as $key => $defValue) {
            if (!isset($colors[$key])) {
                $colors[$key] = $defValue;
            }
        }
    }
} else {
    /* Пресет — берём цвета из пресета как есть. */
    $colors = $presets[$preset]['colors'];
}

/* --- Запись в theme.json --- */
$payload = [
    'preset'     => $preset,
    'colors'     => $colors,
    'updated_at' => date('Y-m-d H:i:s'),
];

$json = json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
if (@file_put_contents($themeFile, $json, LOCK_EX) === false) {
    http_response_code(500);
    echo json_encode(['ok' => false, 'error' => 'Cannot write theme.json']);
    exit;
}

echo json_encode([
    'ok'     => true,
    'preset' => $preset,
    'colors' => $colors,
]);
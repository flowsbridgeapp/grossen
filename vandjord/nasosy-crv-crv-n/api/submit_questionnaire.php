<?php
/**
 * api/submit_questionnaire.php
 * Принимает JSON опросного листа, сохраняет в data/questionnaires/.
 * Возвращает JSON-ответ.
 */
declare(strict_types=1);

header('Content-Type: application/json; charset=utf-8');
header('X-Content-Type-Options: nosniff');
header('Cache-Control: no-store');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'error' => 'Method not allowed. Use POST.']);
    exit;
}

$raw = file_get_contents('php://input');

if ($raw === false || $raw === '') {
    http_response_code(400);
    echo json_encode(['success' => false, 'error' => 'Empty request body.']);
    exit;
}

if (strlen($raw) > 1024 * 1024) { // 1 МБ
    http_response_code(413);
    echo json_encode(['success' => false, 'error' => 'Request body too large.']);
    exit;
}

$data = json_decode($raw, true);

if (json_last_error() !== JSON_ERROR_NONE || !is_array($data)) {
    http_response_code(400);
    echo json_encode([
        'success' => false,
        'error'   => 'Invalid JSON: ' . json_last_error_msg()
    ]);
    exit;
}

/* Метаданные */
$data['_meta'] = [
    'submitted_at' => date('c'),
    'ip'           => $_SERVER['REMOTE_ADDR'] ?? 'unknown',
    'user_agent'   => $_SERVER['HTTP_USER_AGENT'] ?? 'unknown',
    'source'       => 'vandjord/nasosy-crv-crv-n/index.php',
];

/* Директория для сохранения */
$dir = __DIR__ . '/../data/questionnaires/';
if (!is_dir($dir)) {
    if (!mkdir($dir, 0755, true) && !is_dir($dir)) {
        http_response_code(500);
        echo json_encode(['success' => false, 'error' => 'Cannot create data directory.']);
        exit;
    }
}

/* Имя файла */
$filename = 'questionnaire_' . date('Y-m-d_His')
          . '_' . bin2hex(random_bytes(3)) . '.json';
$path = $dir . $filename;

$json = json_encode(
    $data,
    JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES
);

if ($json === false || file_put_contents($path, $json) === false) {
    http_response_code(500);
    echo json_encode(['success' => false, 'error' => 'Failed to save questionnaire.']);
    exit;
}

echo json_encode([
    'success'  => true,
    'id'       => pathinfo($filename, PATHINFO_FILENAME),
    'filename' => $filename,
    'data'     => $data,
], JSON_UNESCAPED_UNICODE);
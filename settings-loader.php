<?php
/**
 * settings-loader.php — мост между admin/settings.json и шаблонами.
 * Подключается в header.php и footer.php.
 *
 * Функции:
 *   gs($key, $default)   — получить значение настройки
 *   gs_tel($key)         — телефон для tel: (очищенный от скобок/пробелов)
 *   gs_mailto($key)      — email для mailto:
 */

if (!function_exists('gs')) {
    function gs($key, $default = '') {
        static $settings = null;
        if ($settings === null) {
            $path = __DIR__ . '/admin/settings.json';
            if (file_exists($path)) {
                $raw = file_get_contents($path);
                $decoded = json_decode($raw, true);
                $settings = is_array($decoded) ? $decoded : array();
            } else {
                $settings = array();
            }
        }
        return isset($settings[$key]) ? $settings[$key] : $default;
    }
}

if (!function_exists('gs_tel')) {
    function gs_tel($key) {
        return preg_replace('/[^0-9+]/', '', gs($key, ''));
    }
}

if (!function_exists('gs_mailto')) {
    function gs_mailto($key) {
        $email = gs($key, '');
        return $email !== '' ? 'mailto:' . $email : '#';
    }
}
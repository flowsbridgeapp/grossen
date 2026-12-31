<?php
/* ============================================================
   helpers.php — универсальные хелперы Grossen Group
   ------------------------------------------------------------
   Подключается один раз из header.php.
   Содержит:
   - функции склонения русских существительных (plural*)
   - полифиллы mb_* функций (если mbstring не установлен)
   ============================================================ */

/* ============================================================
   1. СКЛОНЕНИЕ СУЩЕСТВИТЕЛЬНЫХ
   ============================================================ */

if (!function_exists('plural')) {
    /**
     * Возвращает правильную форму русского существительного
     * в зависимости от предшествующего числа.
     *
     * @example plural(1, 'проект', 'проекта', 'проектов')  → 'проект'
     *          plural(2, 'проект', 'проекта', 'проектов')  → 'проекта'
     *          plural(5, 'проект', 'проекта', 'проектов')  → 'проектов'
     *          plural(11, 'проект', 'проекта', 'проектов') → 'проектов'
     *          plural(21, 'проект', 'проекта', 'проектов') → 'проект'
     *          plural(24, 'регион', 'региона', 'регионов') → 'региона'
     */
    function plural($n, $form1, $form2, $form5) {
        $n  = abs((int)$n) % 100;
        $n1 = $n % 10;

        if ($n > 10 && $n < 20) return $form5;   // 11–19
        if ($n1 > 1 && $n1 < 5) return $form2;   // 2–4
        if ($n1 === 1)          return $form1;   // 1
        return $form5;                            // 0, 5–9, 20
    }
}

if (!function_exists('plural_with_num')) {
    /**
     * Возвращает число вместе с правильно склонённым словом.
     *
     * @example plural_with_num(61, 'проект', 'проекта', 'проектов') → '61 проект'
     *          plural_with_num(62, 'проект', 'проекта', 'проектов') → '62 проекта'
     *          plural_with_num(65, 'проект', 'проекта', 'проектов') → '65 проектов'
     */
    function plural_with_num($n, $form1, $form2, $form5, $sep = ' ') {
        return (int)$n . $sep . plural($n, $form1, $form2, $form5);
    }
}

if (!function_exists('plural_short')) {
    function plural_short($n, $short1, $short5) {
        $n  = abs((int)$n) % 100;
        $n1 = $n % 10;
        if ($n > 10 && $n < 20) return $n . ' ' . $short5;
        if ($n1 === 1)          return $n . ' ' . $short1;
        return $n . ' ' . $short5;
    }
}

/* ============================================================
   2. ПОЛИФИЛЛЫ mb_* ФУНКЦИЙ
   ------------------------------------------------------------
   Нужны, если PHP-расширение mbstring не установлено.
   Реализованы через strtr (для регистра) и preg_match_all
   с /u (для длины и подстроки) — работают с UTF-8 корректно
   для русского и латинского алфавита.
   ============================================================ */

if (!function_exists('mb_strtoupper')) {
    function mb_strtoupper($string, $encoding = null) {
        return strtr(
            (string)$string,
            'abcdefghijklmnopqrstuvwxyzабвгдеёжзийклмнопрстуфхцчшщъыьэюя',
            'ABCDEFGHIJKLMNOPQRSTUVWXYZАБВГДЕЁЖЗИЙКЛМНОПРСТУФХЦЧШЩЪЫЬЭЮЯ'
        );
    }
}

if (!function_exists('mb_strtolower')) {
    function mb_strtolower($string, $encoding = null) {
        return strtr(
            (string)$string,
            'ABCDEFGHIJKLMNOPQRSTUVWXYZАБВГДЕЁЖЗИЙКЛМНОПРСТУФХЦЧШЩЪЫЬЭЮЯ',
            'abcdefghijklmnopqrstuvwxyzабвгдеёжзийклмнопрстуфхцчшщъыьэюя'
        );
    }
}

if (!function_exists('mb_strlen')) {
    function mb_strlen($string, $encoding = null) {
        return (int)preg_match_all('/./us', (string)$string);
    }
}

if (!function_exists('mb_substr')) {
    function mb_substr($string, $start, $length = null, $encoding = null) {
        preg_match_all('/./us', (string)$string, $matches);
        $chars = $matches[0];
        $total = count($chars);
        $start = (int)$start;
        if ($start < 0) $start = max(0, $total + $start);
        if ($length === null) $length = $total - $start;
        $length = (int)$length;
        if ($length < 0) $length = max(0, $total - $start + $length);
        return implode('', array_slice($chars, $start, $length));
    }
}
if (!function_exists('mb_strrpos')) {
    /**
     * Позиция последнего вхождения подстроки (в СИМВОЛАХ, не в байтах).
     * Полифилл для серверов без mbstring.
     *
     * @return int|false Номер символа или false, если не найдено.
     */
    function mb_strrpos($haystack, $needle, $offset = 0, $encoding = null) {
        $haystack = (string)$haystack;
        $needle   = (string)$needle;

        if ($needle === '') return false;

        /* Разбиваем обе строки на UTF-8 символы */
        preg_match_all('/./us', $haystack, $m);
        $chars = $m[0];

        preg_match_all('/./us', $needle, $mN);
        $needleChars = $mN[0];

        $hLen = count($chars);
        $nLen = count($needleChars);

        if ($nLen > $hLen) return false;

        $offset = (int)$offset;
        if ($offset < 0) $offset = max(0, $hLen + $offset);

        /* Ищем с конца */
        for ($i = $hLen - $nLen; $i >= $offset; $i--) {
            $match = true;
            for ($j = 0; $j < $nLen; $j++) {
                if ($chars[$i + $j] !== $needleChars[$j]) {
                    $match = false;
                    break;
                }
            }
            if ($match) return $i;
        }

        return false;
    }
}

if (!function_exists('mb_strpos')) {
    /**
     * Позиция первого вхождения подстроки (в СИМВОЛАХ).
     * Полифилл на случай, если где-то пригодится.
     */
    function mb_strpos($haystack, $needle, $offset = 0, $encoding = null) {
        $haystack = (string)$haystack;
        $needle   = (string)$needle;

        if ($needle === '') return false;

        preg_match_all('/./us', $haystack, $m);
        $chars = $m[0];

        preg_match_all('/./us', $needle, $mN);
        $needleChars = $mN[0];

        $hLen = count($chars);
        $nLen = count($needleChars);

        if ($nLen > $hLen) return false;

        $offset = (int)$offset;
        if ($offset < 0) $offset = max(0, $hLen + $offset);

        for ($i = $offset; $i <= $hLen - $nLen; $i++) {
            $match = true;
            for ($j = 0; $j < $nLen; $j++) {
                if ($chars[$i + $j] !== $needleChars[$j]) {
                    $match = false;
                    break;
                }
            }
            if ($match) return $i;
        }

        return false;
    }
}
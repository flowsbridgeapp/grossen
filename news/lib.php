<?php
/* ============================================================
   news/lib.php — общие функции для раздела новостей
   Grossen Group
   ============================================================ */

if (!function_exists('news_load_data')) {
    /**
     * Читает JSON-файл новостей и возвращает массив.
     * При ошибках возвращает пустой массив — вызывающий код
     * сам решает, что делать.
     */
    function news_load_data(string $file): array
    {
        if (!file_exists($file)) return [];
        $raw = @file_get_contents($file);
        if ($raw === false) return [];
        $data = json_decode($raw, true);
        return is_array($data) ? $data : [];
    }
}

if (!function_exists('news_format_date')) {
    /**
     * Дата в человекочитаемом виде: «7 мая 2014»
     */
    function news_format_date(int $ts): string
    {
        $months = [
            1 => 'января', 2 => 'февраля', 3 => 'марта',
            4 => 'апреля', 5 => 'мая', 6 => 'июня',
            7 => 'июля', 8 => 'августа', 9 => 'сентября',
            10 => 'октября', 11 => 'ноября', 12 => 'декабря',
        ];
        return (int)date('j', $ts)
            . ' ' . ($months[(int)date('n', $ts)] ?? '')
            . ' ' . date('Y', $ts);
    }
}

if (!function_exists('news_is_base64_svg_placeholder')) {
    /**
     * Проверяет, является ли base64-SVG картинкой-заглушкой.
     * Все SVG с длиной декодированного содержимого < 300 байт —
     * служебные пустышки (обычно это <svg width="1" height="1">).
     */
    function news_is_base64_svg_placeholder(string $dataUrl): bool
    {
        if (strpos($dataUrl, 'data:image/svg+xml;base64,') !== 0) return false;
        $b64 = substr($dataUrl, strlen('data:image/svg+xml;base64,'));
        $decoded = base64_decode($b64, true);
        if ($decoded === false) return true;
        return strlen($decoded) < 300;
    }
}

if (!function_exists('news_excerpt')) {
    /**
     * Обрезка текста до N символов с сохранением слова.
     */
    function news_excerpt(string $text, int $limit = 220): string
    {
        $plain = trim(preg_replace('/\s+/u', ' ', $text));
        if (!function_exists('mb_strlen')) {
            return $plain;
        }
        if (mb_strlen($plain) <= $limit) return $plain;

        $cut = mb_substr($plain, 0, $limit);
        $lastSpace = mb_strrpos($cut, ' ');
        if ($lastSpace !== false && $lastSpace > (int)($limit * 0.65)) {
            $cut = mb_substr($cut, 0, $lastSpace);
        }
        return $cut . '…';
    }
}

if (!function_exists('news_normalize_item')) {
    /**
     * Приводит запись из JSON к единому виду.
     * Возвращает:
     *   id, title, date_*, year, full_text, excerpt,
     *   image_url      — путь к полной картинке (для detail.php)
     *   image_thumb    — путь к thumb-версии (для index.php)
     *   image_source   — исходный внешний URL (для справки, не показывается)
     *   img_kind       — none | local | placeholder | external
     *   has_image      — bool (можно ли показывать картинку)
     *   source_url     — ссылка на первоисточник
     */
    function news_normalize_item(array $item, int $index): array
    {
        $title     = trim((string)($item['title'] ?? ''));
        $dateRaw   = (string)($item['date'] ?? '');
        $fullText  = trim((string)($item['full_text'] ?? ''));
        $imageUrl  = $item['image_url'] ?? null;
        $imageThumb= $item['image_thumb'] ?? null;
        $sourceUrl = trim((string)($item['source_url'] ?? ''));

        $ts = $dateRaw !== '' ? strtotime($dateRaw) : false;
        $ts = $ts !== false ? $ts : time();

        /* Определяем статус картинки.
           После переключения на локальные файлы image_url — это
           уже путь вида 'img/N-full.webp'. Но код оставляем
           гибким: если в JSON внезапно окажется внешний URL
           или base64 — не сломаемся. */
        $imgKind = 'none';
        if (is_string($imageUrl) && $imageUrl !== '') {
            if (strpos($imageUrl, 'data:image/svg+xml;base64,') === 0) {
                $imgKind = news_is_base64_svg_placeholder($imageUrl) ? 'placeholder' : 'external';
            } elseif (strpos($imageUrl, 'data:image/') === 0) {
                $imgKind = 'external';
            } elseif (stripos($imageUrl, 'placeholder') !== false
                   || stripos($imageUrl, 'lazy.png')     !== false
                   || stripos($imageUrl, '/images/lazy') !== false) {
                $imgKind = 'placeholder';
            } elseif (strpos($imageUrl, 'img/') === 0) {
                $imgKind = 'local';
            } else {
                $imgKind = 'external';
            }
        }

        /* Если thumb не задан, а картинка локальная — используем полную */
        if (!$imageThumb && $imgKind === 'local') {
            $imageThumb = $imageUrl;
        }

        return [
            'id'           => $index,
            'title'        => $title,
            'date_raw'     => $dateRaw,
            'date_ts'      => $ts,
            'date_human'   => news_format_date($ts),
            'year'         => (int)date('Y', $ts),
            'full_text'    => $fullText,
            'excerpt'      => news_excerpt($fullText),
            'image_url'    => $imageUrl,
            'image_thumb'  => $imageThumb,
            'image_source' => $item['image_source'] ?? null,
            'img_kind'     => $imgKind,
            'has_image'    => in_array($imgKind, ['local', 'external'], true),
            'source_url'   => $sourceUrl,
        ];
    }
}

if (!function_exists('news_normalize_all')) {
    /**
     * Прогоняет массив новостей через нормализацию и сортирует по дате (DESC).
     */
    function news_normalize_all(array $news): array
    {
        $result = [];
        foreach ($news as $i => $item) {
            $result[] = news_normalize_item($item, $i);
        }
        usort($result, function ($a, $b) {
            return $b['date_ts'] <=> $a['date_ts'];
        });
        return $result;
    }
}

if (!function_exists('news_build_url')) {
    /**
     * Собирает URL для index.php, сохраняя текущие фильтры
     * и переопределяя переданные.
     *
     *   news_build_url(['year' => 2014, 'q' => 'danfoss'], ['page' => 2])
     *   → index.php?year=2014&q=danfoss&page=2
     *
     * Пустое значение ('' или null) удаляет параметр.
     */
    function news_build_url(array $base, array $overrides = []): string
    {
        $merged = array_merge($base, $overrides);
        $merged = array_filter($merged, function ($v) {
            return $v !== '' && $v !== null && $v !== 0;
        });
        $qs = http_build_query($merged);
        return 'index.php' . ($qs ? '?' . $qs : '');
    }
}
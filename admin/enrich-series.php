<?php
/**
 * enrich-series.php — автоматическое обогащение products.json
 * 
 * Генерирует осмысленные tags и compare для серий на основе правил.
 * 
 * Использование:
 *   php admin/enrich-series.php --dry-run    # Показать изменения без сохранения
 *   php admin/enrich-series.php              # Применить изменения
 */

if (php_sapi_name() !== 'cli') {
    die("Этот скрипт запускается из командной строки.\n");
}

$root = __DIR__;
$productsFile = $root . '/products.json';
$dryRun = in_array('--dry-run', $argv);

$products = json_decode(file_get_contents($productsFile), true);
$updated = 0;
$skipped = 0;

foreach ($products['series'] as &$s) {
    $brandId = $s['brand_id'] ?? '';
    $categoryKey = $s['category_key'] ?? '';
    $seriesId = $s['id'] ?? '';
    $code = $s['code'] ?? '';
    
    $newTags = generateTags($brandId, $categoryKey, $seriesId, $code, $s);
    $newCompare = generateCompare($brandId, $categoryKey, $seriesId, $code, $s, $products['applications'] ?? []);
    
    $tagsChanged = ($s['tags'] ?? []) !== $newTags;
    $compareChanged = ($s['compare'] ?? []) !== $newCompare;
    
    if ($tagsChanged || $compareChanged) {
        if ($dryRun) {
            echo "📝 $brandId/$categoryKey/$seriesId ($code):\n";
            if ($tagsChanged) {
                echo "   tags: " . json_encode($s['tags'] ?? []) . " → " . json_encode($newTags) . "\n";
            }
            if ($compareChanged) {
                echo "   compare.impeller: " . ($s['compare']['impeller'] ?? '—') . " → " . ($newCompare['impeller'] ?? '—') . "\n";
            }
        } else {
            $s['tags'] = $newTags;
            $s['compare'] = $newCompare;
        }
        $updated++;
    } else {
        $skipped++;
    }
}

if (!$dryRun) {
    file_put_contents($productsFile, json_encode($products, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES));
    echo "✅ Обновлено серий: $updated\n";
    echo "ℹ️  Пропущено (без изменений): $skipped\n";
} else {
    echo "\n🔍 Dry run завершён. Изменения не сохранены.\n";
    echo "   Обновлено бы: $updated серий\n";
    echo "   Пропущено: $skipped серий\n";
}

// ==================== ПРАВИЛА ГЕНЕРАЦИИ ====================

function generateTags($brandId, $categoryKey, $seriesId, $code, $series) {
    $tags = [];
    
    // Базовые теги из технических полей
    if (!empty($series['flow_label'])) $tags[] = $series['flow_label'];
    if (!empty($series['head_label'])) $tags[] = $series['head_label'];
    if (!empty($series['temp_range'])) $tags[] = $series['temp_range'];
    if (!empty($series['in_stock'])) $tags[] = 'в наличии';
    
    // Специфичные теги по категории
    if ($brandId === 'ridan') {
        if ($categoryKey === 'centrifugal') {
            if ($seriesId === 'rv') {
                $tags = array_merge(['ин-лайн', 'DN 32–100', 'PN 16', 'фланцы по ГОСТ'], $tags);
            } elseif ($seriesId === 'rmv') {
                $tags = array_merge(['вертикальный', 'многоступенчатый'], $tags);
            } elseif ($seriesId === 'rmhi') {
                $tags = array_merge(['горизонтальный', 'многоступенчатый', 'фланцы по ГОСТ'], $tags);
            } elseif ($seriesId === 'rh') {
                $tags = array_merge(['консольный', 'фланцы по ГОСТ'], $tags);
            } elseif ($seriesId === 'rhk') {
                $tags = array_merge(['консольный', 'крупный'], $tags);
            }
        } elseif ($categoryKey === 'circulators') {
            if ($seriesId === 'rw') {
                $tags = array_merge(['мокрый ротор', '3 ступени', 'чугун'], $tags);
            } elseif ($seriesId === 'rwe') {
                $tags = array_merge(['мокрый ротор', 'ECM', 'электронное регулирование'], $tags);
            }
        } elseif ($categoryKey === 'drainage') {
            if ($seriesId === 'rd') {
                $tags = array_merge(['погружной', 'поплавок', 'чугун'], $tags);
            } elseif ($seriesId === 'waterjump') {
                $tags = array_merge(['установка', 'накопительная ёмкость', 'автоматика'], $tags);
            }
        }
    } elseif ($brandId === 'grundfos') {
        if ($categoryKey === 'vertical-multi') {
            if (stripos($code, 'CRI') !== false) {
                $tags = array_merge(['нерж. сталь AISI 316', 'агрессивные среды'], $tags);
            } elseif (stripos($code, 'CRE') !== false || stripos($code, 'CRNE') !== false) {
                $tags = array_merge(['частотное регулирование', 'энергоэффективный'], $tags);
            } else {
                $tags = array_merge(['вертикальный', 'многоступенчатый', 'нерж. сталь AISI 304'], $tags);
            }
        } elseif ($categoryKey === 'circulators') {
            if (stripos($code, 'MAGNA3') !== false) {
                $tags = array_merge(['премиум', 'мониторинг', 'EEI ≤ 0.20'], $tags);
            } elseif (stripos($code, 'ALPHA3') !== false) {
                $tags = array_merge(['AUTOADAPT', 'Grundfos GO', 'EEI ≤ 0.20'], $tags);
            } elseif (stripos($code, 'ALPHA2') !== false) {
                $tags = array_merge(['AUTOADAPT', 'EEI ≤ 0.20'], $tags);
            } else {
                $tags = array_merge(['циркуляционный', 'EEI ≤ 0.20'], $tags);
            }
        } elseif ($categoryKey === 'submersible') {
            if (stripos($code, 'Unilift') !== false) {
                $tags = array_merge(['дренажный', 'компактный', 'поплавок', 'IP68'], $tags);
            } elseif (stripos($code, 'SEG') !== false) {
                $tags = array_merge(['режущий механизм', 'волокна', 'IP68'], $tags);
            } elseif (stripos($code, 'SL') !== false) {
                $tags = array_merge(['2-канальное колесо', 'включения', 'IP68'], $tags);
            } elseif (stripos($code, 'SE') !== false) {
                $tags = array_merge(['крупный', '2-канальное колесо', 'IP68'], $tags);
            } elseif (stripos($code, 'SQ') !== false) {
                $tags = array_merge(['скважинный', 'высокий напор', 'IP68'], $tags);
            }
        } elseif ($categoryKey === 'inline-single') {
            if (stripos($code, 'TPE3') !== false) {
                $tags = array_merge(['ин-лайн', 'ЧРП встроен', 'IE5'], $tags);
            } elseif (stripos($code, 'TPE2') !== false) {
                $tags = array_merge(['ин-лайн', 'ЧРП встроен', 'IE4'], $tags);
            } else {
                $tags = array_merge(['ин-лайн', 'IE3'], $tags);
            }
        } elseif ($categoryKey === 'end-suction') {
            if (stripos($code, 'NBE') !== false || stripos($code, 'NKE') !== false) {
                $tags = array_merge(['консольный', 'ЧРП встроен'], $tags);
            } elseif (stripos($code, 'NBG') !== false || stripos($code, 'NKG') !== false) {
                $tags = array_merge(['консольный', 'высокая температура', 'до +200°C'], $tags);
            } else {
                $tags = array_merge(['консольный', 'IE1'], $tags);
            }
        } elseif ($categoryKey === 'horizontal-multi') {
            if (stripos($code, 'CME') !== false) {
                $tags = array_merge(['горизонтальный', 'многоступенчатый', 'ЧРП встроен'], $tags);
            } else {
                $tags = array_merge(['горизонтальный', 'многоступенчатый'], $tags);
            }
        } elseif ($categoryKey === 'semi-submersible') {
            if (stripos($code, 'MTRE') !== false) {
                $tags = array_merge(['полупогружной', 'ЧРП встроен', 'станки'], $tags);
            } else {
                $tags = array_merge(['полупогружной', 'станки', 'СОЖ'], $tags);
            }
        } elseif ($categoryKey === 'booster-sets') {
            if (stripos($code, 'MPC') !== false) {
                $tags = array_merge(['готовая установка', '2–6 насосов', 'ЧРП'], $tags);
            } else {
                $tags = array_merge(['готовая установка', 'каскад'], $tags);
            }
        } elseif ($categoryKey === 'firefighting') {
            if (stripos($code, 'EN') !== false) {
                $tags = array_merge(['пожаротушение', 'электродвигатель', 'сертификат'], $tags);
            } else {
                $tags = array_merge(['пожаротушение', 'дизель', 'сертификат'], $tags);
            }
        } elseif ($categoryKey === 'dosing') {
            if (stripos($code, 'DME') !== false) {
                $tags = array_merge(['Smart Digital', 'до 940 л/ч', 'мембранный'], $tags);
            } elseif (stripos($code, 'DDA') !== false) {
                $tags = array_merge(['цифровой', 'до 200 л/ч', 'мембранный'], $tags);
            } elseif (stripos($code, 'DDC') !== false) {
                $tags = array_merge(['цифровой', 'до 15 л/ч', 'мембранный'], $tags);
            } else {
                $tags = array_merge(['дозировочный', 'мембранный'], $tags);
            }
        }
    } elseif ($brandId === 'vandjord') {
        if ($categoryKey === 'avtomatika') {
            if (stripos($code, 'CONTROL') !== false) {
                $tags = array_merge(['шкаф управления', 'DOL/Y-Δ/Soft', 'IP54/IP65'], $tags);
            } elseif (stripos($code, 'CUE') !== false) {
                $tags = array_merge(['ЧРП', 'PID-регулирование', '4–20 мА'], $tags);
            } elseif (stripos($code, 'MS1') !== false) {
                $tags = array_merge(['поплавковое реле', 'IP68', '2–3 ступени'], $tags);
            } elseif (stripos($code, 'NCT') !== false) {
                $tags = array_merge(['гидростатический датчик', '4–20 мА', 'непрерывный замер'], $tags);
            } elseif (stripos($code, 'IO') !== false) {
                $tags = array_merge(['модуль ввода-вывода', 'RS-485', 'DIN-рейка'], $tags);
            }
        }
    }
    
    return array_slice(array_unique($tags), 0, 6);
}

function generateCompare($brandId, $categoryKey, $seriesId, $code, $series, $applications) {
    // Получаем label применения
    $appLabels = [];
    foreach ($series['applications'] ?? [] as $appId) {
        foreach ($applications as $a) {
            if ($a['id'] === $appId) {
                $appLabels[] = $a['label'];
                break;
            }
        }
    }
    
    $impeller = 'по каталогу';
    $dn = 'по каталогу';
    $flow = $series['flow_label'] ?? '—';
    $head = $series['head_label'] ?? '—';
    $power = 'по каталогу';
    $freePass = '—';
    $medium = $series['temp_range'] ?? 'по каталогу';
    $use = implode(', ', array_slice($appLabels, 0, 2)) ?: 'по каталогу';
    
    // Определяем тип рабочего колеса
    if ($brandId === 'ridan') {
        if ($categoryKey === 'centrifugal') {
            if ($seriesId === 'rv') {
                $impeller = 'Осевое, ин-лайн';
                $dn = '32–100';
            } elseif ($seriesId === 'rmv' || $seriesId === 'rmhi') {
                $impeller = 'Многоступенчатое';
            } elseif ($seriesId === 'rh' || $seriesId === 'rhk') {
                $impeller = 'Радиальное, консольное';
            }
        } elseif ($categoryKey === 'circulators') {
            $impeller = 'Мокрый ротор';
        } elseif ($categoryKey === 'drainage') {
            if ($seriesId === 'rd') {
                $impeller = 'Полуоткрытое / вихревое';
                $freePass = 'по каталогу';
            } elseif ($seriesId === 'waterjump') {
                $impeller = 'Вихревое';
                $freePass = 'по каталогу';
            }
        }
    } elseif ($brandId === 'grundfos') {
        if ($categoryKey === 'vertical-multi') {
            $impeller = 'Многоступенчатое';
            if (stripos($code, 'CRI') !== false) {
                $medium = 'Агрессивные среды';
            }
        } elseif ($categoryKey === 'circulators') {
            $impeller = 'Мокрый ротор';
        } elseif ($categoryKey === 'submersible') {
            if (stripos($code, 'Unilift') !== false) {
                $impeller = 'Вихревое';
            } elseif (stripos($code, 'SEG') !== false) {
                $impeller = 'Режущее';
                $freePass = 'Измельчение';
            } elseif (stripos($code, 'SL') !== false || stripos($code, 'SE') !== false) {
                $impeller = '2-канальное';
                $freePass = 'по каталогу';
            } elseif (stripos($code, 'SQ') !== false) {
                $impeller = 'Центробежное, многоступенчатое';
                $freePass = '—';
            }
        } elseif ($categoryKey === 'inline-single') {
            $impeller = 'Осевое, ин-лайн';
        } elseif ($categoryKey === 'end-suction') {
            $impeller = 'Радиальное, консольное';
        } elseif ($categoryKey === 'horizontal-multi') {
            $impeller = 'Многоступенчатое';
        } elseif ($categoryKey === 'semi-submersible') {
            $impeller = 'Многоступенчатое, полупогружное';
        } elseif ($categoryKey === 'booster-sets' || $categoryKey === 'firefighting') {
            $impeller = '—';
            $flow = '—';
            $head = '—';
            $power = 'по схеме';
        } elseif ($categoryKey === 'dosing') {
            $impeller = 'Мембранное';
            $flow = $series['flow_label'] ?? 'по каталогу';
            $head = $series['pressure_label'] ?? 'по каталогу';
        }
    } elseif ($brandId === 'vandjord') {
        if ($categoryKey === 'avtomatika') {
            $impeller = '—';
            $dn = '—';
            $flow = '—';
            $head = '—';
            $power = 'по схеме';
            $freePass = '—';
            $medium = 'по условиям';
        }
    }
    
    return [
        'impeller' => $impeller,
        'dn' => $dn,
        'flow' => $flow,
        'head' => $head,
        'power' => $power,
        'free_pass' => $freePass,
        'medium' => $medium,
        'use' => $use,
    ];
}
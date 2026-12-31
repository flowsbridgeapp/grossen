<?php
/**
 * generate-hub.php — полная автоматизация генерации страниц-хабов
 * 
 * Использование:
 *   php admin/generate-hub.php --all                      # Все категории (только ready: true)
 *   php admin/generate-hub.php --all --ignore-ready       # Все категории всех брендов (включая Grundfos)
 *   php admin/generate-hub.php ridan centrifugal          # Одна категория
 *   php admin/generate-hub.php ridan centrifugal --force  # Перезапись index.php
 */

if (php_sapi_name() !== 'cli') {
    die("Этот скрипт запускается из командной строки.\n");
}

$root = __DIR__;
$projectRoot = dirname($root);
$hubsFile = $root . '/hubs.json';
$productsFile = $root . '/products.json';
$configFile = $root . '/config.json';

// Парсинг аргументов
$args = array_slice($argv, 1);
$force = in_array('--force', $args);
$ignoreReady = in_array('--ignore-ready', $args);
$args = array_filter($args, function($a) { return $a !== '--force' && $a !== '--ignore-ready'; });
$args = array_values($args);
$all = in_array('--all', $args) || empty($args);

// Загрузка данных
$hubs = file_exists($hubsFile) ? json_decode(file_get_contents($hubsFile), true) ?: array() : array();
$products = json_decode(file_get_contents($productsFile), true) ?: array('series' => array(), 'applications' => array());
$config = json_decode(file_get_contents($configFile), true) ?: array('brands' => array());

// Контент для категорий
$hubContent = getHubContent();

// Обновление общих файлов
updateCommonFiles($root, $projectRoot);

// Обработка категорий
if ($all) {
    foreach ($config['brands'] as $brand) {
        if (!$ignoreReady && empty($brand['ready'])) continue;
        foreach ($brand['categories'] as $category) {
            processCategory($brand, $category, $hubContent, $hubs, $products, $root, $projectRoot, $force);
        }
    }
} else {
    if (count($args) < 2) {
        die("Использование: php generate-hub.php <brand_id> <category_key> [--force] [--all] [--ignore-ready]\n");
    }
    $brandId = $args[0];
    $categoryKey = $args[1];
    
    $brand = null;
    $category = null;
    foreach ($config['brands'] as $b) {
        if ($b['id'] === $brandId) {
            $brand = $b;
            foreach ($b['categories'] as $c) {
                if ($c['key'] === $categoryKey) { $category = $c; break; }
            }
            break;
        }
    }
    
    if (!$brand || !$category) {
        die("❌ Бренд '$brandId' или категория '$categoryKey' не найдены в config.json\n");
    }
    
    processCategory($brand, $category, $hubContent, $hubs, $products, $root, $projectRoot, $force);
}

// Сохранение данных
file_put_contents($hubsFile, json_encode($hubs, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES));
file_put_contents($productsFile, json_encode($products, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES));

echo "\n✅ Готово! hubs.json и products.json обновлены.\n";

// ==================== ФУНКЦИИ ====================

function getCategoryFolderName($href) {
    if (empty($href)) return null;
    $parts = explode('/', rtrim($href, '/'));
    if (count($parts) >= 2) {
        return $parts[count($parts) - 2];
    }
    return null;
}

function processCategory($brand, $category, $hubContent, &$hubs, &$products, $root, $projectRoot, $force) {
    $brandId = $brand['id'];
    $categoryKey = $category['key'];
    $categoryLabel = $category['label'];
    $hubKey = $brandId . '/' . $categoryKey;
    
    $folderName = getCategoryFolderName($category['href'] ?? '');
    if (!$folderName) {
        echo "\n⚠️  $hubKey: не удалось определить путь (href пустой)\n";
        return;
    }
    
    $categoryDir = $projectRoot . '/' . $brandId . '/' . $folderName;
    
    echo "\n📦 Обработка: $hubKey (папка: $folderName)\n";
    
    if (!is_dir($categoryDir)) {
        echo "   ⚠️  Папка не найдена: $categoryDir (пропуск)\n";
        return;
    }
    
    $indexFile = $categoryDir . '/index.php';
    if (file_exists($indexFile) && !$force) {
        echo "   ⚠️  index.php существует (используйте --force для перезаписи)\n";
    } else {
        $indexContent = generateIndexPhp($brandId, $categoryKey, $categoryLabel);
        file_put_contents($indexFile, $indexContent);
        echo "   ✅ index.php создан/перезаписан\n";
    }
    
    if (isset($hubContent[$hubKey])) {
        $hubData = $hubContent[$hubKey];
        echo "   ✅ hubs.json: реальный контент\n";
    } else {
        $hubData = generateAutoHub($brandId, $categoryKey, $categoryLabel, $products);
        echo "   ⚠️  hubs.json: автогенерация из products.json\n";
    }
    $hubs[$hubKey] = $hubData;
    
    $updatedSeries = 0;
    foreach ($products['series'] as &$s) {
        if (($s['brand_id'] ?? '') === $brandId && ($s['category_key'] ?? '') === $categoryKey) {
            if (!isset($s['tags'])) {
                $s['tags'] = generateTags($s);
                $updatedSeries++;
            }
            if (!isset($s['compare'])) {
                $s['compare'] = generateCompare($s, $products['applications'] ?? array());
                $updatedSeries++;
            }
        }
    }
    if ($updatedSeries > 0) {
        echo "   ✅ products.json: обновлено серий: $updatedSeries\n";
    } else {
        echo "   ℹ️  products.json: серии уже дополнены\n";
    }
}

function generateIndexPhp($brandId, $categoryKey, $categoryLabel) {
    return <<<PHP
<?php
/**
 * Хаб категории: {$categoryLabel}
 * Контент берётся из admin/hubs.json (ключ {$brandId}/{$categoryKey}).
 */
\$base_path = '../../';
require_once __DIR__ . '/../../admin/classes/ProductManager.php';
require_once __DIR__ . '/../../admin/classes/DataManager.php';
\$pm = new ProductManager();
\$dm = new DataManager();

\$brandId = '{$brandId}';
\$categoryKey = '{$categoryKey}';
\$hub = \$dm->getHub(\$brandId, \$categoryKey);
\$seriesList = \$pm->getSeriesByBrandCategory(\$brandId, \$categoryKey);
\$apps = \$pm->getApplications();

\$categoryLabel = '{$categoryLabel}';
foreach (\$dm->getBrands() as \$b) {
    if (\$b['id'] === \$brandId) {
        foreach (\$b['categories'] ?? array() as \$c) {
            if (\$c['key'] === \$categoryKey) { \$categoryLabel = \$c['label']; break; }
        }
        break;
    }
}

\$page_title = (\$hub['hero']['title'] ?? \$categoryLabel) . ' | Grossen Group';
\$page_description = \$hub['hero']['lead'] ?? 'Каталог серий категории ' . \$categoryLabel;
\$current_page = 'catalog';

require __DIR__ . '/../../header.php';
require __DIR__ . '/../../admin/templates/catalog-hub.php';
require __DIR__ . '/../../footer.php';
?>
PHP;
}

function generateTags($series) {
    $tags = array();
    if (!empty($series['equipment_type'])) $tags[] = $series['equipment_type'];
    if (!empty($series['flow_label'])) $tags[] = $series['flow_label'];
    if (!empty($series['head_label'])) $tags[] = $series['head_label'];
    if (!empty($series['temp_range'])) $tags[] = $series['temp_range'];
    if (!empty($series['in_stock'])) $tags[] = 'в наличии';
    return array_slice(array_unique($tags), 0, 5);
}

function generateCompare($series, $applications) {
    $appLabels = array();
    foreach ($series['applications'] ?? array() as $appId) {
        foreach ($applications as $a) {
            if ($a['id'] === $appId) { $appLabels[] = $a['label']; break; }
        }
    }
    
    return array(
        'impeller' => $series['equipment_type'] ?? 'по каталогу',
        'dn' => 'по каталогу',
        'flow' => $series['flow_label'] ?? '—',
        'head' => $series['head_label'] ?? '—',
        'power' => 'по каталогу',
        'free_pass' => '—',
        'medium' => $series['temp_range'] ?? 'по каталогу',
        'use' => implode(', ', array_slice($appLabels, 0, 2)) ?: 'по каталогу',
    );
}

function generateAutoHub($brandId, $categoryKey, $categoryLabel, $products) {
    $seriesList = array_filter($products['series'], function($s) use ($brandId, $categoryKey) {
        return ($s['brand_id'] ?? '') === $brandId && ($s['category_key'] ?? '') === $categoryKey;
    });
    $seriesCount = count($seriesList);
    
    $codes = array();
    foreach ($seriesList as $s) {
        if (!empty($s['code'])) $codes[] = $s['code'];
    }
    
    $appLabels = array();
    foreach ($seriesList as $s) {
        foreach ($s['applications'] ?? array() as $appId) {
            foreach ($products['applications'] as $a) {
                if ($a['id'] === $appId && !in_array($a['label'], $appLabels)) {
                    $appLabels[] = $a['label'];
                }
            }
        }
    }
    
    $maxFlow = 0; $maxHead = 0;
    foreach ($seriesList as $s) {
        if (!empty($s['flow_max']) && $s['flow_max'] > $maxFlow) $maxFlow = $s['flow_max'];
        if (!empty($s['head_max']) && $s['head_max'] > $maxHead) $maxHead = $s['head_max'];
    }
    
    return array(
        'hero' => array(
            'badge' => 'Категория оборудования',
            'title' => $categoryLabel,
            'lead' => "Каталог серий категории «{$categoryLabel}». {$seriesCount} серий для различных задач.",
            'facts' => array_filter(array(
                array('v' => (string)$seriesCount, 'l' => 'серий'),
                $maxFlow > 0 ? array('v' => 'до ' . $maxFlow . ' м³/ч', 'l' => 'подача') : null,
                $maxHead > 0 ? array('v' => 'до ' . $maxHead . ' м', 'l' => 'напор') : null,
                !empty($appLabels) ? array('v' => implode(' · ', array_slice($appLabels, 0, 2)), 'l' => 'применение') : null,
            )),
            'image' => 'img/hero.webp',
            'caption' => $categoryLabel,
        ),
        'overview' => array(
            'eyebrow' => 'Обзор категории',
            'title' => $categoryLabel,
            'paragraphs' => array(
                "Категория «{$categoryLabel}» включает {$seriesCount} серий оборудования.",
                !empty($appLabels) ? "Применение: " . implode(', ', $appLabels) . "." : "",
            ),
            'tabs' => array(),
        ),
        'quickpick' => array(
            'eyebrow' => 'Быстрый подбор',
            'title' => 'Типовые задачи',
            'sub' => 'Выберите задачу — мы подберём серию.',
            'cards' => array(),
        ),
        'catalog' => array(
            'eyebrow' => 'Каталог серий',
            'title' => 'Серии оборудования',
            'sub' => $seriesCount . ' серий в категории.',
            'filters' => array('Все серии', 'В наличии'),
        ),
        'compare' => array(
            'eyebrow' => 'Сравнение',
            'title' => 'Сравнение серий',
            'sub' => 'Сводная таблица для предварительного выбора.',
            'columns' => array('Серия', 'Рабочее колесо', 'DN', 'Подача', 'Напор', 'Мощность', 'Свободный проход', 'Среда', 'Типовое применение'),
        ),
        'why' => array(
            'eyebrow' => 'Почему Grossen',
            'title' => 'Преимущества работы с нами',
            'sub' => 'Официальный дилер с сервисной поддержкой.',
            'cards' => array(
                array('title' => 'Подбор по рабочей точке', 'text' => 'Инженер проверяет характеристику насоса под вашу систему.'),
                array('title' => 'Наличие на складе', 'text' => 'Типовые позиции отгружаем со склада в Москве и Перми.'),
                array('title' => 'Сервис и ЗИП', 'text' => 'Гарантийный и постгарантийный ремонт, запасные части.'),
                array('title' => 'Документация', 'text' => 'Паспорта, чертежи, сертификаты в комплекте поставки.'),
            ),
        ),
        'faq' => array(
            'eyebrow' => 'FAQ',
            'title' => 'Частые вопросы',
            'items' => array(
                array('q' => 'Как подобрать оборудование?', 'a' => 'Пришлите расход, напор и характеристику среды — инженер подберёт типоразмер и подготовит КП.'),
                array('q' => 'Есть ли оборудование в наличии?', 'a' => 'Типовые позиции отгружаем со склада; редкие типоразмеры — под заказ.'),
                array('q' => 'Можно ли получить КП?', 'a' => 'Да. Оставьте заявку или свяжитесь по телефону 8 (495) 580-95-89.'),
            ),
        ),
        'crosslinks' => array(
            'title' => 'Другие категории',
            'items' => array(),
        ),
    );
}

function updateCommonFiles($root, $projectRoot) {
    $dataManagerFile = $root . '/classes/DataManager.php';
    if (file_exists($dataManagerFile)) {
        $content = file_get_contents($dataManagerFile);
        if (strpos($content, "'hubs'") === false) {
            $content = str_replace(
                "'settings'  => \$this->root . '/settings.json',",
                "'settings'  => \$this->root . '/settings.json',\n            'hubs'      => \$this->root . '/hubs.json',",
                $content
            );
            $content = str_replace(
                "\$this->data['settings']  = \$this->readJson(\$this->files['settings'],  array());",
                "\$this->data['settings']  = \$this->readJson(\$this->files['settings'],  array());\n        \$this->data['hubs']      = \$this->readJson(\$this->files['hubs'],      array());",
                $content
            );
            $method = "\n    public function getHub(\$brandId, \$key) {\n        return \$this->data['hubs'][\$brandId . '/' . \$key] ?? null;\n    }\n";
            $content = str_replace("    /* ---------- БРЕНДЫ ---------- */", $method . "\n    /* ---------- БРЕНДЫ ---------- */", $content);
            file_put_contents($dataManagerFile, $content);
            echo "✅ DataManager.php обновлён\n";
        } else {
            echo "ℹ️  DataManager.php уже содержит hubs\n";
        }
    }
    
    $cssFile = $projectRoot . '/css/style.css';
    if (file_exists($cssFile)) {
        $content = file_get_contents($cssFile);
        if (strpos($content, '.hub-tabs') === false) {
            $css = getHubCss();
            file_put_contents($cssFile, $content . "\n" . $css);
            echo "✅ style.css обновлён (добавлены стили hub-*)\n";
        } else {
            echo "ℹ️  style.css уже содержит стили hub-*\n";
        }
    }
    
    $jsFile = $projectRoot . '/js/hub-tabs.js';
    if (!file_exists($jsFile)) {
        file_put_contents($jsFile, getHubTabsJs());
        echo "✅ js/hub-tabs.js создан\n";
    } else {
        echo "ℹ️  js/hub-tabs.js существует\n";
    }
}

function getHubContent() {
    return array(
        // ==================== RIDAN: ЦИРКУЛЯЦИОННЫЕ ====================
        'ridan/circulators' => array(
            'hero' => array(
                'badge' => 'Категория оборудования',
                'title' => 'Циркуляционные насосы',
                'lead' => 'Две линейки циркуляционных насосов с мокрым ротором: базовая RW с переключением скоростей и энергоэффективная RWE со встроенным электронным регулированием. Применяются в системах отопления и горячего водоснабжения.',
                'facts' => array(
                    array('v' => '2', 'l' => 'серии'),
                    array('v' => 'мокрый ротор', 'l' => 'конструкция'),
                    array('v' => '3 скорости', 'l' => 'режима работы'),
                    array('v' => 'отопление · ГВС', 'l' => 'применение'),
                ),
                'image' => 'img/hero.webp',
                'caption' => 'Циркуляционный насос с мокрым ротором',
            ),
            'overview' => array(
                'eyebrow' => 'Обзор категории',
                'title' => 'Равномерный прогрев зависит от правильного подбора',
                'paragraphs' => array(
                    'Неудачно подобранный циркуляционный насос редко ломается сразу. Проблема проявляется иначе: шум в клапанах, холодные дальние стояки, перерасход электроэнергии. Подбор идёт по рабочей точке контура — расходу и потерям давления в самой нагруженной ветке. Завышенный напор создаёт шум и тратит энергию впустую, заниженный — оставляет часть системы холодной.',
                    'Серия RW работает в трёх скоростных режимах, которые переключаются вручную. Серия RWE оснащена ECM-двигателем и поддерживает постоянный или пропорциональный напор: при закрытии термостатических клапанов потребление падает автоматически. Для реконструкции это способ сократить расход без замены трубопровода.',
                    'В контурах ГВС обращают внимание на температуру среды и материал уплотнений. Для систем с частыми включениями важны защита от сухого хода и грамотная настройка байпаса.',
                    'Перед подбором проверяем: рабочую точку контура, температуру и давление среды, совместимость с существующей обвязкой, возможность установки энергоэффективного насоса без замены корпуса.',
                ),
                'tabs' => array(
                    array('name' => 'Задачи', 'items' => array(
                        array('n' => '01', 'title' => 'Отопление', 'text' => 'Циркуляция теплоносителя в радиаторных и напольных системах, балансировка контуров между ветками.'),
                        array('n' => '02', 'title' => 'ГВС и рециркуляция', 'text' => 'Поддержание температуры в контуре горячей воды, сокращение времени ожидания воды у потребителя.'),
                        array('n' => '03', 'title' => 'Реконструкция', 'text' => 'Замена старого насоса на энергоэффективный без переделки трубопровода и обвязки.'),
                    )),
                    array('name' => 'Конструкция', 'items' => array(
                        array('n' => '01', 'title' => 'Мокрый ротор', 'text' => 'Подшипники скольжения смазываются перекачиваемой средой. Насос работает тихо и не требует регулярного обслуживания.'),
                        array('n' => '02', 'title' => 'Электронное регулирование', 'text' => 'RWE поддерживает постоянный или пропорциональный напор. Потребление снижается при закрытии клапанов.'),
                        array('n' => '03', 'title' => 'Корпус и уплотнения', 'text' => 'Чугун или бронза, уплотнения из EPDM. Для ГВС доступно исполнение под повышенную температуру.'),
                    )),
                    array('name' => 'Эксплуатация', 'items' => array(
                        array('n' => '01', 'title' => 'Настройка', 'text' => 'Режим и ступень скорости выбирают по фактическому перепаду температуры в контуре.'),
                        array('n' => '02', 'title' => 'Защита', 'text' => 'Работа без воды быстро выводит подшипники из строя. Проверяем наличие среды и настройку защиты.'),
                        array('n' => '03', 'title' => 'Замена', 'text' => 'Монтажная длина и присоединительные размеры совместимы с типовыми узлами обвязки.'),
                    )),
                ),
            ),
            'quickpick' => array(
                'eyebrow' => 'Быстрый подбор',
                'title' => 'Типовые задачи',
                'sub' => 'Для небольшого объекта достаточно расчёта контура, для реконструкции — проверки совместимости.',
                'cards' => array(
                    array('title' => 'Неравномерный прогрев', 'text' => 'Дальние стояки остаются холодными. Проверяем потери давления и подбираем насос по рабочей точке, а не «на ступень выше».', 'codes' => array('RW', 'RWE')),
                    array('title' => 'Рециркуляция ГВС', 'text' => 'Нужно сократить время ожидания горячей воды и удержать температуру в контуре.', 'codes' => array('RW')),
                    array('title' => 'Снижение энергопотребления', 'text' => 'Замена на RWE с электронным регулированием окупается на системах с переменной нагрузкой.', 'codes' => array('RWE')),
                    array('title' => 'Шум в клапанах', 'text' => 'Признак завышенного напора. Снижаем скорость или переходим на пропорциональный режим.', 'codes' => array('RWE')),
                ),
            ),
            'catalog' => array(
                'eyebrow' => 'Каталог серий',
                'title' => 'Серии оборудования',
                'sub' => 'Базовая и энергоэффективная линейки.',
                'filters' => array('Все серии', 'Базовые', 'С электронным регулированием', 'В наличии'),
            ),
            'compare' => array(
                'eyebrow' => 'Сравнение',
                'title' => 'RW или RWE',
                'sub' => 'Ключевая разница — в способе регулирования и уровне энергопотребления.',
                'columns' => array('Серия', 'Рабочее колесо', 'DN', 'Подача', 'Напор', 'Мощность', 'Свободный проход', 'Среда', 'Типовое применение'),
            ),
            'why' => array(
                'eyebrow' => 'Почему Grossen',
                'title' => 'Что важно при замене насоса',
                'sub' => 'Сам насос — простая часть задачи. Сложность — в совместимости с существующей системой.',
                'cards' => array(
                    array('title' => 'Расчёт контура', 'text' => 'Считаем потери в самой нагруженной ветке, а не по площади здания.'),
                    array('title' => 'Совместимость', 'text' => 'Проверяем монтажную длину и присоединительные размеры до поставки.'),
                    array('title' => 'Настройка режима', 'text' => 'Помогаем выбрать режим и ступень, чтобы избежать шума и перерасхода.'),
                    array('title' => 'Сервис', 'text' => 'Замена уплотнений и подшипников, поставка ЗИП со склада.'),
                ),
            ),
            'faq' => array(
                'eyebrow' => 'FAQ',
                'title' => 'Частые вопросы',
                'items' => array(
                    array('q' => 'Как выбрать между RW и RWE?', 'a' => 'При постоянной нагрузке и ограниченном бюджете достаточно RW. Если система работает с переменным расходом — термостаты, балансировка, ночной режим — RWE снижает потребление и шум за счёт электронного регулирования.'),
                    array('q' => 'Можно ли заменить насос без слива системы?', 'a' => 'Если на трубопроводе есть отсекающие клапаны — да. Если клапанов нет, их устанавливают при замене: это дешевле, чем каждый раз сливать контур.'),
                    array('q' => 'Почему насос шумит?', 'a' => 'Три основные причины: завышенный напор, воздух в контуре, работа на недостаточном расходе. Начинаем с проверки режима и удаления воздуха.'),
                    array('q' => 'Нужен ли байпас?', 'a' => 'Для насосов с электронным регулированием байпас обычно не нужен. Но при полностью закрытых клапанах требуется минимальный проток — это проверяем по характеристике контура.'),
                ),
            ),
            'crosslinks' => array(
                'title' => 'Другие категории РИДАН',
                'items' => array(
                    array('label' => 'Центробежные насосы', 'meta' => '5 серий · RV, RMV, RH', 'href' => '../centrifugal/index.php'),
                    array('label' => 'Дренажные насосы', 'meta' => '2 серии · RD, WaterJump', 'href' => '../drainage/index.php'),
                ),
            ),
        ),

        // ==================== RIDAN: ЦЕНТРОБЕЖНЫЕ ====================
        'ridan/centrifugal' => array(
            'hero' => array(
                'badge' => 'Категория оборудования',
                'title' => 'Центробежные насосы',
                'lead' => 'Линейка центробежных насосов российского производства: «ин-лайн» RV, вертикальные многоступенчатые RMV, горизонтальные RMHI, консольные RH и RHK. Фланцы по ГОСТ, ремонтная база и склад ЗИП в России.',
                'facts' => array(
                    array('v' => '5', 'l' => 'серий'),
                    array('v' => 'до 2025 м³/ч', 'l' => 'подача'),
                    array('v' => 'до 156,8 м', 'l' => 'напор'),
                    array('v' => 'ГОСТ 33259', 'l' => 'фланцы'),
                ),
                'image' => 'img/hero.webp',
                'caption' => 'Вертикальный многоступенчатый насос серии RMV',
            ),
            'overview' => array(
                'eyebrow' => 'Обзор категории',
                'title' => 'Российское производство с понятной сервисной историей',
                'paragraphs' => array(
                    'На объектах с требованиями импортозамещения РИДАН часто становится единственным вариантом, который проходит согласование без исключений. Линейка закрывает те же задачи, что и импортные аналоги.',
                    '«Ин-лайн» RV встраивается в трубопровод и используется в повысительных узлах. Вертикальные многоступенчатые RMV работают в водоснабжении и технологических контурах. Горизонтальные RMHI дают высокий напор при небольшом расходе. Консольные RH и RHK обеспечивают большие подачи.',
                    'Присоединительные размеры по ГОСТ упрощают замену насосов в существующих узлах и согласование с проектировщиками: не нужно пересчитывать фланцы и подбирать переходы. Это же снимает вопросы при экспертизе проектной документации.',
                    'Для эксплуатирующих организаций отдельный плюс — ремонтная база и склад запасных частей в России. Уплотнения, подшипники и рабочие колёса не приходится ждать из-за границы.',
                    'РИДАН — лучший выбор, когда требуется российское происхождение оборудования, замена импортного насоса без переделки обвязки или быстрый ремонт с наличием ЗИП.',
                ),
                'tabs' => array(
                    array('name' => 'Задачи', 'items' => array(
                        array('n' => '01', 'title' => 'Водоснабжение и повышение давления', 'text' => 'Подача воды в здание, подпитка сети, поддержание давления в ИТП и насосных станциях.'),
                        array('n' => '02', 'title' => 'Отопление и ГВС', 'text' => 'Циркуляция теплоносителя, работа при повышенной температуре среды.'),
                        array('n' => '03', 'title' => 'Технологические системы', 'text' => 'Промывка, оборотное водоснабжение, подача в технологический контур.'),
                    )),
                    array('name' => 'Конструкция', 'items' => array(
                        array('n' => '01', 'title' => 'Многоступенчатая схема', 'text' => 'Высокий напор в компактном корпусе: RMV и RMHI при небольшом расходе.'),
                        array('n' => '02', 'title' => 'Консольное исполнение', 'text' => 'RH и RHK — большие подачи при высоком КПД, обслуживание без демонтажа трубопровода.'),
                        array('n' => '03', 'title' => 'Присоединения по ГОСТ', 'text' => 'Фланцы и размеры совпадают с типовыми узлами, замена проходит без переходников.'),
                    )),
                    array('name' => 'Эксплуатация', 'items' => array(
                        array('n' => '01', 'title' => 'Ремонт в России', 'text' => 'Сервис и запасные части без ожидания импортной логистики.'),
                        array('n' => '02', 'title' => 'Документация', 'text' => 'Паспорт, руководство, чертежи и сертификаты на русском языке.'),
                        array('n' => '03', 'title' => 'Подбор аналога', 'text' => 'Подбираем РИДАН взамен импортного насоса по рабочей точке и присоединительным размерам.'),
                    )),
                ),
            ),
            'quickpick' => array(
                'eyebrow' => 'Быстрый подбор',
                'title' => 'Типовые задачи',
                'sub' => 'Если стоит вопрос импортозамещения — начинаем с подбора аналога по рабочей точке.',
                'cards' => array(
                    array('title' => 'Замена импортного насоса', 'text' => 'Сверяем рабочую точку, присоединительные размеры и габариты, чтобы обойтись без переделки узла.', 'codes' => array('RV', 'RMV')),
                    array('title' => 'Водоснабжение здания', 'text' => 'Подбираем «ин-лайн» или многоступенчатый насос с фланцами по ГОСТ и запасом по напору.', 'codes' => array('RV', 'RMV')),
                    array('title' => 'Пожарный водопровод', 'text' => 'Требования к напору и резервированию: основной и резервный насос, обвязка, шкаф управления.', 'codes' => array('RH', 'RHK')),
                    array('title' => 'Технологическая линия', 'text' => 'Высокий напор при небольшом расходе — горизонтальный многоступенчатый RMHI.', 'codes' => array('RMHI')),
                ),
            ),
            'catalog' => array(
                'eyebrow' => 'Каталог серий',
                'title' => 'Серии оборудования',
                'sub' => 'Пять конструктивных схем: от компактного «ин-лайн» до крупного консольного насоса.',
                'filters' => array('Все серии', '«Ин-лайн»', 'Многоступенчатые', 'Консольные', 'В наличии'),
            ),
            'compare' => array(
                'eyebrow' => 'Сравнение',
                'title' => 'Чем серии отличаются',
                'sub' => 'Сводная таблица для предварительного выбора. Точные характеристики типоразмера — в каталоге РИДАН.',
                'columns' => array('Серия', 'Рабочее колесо', 'DN', 'Подача', 'Напор', 'Мощность', 'Свободный проход', 'Среда', 'Типовое применение'),
            ),
            'why' => array(
                'eyebrow' => 'Почему РИДАН',
                'title' => 'Аргументы для проекта и закупки',
                'sub' => 'Четыре причины рассматривать российского производителя.',
                'cards' => array(
                    array('title' => 'Российское производство', 'text' => 'Проходит согласование на объектах с требованиями импортозамещения.'),
                    array('title' => 'Присоединения по ГОСТ', 'text' => 'Замена без переходников и пересчёта обвязки, проще экспертиза проекта.'),
                    array('title' => 'Ремонт и ЗИП в РФ', 'text' => 'Уплотнения, подшипники и колёса — со склада, без импортной логистики.'),
                    array('title' => 'Документация на русском', 'text' => 'Паспорт, руководство, чертежи и сертификаты в комплекте поставки.'),
                ),
            ),
            'faq' => array(
                'eyebrow' => 'FAQ',
                'title' => 'Частые вопросы',
                'items' => array(
                    array('q' => 'Можно ли заменить импортный насос на РИДАН без переделки узла?', 'a' => 'В большинстве случаев да, если совпадают рабочая точка и присоединительные размеры. Сверяем характеристику, габариты, расположение патрубков и материал уплотнений. Если параметры не совпадают — предлагаем решение с переходными фланцами или подбираем другую серию.'),
                    array('q' => 'Насколько РИДАН уступает импортным аналогам по КПД?', 'a' => 'На номинальном режиме разница обычно в пределах 2–5 %. На практике важнее точность подбора: насос, работающий вдали от оптимальной точки, проигрывает больше, чем разница между брендами.'),
                    array('q' => 'Есть ли насосы в наличии?', 'a' => 'Типовые позиции отгружаем со склада; редкие типоразмеры — под заказ с подтверждённым сроком. Наличие уточняем при запросе и фиксируем в спецификации.'),
                    array('q' => 'Кто выполняет гарантийный ремонт?', 'a' => 'Мы — сертифицированный сервисный центр. Гарантийные и постгарантийные работы выполняем на своей базе, запасные части поставляем со склада.'),
                ),
            ),
            'crosslinks' => array(
                'title' => 'Другие категории РИДАН',
                'items' => array(
                    array('label' => 'Циркуляционные насосы', 'meta' => '2 серии · RW, RWE', 'href' => '../circulators/index.php'),
                    array('label' => 'Дренажные насосы', 'meta' => '2 серии · RD, WaterJump', 'href' => '../drainage/index.php'),
                ),
            ),
        ),

        // ==================== RIDAN: ДРЕНАЖНЫЕ ====================
        'ridan/drainage' => array(
            'hero' => array(
                'badge' => 'Категория оборудования',
                'title' => 'Дренажные насосы',
                'lead' => 'Погружные дренажные насосы для откачки загрязнённых вод и насосные установки для отвода стоков там, где самотечная канализация невозможна.',
                'facts' => array(
                    array('v' => '2', 'l' => 'серии'),
                    array('v' => 'поплавок', 'l' => 'автоматика'),
                    array('v' => 'чугун / нерж.', 'l' => 'материалы'),
                    array('v' => 'РФ', 'l' => 'производство'),
                ),
                'image' => 'img/hero.webp',
                'caption' => 'Погружной дренажный насос с поплавковым датчиком',
            ),
            'overview' => array(
                'eyebrow' => 'Обзор категории',
                'title' => 'Когда нужен насос, а когда — установка',
                'paragraphs' => array(
                    'Разница принципиальная: насос ставится в приямок или резервуар, установка приходит собранной и подключается к сантехприборам.',
                    'Дренажный насос RD решает задачи водоотведения: подвалы, приямки, котлованы, ливневые колодцы. Ключевые параметры — свободный проход, напор и минимальный уровень останова: если насос не может откачать воду до нужной отметки, он начинает работать «всухую» и перегревается.',
                    'Установка WaterJump нужна там, где стоки нельзя отвести самотёком: подвал, цокольный этаж, кухня в реконструированном здании. Она собирается на раме с накопительной ёмкостью, насосом и автоматикой и подключается к выпускному трубопроводу.',
                    'Для объектов с требованиями импортозамещения РИДАН удобен: российское производство, документация на русском и ремонт в РФ без импортной логистики.',
                    'Что уточняем при подборе: состав среды и размер включений, приток (л/с или м³/ч), высоту подъёма и длину напорного трубопровода, температуру и необходимость автоматики.',
                ),
                'tabs' => array(
                    array('name' => 'Задачи', 'items' => array(
                        array('n' => '01', 'title' => 'Подтопление и водоотведение', 'text' => 'Откачка воды из подвалов, приямков, техподполий и котлованов.'),
                        array('n' => '02', 'title' => 'Стоки без самотёка', 'text' => 'Отвод стоков от сантехприборов в подвальных и цокольных помещениях.'),
                        array('n' => '03', 'title' => 'Ливневые и талые воды', 'text' => 'Перекачка дождевых стоков из приёмных резервуаров.'),
                    )),
                    array('name' => 'Конструкция', 'items' => array(
                        array('n' => '01', 'title' => 'Поплавковая автоматика', 'text' => 'Насос включается и отключается по уровню, без участия персонала.'),
                        array('n' => '02', 'title' => 'Материалы', 'text' => 'Чугун и нержавеющая сталь; рабочее колесо подбирается под состав среды.'),
                        array('n' => '03', 'title' => 'Накопительная ёмкость', 'text' => 'В установках WaterJump: сбор стоков, затем перекачка под напором.'),
                    )),
                    array('name' => 'Эксплуатация', 'items' => array(
                        array('n' => '01', 'title' => 'Минимальный уровень', 'text' => 'Проверяем, до какой отметки насос откачивает воду без риска сухого хода.'),
                        array('n' => '02', 'title' => 'Обслуживание', 'text' => 'Очистка решётки и проверка поплавка — основной регламент.'),
                        array('n' => '03', 'title' => 'ЗИП', 'text' => 'Уплотнения, поплавки и рабочие колёса со склада.'),
                    )),
                ),
            ),
            'quickpick' => array(
                'eyebrow' => 'Быстрый подбор',
                'title' => 'Типовые задачи',
                'sub' => 'Два сценария — насос в приямок или готовая установка.',
                'cards' => array(
                    array('title' => 'Затопление подвала', 'text' => 'Нужен насос с поплавком и низким уровнем останова; проверяем объём приямка и приток.', 'codes' => array('RD')),
                    array('title' => 'Стоки из подвала', 'text' => 'Самотёк невозможен — ставим установку с накопительной ёмкостью и насосом.', 'codes' => array('WaterJump')),
                    array('title' => 'Ливневый резервуар', 'text' => 'Перекачка дождевых вод с автоматикой по уровню и защитой от сухого хода.', 'codes' => array('RD')),
                    array('title' => 'Реконструкция здания', 'text' => 'Нужно вписать установку в стеснённые условия и подключить к существующему выпуску.', 'codes' => array('WaterJump')),
                ),
            ),
            'catalog' => array(
                'eyebrow' => 'Каталог серий',
                'title' => 'Серии оборудования',
                'sub' => 'Погружной насос и установка заводской готовности.',
                'filters' => array('Все серии', 'Насосы', 'Установки', 'В наличии'),
            ),
            'compare' => array(
                'eyebrow' => 'Сравнение',
                'title' => 'Насос или установка',
                'sub' => 'Насос откачивает воду из готового резервуара. Установка сама собирает стоки и перекачивает их под напором.',
                'columns' => array('Серия', 'Рабочее колесо', 'DN', 'Подача', 'Напор', 'Мощность', 'Свободный проход', 'Среда', 'Типовое применение'),
            ),
            'why' => array(
                'eyebrow' => 'Почему Grossen',
                'title' => 'Что важно для эксплуатации',
                'sub' => 'Дренажная техника работает в грязной среде — ресурс зависит от деталей.',
                'cards' => array(
                    array('title' => 'Материалы под среду', 'text' => 'Подбираем колесо и уплотнения по составу воды и абразивности.'),
                    array('title' => 'Защита от сухого хода', 'text' => 'Поплавок с правильной уставкой или реле — иначе насос сгорит за несколько циклов.'),
                    array('title' => 'Наличие и ЗИП', 'text' => 'Типовые позиции со склада, расходники в наличии.'),
                    array('title' => 'Сервис', 'text' => 'Ремонт и замена уплотнений, проверка характеристик после ремонта.'),
                ),
            ),
            'faq' => array(
                'eyebrow' => 'FAQ',
                'title' => 'Частые вопросы',
                'items' => array(
                    array('q' => 'Чем дренажный насос отличается от фекального?', 'a' => 'Дренажный рассчитан на воду с механическими примесями и имеет небольшой свободный проход. Фекальный (канализационный) — на стоки с волокнами и санитарными отходами: у него больше проход и мощнее уплотнение. Поставить дренажный в канализацию можно, но ресурс будет ниже.'),
                    array('q' => 'Почему насос не откачивает воду полностью?', 'a' => 'У каждого насоса есть минимальный уровень останова: при работе без воды двигатель перегревается. Если нужна полная откачка, подбирают модель с низким уровнем или предусматривают приямок с уклоном.'),
                    array('q' => 'Можно ли отвести стоки из подвала самотёком?', 'a' => 'Только если уровень выпуска ниже уровня стоков. В остальных случаях применяют установку с накопительной ёмкостью, которая собирает стоки и перекачивает их под напором.'),
                    array('q' => 'Что нужно для подбора?', 'a' => 'Приток или объём притока, высота подъёма и длина трубопровода, состав среды и температура, напряжение питания и требования к автоматике.'),
                ),
            ),
            'crosslinks' => array(
                'title' => 'Другие категории РИДАН',
                'items' => array(
                    array('label' => 'Центробежные насосы', 'meta' => '5 серий · RV, RMV, RH', 'href' => '../centrifugal/index.php'),
                    array('label' => 'Циркуляционные насосы', 'meta' => '2 серии · RW, RWE', 'href' => '../circulators/index.php'),
                ),
            ),
        ),

        // ==================== GRUNDFOS: ПОГРУЖНЫЕ ====================
        'grundfos/submersible' => array(
            'hero' => array(
                'badge' => 'Категория оборудования',
                'title' => 'Погружные и канализационные насосы',
                'lead' => 'Дренажные, канализационные и скважинные насосы Grundfos: от компактных Unilift для подвала до крупных SE для городских КНС и очистных сооружений.',
                'facts' => array(
                    array('v' => '7', 'l' => 'семейств'),
                    array('v' => 'DN 32–400', 'l' => 'патрубки'),
                    array('v' => 'IP68', 'l' => 'класс защиты'),
                    array('v' => 'до 1800 м³/ч', 'l' => 'подача'),
                ),
                'image' => 'img/hero.webp',
                'caption' => 'Погружной канализационный насос на автоматической муфте',
            ),
            'overview' => array(
                'eyebrow' => 'Обзор категории',
                'title' => 'Одна категория — три разных мира',
                'paragraphs' => array(
                    'Скважинное водоснабжение, дренаж и канализация решаются разными конструкциями. Объединяет их только способ установки — погружение в среду.',
                    'Скважинные SQ работают в узкой трубе с высоким напором и требованием к чистоте воды. Дренажные Unilift откачивают воду из приямков и подвалов. Канализационные SEG, SL и SE перекачивают стоки с включениями. Ошибка в выборе семейства обычно видна не сразу, а через месяцы эксплуатации.',
                    'Для канализационных насосов ключевой параметр — свободный проход и тип рабочего колеса. Режущий механизм SEG решает проблему волокон в напорных линиях малого диаметра, полуоткрытое и двухканальное колесо SL и SE — задачу больших расходов с песком и включениями.',
                    'Grundfos задаёт высокую планку по энергоэффективности: двигатели с постоянными магнитами и встроенным частотным регулированием снижают потребление при переменном притоке. Но экономия проявляется только при правильной настройке режима.',
                    'Наш сервис: Grossen — сертифицированный сервисный центр Grundfos. Ремонт, диагностика, замена уплотнений и поставка ЗИП без ожидания импортной логистики.',
                ),
                'tabs' => array(
                    array('name' => 'Задачи', 'items' => array(
                        array('n' => '01', 'title' => 'Водоотведение и КНС', 'text' => 'Перекачка хозяйственно-бытовых и промышленных стоков, ливневых и талых вод.'),
                        array('n' => '02', 'title' => 'Дренаж и подтопление', 'text' => 'Откачка воды из подвалов, приямков и котлованов компактными насосами.'),
                        array('n' => '03', 'title' => 'Скважинное водоснабжение', 'text' => 'Подача воды из скважин с высоким напором и защитой от сухого хода.'),
                    )),
                    array('name' => 'Конструкция', 'items' => array(
                        array('n' => '01', 'title' => 'Режущий механизм', 'text' => 'Измельчение волокон и санитарных отходов — для узких напорных линий.'),
                        array('n' => '02', 'title' => 'Свободный проход', 'text' => 'Полуоткрытые и двухканальные колёса для сред с песком и включениями.'),
                        array('n' => '03', 'title' => 'E-двигатели', 'text' => 'Встроенный преобразователь частоты и защита двигателя в одном корпусе.'),
                    )),
                    array('name' => 'Эксплуатация', 'items' => array(
                        array('n' => '01', 'title' => 'Монтаж на АТМ', 'text' => 'Подъём насоса для обслуживания без опорожнения резервуара.'),
                        array('n' => '02', 'title' => 'Защита', 'text' => 'Датчики температуры и влажности в обмотке, контроль сухого хода.'),
                        array('n' => '03', 'title' => 'Сервис в РФ', 'text' => 'Диагностика и ремонт в сертифицированном центре, ЗИП со склада.'),
                    )),
                ),
            ),
            'quickpick' => array(
                'eyebrow' => 'Быстрый подбор',
                'title' => 'Типовые задачи',
                'sub' => 'Выберите семейство — дальше уточним типоразмер по расходу и напору.',
                'cards' => array(
                    array('title' => 'КНС жилого дома', 'text' => 'Стоки с волокнами и включениями: подбираем SL или SEG по свободному проходу и напору.', 'codes' => array('SL', 'SEG')),
                    array('title' => 'Подвал и приямок', 'text' => 'Компактный дренажный насос с поплавком: главное — минимальный уровень останова.', 'codes' => array('Unilift CC', 'Unilift KP')),
                    array('title' => 'Скважина', 'text' => 'Нужен высокий напор в узкой трубе и защита от сухого хода.', 'codes' => array('SQ')),
                    array('title' => 'Городские очистные', 'text' => 'Большие расходы и агрессивная среда — крупные канализационные насосы.', 'codes' => array('SE')),
                ),
            ),
            'catalog' => array(
                'eyebrow' => 'Каталог серий',
                'title' => 'Серии оборудования',
                'sub' => 'Семь семейств для дренажа, канализации и скважинного водоснабжения.',
                'filters' => array('Все серии', 'Дренажные', 'Канализационные', 'Скважинные', 'В наличии'),
            ),
            'compare' => array(
                'eyebrow' => 'Сравнение',
                'title' => 'Как не перепутать семейства',
                'sub' => 'Таблица помогает отсечь неподходящие варианты до расчёта рабочей точки.',
                'columns' => array('Серия', 'Рабочее колесо', 'DN', 'Подача', 'Напор', 'Мощность', 'Свободный проход', 'Среда', 'Типовое применение'),
            ),
            'why' => array(
                'eyebrow' => 'Почему Grossen',
                'title' => 'Grundfos с сервисом в России',
                'sub' => 'Поставка — половина задачи; вторая половина — обслуживание.',
                'cards' => array(
                    array('title' => 'Сертифицированный сервис', 'text' => 'Диагностика, ремонт и замена уплотнений без отправки за границу.'),
                    array('title' => 'Подбор и настройка', 'text' => 'Проверяем рабочую точку и настраиваем E-двигатели при пуске.'),
                    array('title' => 'ЗИП', 'text' => 'Расходные материалы и узлы со склада, сокращение простоя.'),
                    array('title' => 'Инженерная поддержка', 'text' => 'Расчёт КНС, подбор арматуры и автоматики в одной спецификации.'),
                ),
            ),
            'faq' => array(
                'eyebrow' => 'FAQ',
                'title' => 'Частые вопросы',
                'items' => array(
                    array('q' => 'Что выбрать для КНС — SEG или SL?', 'a' => 'Если напорная линия узкая и в стоке много волокон, режущий SEG снижает риск засорения. Если расход большой и есть песок, лучше SL с двухканальным колесом: он пропускает включения, не измельчая их, и имеет более высокий КПД.'),
                    array('q' => 'Можно ли отремонтировать насос Grundfos в России?', 'a' => 'Да. Мы сертифицированный сервисный центр: выполняем диагностику, ремонт, замену торцевых уплотнений и подшипников, поставляем оригинальные запасные части.'),
                    array('q' => 'Нужен ли E-двигатель?', 'a' => 'Он оправдан при переменном притоке и требованиях к энергоэффективности: встроенный преобразователь держит режим и защищает двигатель. При постоянной нагрузке разница в цене окупается медленнее.'),
                    array('q' => 'Как подобрать насос для скважины?', 'a' => 'Нужны дебит и диаметр скважины, статический и динамический уровни, требуемый напор и расход, содержание песка. По этим данным подбирается типоразмер и глубина установки.'),
                ),
            ),
            'crosslinks' => array(
                'title' => 'Другие категории Grundfos',
                'items' => array(
                    array('label' => 'Вертикальные многоступенчатые', 'meta' => 'CR, CRE, CRN, CRNE', 'href' => '../vertical-multi/index.php'),
                    array('label' => 'Циркуляционные насосы', 'meta' => 'MAGNA3, MAGNA1, ALPHA', 'href' => '../circulators/index.php'),
                ),
            ),
        ),

        // ==================== VANDJORD: АВТОМАТИКА ====================
        'vandjord/avtomatika' => array(
            'hero' => array(
                'badge' => 'Категория оборудования',
                'title' => 'Автоматика и принадлежности',
                'lead' => 'Шкафы управления, преобразователи частоты, реле уровня и датчики — то, что превращает насос в управляемую систему и защищает его от сухого хода, перегрева и гидроудара.',
                'facts' => array(
                    array('v' => '5', 'l' => 'серий'),
                    array('v' => 'DOL · Y/Δ · Soft · ЧРП', 'l' => 'способы пуска'),
                    array('v' => 'IP54…IP65', 'l' => 'защита оболочек'),
                    array('v' => '4–20 мА', 'l' => 'аналоговые сигналы'),
                ),
                'image' => 'img/hero.webp',
                'caption' => 'Шкаф управления: пуск, защита, диспетчерский выход',
            ),
            'overview' => array(
                'eyebrow' => 'Обзор категории',
                'title' => 'Насос выходит из строя не от воды, а от режима',
                'paragraphs' => array(
                    'Сухой ход, перегрев обмотки, гидроудар при закрытии клапана, частые пуски — почти все отказы связаны с эксплуатацией, а не с самой гидравликой.',
                    'Шкаф управления — не «коробка с пускателем». В нём реализуются защиты: сухой ход, перегрузка, перекос фаз, перегрев обмотки, контроль давления и уровня, а также счётчик наработки и журнал аварий. От уставок зависит, сколько простоит насос.',
                    'Способ пуска выбирают по мощности и характеру сети: прямой пуск для малых насосов, «звезда-треугольник» и плавный пуск для средних, преобразователь частоты — там, где нужно регулирование и защита от гидроудара.',
                    'Для КНС критична связка «датчик уровня + шкаф»: поплавковые реле надёжны в загрязнённых средах и не требуют обслуживания, гидростатический датчик даёт непрерывный уровень и точные уставки, но требует промывки мембраны.',
                    'Что мы делаем: собираем шкаф под конкретный насос и режим, задаём уставки, проверяем работу защит при пуске и передаём протокол наладки.',
                ),
                'tabs' => array(
                    array('name' => 'Задачи', 'items' => array(
                        array('n' => '01', 'title' => 'Защита насоса', 'text' => 'Сухой ход, перегрузка, перегрев, обрыв фазы, работа вне рабочей зоны.'),
                        array('n' => '02', 'title' => 'Регулирование', 'text' => 'Поддержание давления, уровня или расхода с обратной связью по датчику.'),
                        array('n' => '03', 'title' => 'Диспетчеризация', 'text' => 'Сухие контакты, RS-485, передача параметров и аварий в систему здания.'),
                    )),
                    array('name' => 'Состав', 'items' => array(
                        array('n' => '01', 'title' => 'Силовая часть', 'text' => 'Автоматический выключатель, контактор, тепловое реле или устройство плавного пуска.'),
                        array('n' => '02', 'title' => 'Управление', 'text' => 'Контроллер, реле уровня, датчик давления 4–20 мА, кнопки и индикация.'),
                        array('n' => '03', 'title' => 'Оболочка', 'text' => 'Металлический или пластиковый корпус IP54…IP65 под условия помещения.'),
                    )),
                    array('name' => 'Эксплуатация', 'items' => array(
                        array('n' => '01', 'title' => 'Уставки', 'text' => 'Уровни включения и отключения, давление, задержки — фиксируем в паспорте шкафа.'),
                        array('n' => '02', 'title' => 'Журнал', 'text' => 'Счётчик моточасов и история аварий упрощают поиск причины отказа.'),
                        array('n' => '03', 'title' => 'ЗИП', 'text' => 'Контакторы, реле и датчики — со склада, без ожидания производителя.'),
                    )),
                ),
            ),
            'quickpick' => array(
                'eyebrow' => 'Быстрый подбор',
                'title' => 'Типовые задачи',
                'sub' => 'Автоматика подбирается вместе с насосом — так уставки и защиты согласованы с гидравликой.',
                'cards' => array(
                    array('title' => 'Шкаф для нового насоса', 'text' => 'Подбираем схему пуска, защиты и интерфейсы под режим работы и требования проекта.', 'codes' => array('CONTROL LCV')),
                    array('title' => 'КНС с двумя насосами', 'text' => 'Чередование насосов, аварийный уровень, защита от сухого хода — на поплавках или датчике уровня.', 'codes' => array('MS1', 'NCT-21')),
                    array('title' => 'Стабильное давление', 'text' => 'Частотное регулирование с PID-регулятором и датчиком давления в диктующей точке.', 'codes' => array('CUE')),
                    array('title' => 'Интеграция в диспетчеризацию', 'text' => 'Передача параметров и аварий в систему здания по сухим контактам или RS-485.', 'codes' => array('IO', 'CUE')),
                ),
            ),
            'catalog' => array(
                'eyebrow' => 'Каталог серий',
                'title' => 'Серии оборудования',
                'sub' => 'Шкафы, преобразователи и датчики, совместимые с насосами Vandjord и другими марками.',
                'filters' => array('Все серии', 'Шкафы и ЧРП', 'Датчики и реле', 'Модули', 'В наличии'),
            ),
            'compare' => array(
                'eyebrow' => 'Сравнение',
                'title' => 'Шкаф, ЧРП или готовый контроллер',
                'sub' => 'Выбор зависит от того, нужно ли только защитить насос или ещё и регулировать режим.',
                'columns' => array('Серия', 'Рабочее колесо', 'DN', 'Подача', 'Напор', 'Мощность', 'Свободный проход', 'Среда', 'Типовое применение'),
            ),
            'why' => array(
                'eyebrow' => 'Почему Grossen',
                'title' => 'Автоматика как часть поставки',
                'sub' => 'Один поставщик насоса и автоматики снимает споры о зоне ответственности.',
                'cards' => array(
                    array('title' => 'Уставки под гидравлику', 'text' => 'Настраиваем уровни и давление по фактической характеристике насоса и сети.'),
                    array('title' => 'Защита от сухого хода', 'text' => 'Реле, датчик или расчёт по мощности — выбираем способ под среду и условия.'),
                    array('title' => 'Совместимость', 'text' => 'Шкафы и датчики совместимы с насосами Vandjord, Grundfos и РИДАН.'),
                    array('title' => 'Наладка и сервис', 'text' => 'Пуск, проверка защит, обучение эксплуатации, замена комплектующих со склада.'),
                ),
            ),
            'faq' => array(
                'eyebrow' => 'FAQ',
                'title' => 'Частые вопросы',
                'items' => array(
                    array('q' => 'Можно ли поставить шкаф на существующий насос?', 'a' => 'Да. Нужны паспорт насоса, схема подключения, напряжение и ток, а также требования по защитам и интерфейсам. По этим данным собираем шкаф и согласовываем уставки.'),
                    array('q' => 'Что лучше для КНС — поплавки или датчик уровня?', 'a' => 'В загрязнённых стоках поплавки проще и надёжнее: нет мембраны, которая обрастает осадком. Датчик уровня нужен, когда требуется непрерывное измерение и точные уставки, — тогда предусматривают промывку и защиту.'),
                    array('q' => 'Нужен ли преобразователь частоты для дренажного насоса?', 'a' => 'Как правило нет: насос работает в повторно-кратковременном режиме. ЧРП оправдан при частых пусках, большом статическом напоре и требованиях к плавности — например, в системах повышения давления.'),
                    array('q' => 'Как автоматика влияет на гарантию?', 'a' => 'Применение шкафа с корректными защитами — условие гарантии на насос. Мы фиксируем уставки в паспорте шкафа, чтобы при разборе было видно, в каком режиме работало оборудование.'),
                ),
            ),
            'crosslinks' => array(
                'title' => 'Другие категории Vandjord',
                'items' => array(
                    array('label' => 'Дренажные и канализационные насосы', 'meta' => '10 серий · APV, VSL, VSV', 'href' => '../drenazh-kanalizatsiya/index.php'),
                    array('label' => 'Центробежные насосы', 'meta' => '3 серии · TPV, NBV, VCM', 'href' => '../centrobezhnye-nasosy/index.php'),
                    array('label' => 'Установки повышения давления', 'meta' => '2 серии · Hydro-ME, Hydro-MF', 'href' => '../ustanovki-povysheniya-davleniya/index.php'),
                ),
            ),
        ),

        // ==================== GRUNDFOS: ВЕРТИКАЛЬНЫЕ МНОГОСТУПЕНЧАТЫЕ ====================
        'grundfos/vertical-multi' => array(
            'hero' => array(
                'badge' => 'Категория оборудования',
                'title' => 'Вертикальные многоступенчатые насосы',
                'lead' => 'Вертикальные многоступенчатые центробежные насосы Grundfos CR, CRE, CRI, CRN: до 336 м³/ч, до 40 бар, температура от -30 до +120°C. Водоснабжение, отопление, промышленность.',
                'facts' => array(
                    array('v' => '8', 'l' => 'серий'),
                    array('v' => 'до 336 м³/ч', 'l' => 'подача'),
                    array('v' => 'до 40 бар', 'l' => 'давление'),
                    array('v' => '-30…+120°C', 'l' => 'температура'),
                ),
                'image' => 'img/hero.webp',
                'caption' => 'Вертикальный многоступенчатый насос CR',
            ),
            'overview' => array(
                'eyebrow' => 'Обзор категории',
                'title' => 'Мировой стандарт вертикальных насосов',
                'paragraphs' => array(
                    'Серия CR — самый распространённый вертикальный многоступенчатый насос в мире. Он задаёт ориентир по компактности, надёжности и диапазону применений.',
                    'CRE и CRNE — исполнения со встроенным частотным преобразователем: экономия энергии при переменном расходе и защита двигателя в одном корпусе.',
                    'CRI и CRIE — из нержавеющей стали AISI 316 для агрессивных сред: пищевая промышленность, фармацевтика, морская вода.',
                    'CRN и CRNE — из нержавеющей стали AISI 304 для питьевой воды и сред с повышенными требованиями к чистоте.',
                    'CRT и CRTE — компактные исполнения для ограниченного пространства: небольшие котельные, локальные повысительные узлы.',
                ),
                'tabs' => array(
                    array('name' => 'Задачи', 'items' => array(
                        array('n' => '01', 'title' => 'Водоснабжение', 'text' => 'Повышение давления в зданиях и промышленных системах, подпитка сетей.'),
                        array('n' => '02', 'title' => 'Отопление и ГВС', 'text' => 'Циркуляция и подпитка систем отопления, горячее водоснабжение.'),
                        array('n' => '03', 'title' => 'Промышленность', 'text' => 'Технологические процессы, мойка, водоподготовка, обратный осмос.'),
                    )),
                    array('name' => 'Конструкция', 'items' => array(
                        array('n' => '01', 'title' => 'Многоступенчатая схема', 'text' => 'Высокий напор в компактном корпусе: несколько рабочих колёс на одном валу.'),
                        array('n' => '02', 'title' => 'Материалы', 'text' => 'Чугун с нержавеющим колесом (CR), полностью нерж. сталь (CRI, CRN), опция AISI 316.'),
                        array('n' => '03', 'title' => 'Частотное регулирование', 'text' => 'CRE, CRNE, CRIE, CRTE — встроенный преобразователь, защита двигателя, плавный пуск.'),
                    )),
                    array('name' => 'Эксплуатация', 'items' => array(
                        array('n' => '01', 'title' => 'Монтаж', 'text' => 'Вертикальная установка, патрубки на одном уровне, компактные габариты.'),
                        array('n' => '02', 'title' => 'Обслуживание', 'text' => 'Торцевые уплотнения и подшипники меняются без демонтажа корпуса.'),
                        array('n' => '03', 'title' => 'Сервис в РФ', 'text' => 'Диагностика, замена уплотнений, поставка ЗИП со склада.'),
                    )),
                ),
            ),
            'quickpick' => array(
                'eyebrow' => 'Быстрый подбор',
                'title' => 'Типовые задачи',
                'sub' => 'Выберите серию по материалу и способу управления.',
                'cards' => array(
                    array('title' => 'Стандартное водоснабжение', 'text' => 'Базовая серия CR из чугуна с нержавеющим колесом AISI 304.', 'codes' => array('CR')),
                    array('title' => 'Энергоэффективность', 'text' => 'CRE со встроенным частотным регулированием и защитой двигателя.', 'codes' => array('CRE')),
                    array('title' => 'Агрессивные среды', 'text' => 'CRI полностью из нержавеющей стали AISI 316.', 'codes' => array('CRI')),
                    array('title' => 'Питьевая вода', 'text' => 'CRN из нержавеющей стали AISI 304, сертификат для питьевой воды.', 'codes' => array('CRN')),
                ),
            ),
            'catalog' => array(
                'eyebrow' => 'Каталог серий',
                'title' => 'Серии оборудования',
                'sub' => '8 серий вертикальных многоступенчатых насосов.',
                'filters' => array('Все серии', 'Стандартные', 'С ЧРП', 'Из нерж. стали', 'В наличии'),
            ),
            'compare' => array(
                'eyebrow' => 'Сравнение',
                'title' => 'Как выбрать серию',
                'sub' => 'Различия в материале и способе управления.',
                'columns' => array('Серия', 'Рабочее колесо', 'DN', 'Подача', 'Напор', 'Мощность', 'Свободный проход', 'Среда', 'Типовое применение'),
            ),
            'why' => array(
                'eyebrow' => 'Почему Grossen',
                'title' => 'Grundfos с сервисом в России',
                'sub' => 'Поставка и обслуживание от официального дилера.',
                'cards' => array(
                    array('title' => 'Подбор по рабочей точке', 'text' => 'Инженер проверяет характеристику под вашу систему и режим.'),
                    array('title' => 'Наличие на складе', 'text' => 'Типовые позиции отгружаем со склада в Москве и Перми.'),
                    array('title' => 'Сертифицированный сервис', 'text' => 'Ремонт и замена уплотнений без отправки за границу.'),
                    array('title' => 'ЗИП', 'text' => 'Расходные материалы и узлы со склада, сокращение простоя.'),
                ),
            ),
            'faq' => array(
                'eyebrow' => 'FAQ',
                'title' => 'Частые вопросы',
                'items' => array(
                    array('q' => 'Чем CR отличается от CRE?', 'a' => 'CRE имеет встроенный частотный преобразователь для регулирования скорости. Это снижает потребление при переменном расходе и защищает двигатель от пусковых токов.'),
                    array('q' => 'Какой материал рабочего колеса?', 'a' => 'Стандартно — нержавеющая сталь AISI 304. Для агрессивных сред — CRI из AISI 316. Для питьевой воды — CRN с сертификатом.'),
                    array('q' => 'Можно ли отремонтировать в России?', 'a' => 'Да. Мы сертифицированный сервисный центр Grundfos: выполняем диагностику, ремонт, замену торцевых уплотнений и подшипников, поставляем оригинальные запасные части.'),
                    array('q' => 'Какой максимальный напор?', 'a' => 'До 40 бар для стандартных исполнений. Для специальных серий — по каталогу.'),
                ),
            ),
            'crosslinks' => array(
                'title' => 'Другие категории Grundfos',
                'items' => array(
                    array('label' => 'Циркуляционные насосы', 'meta' => 'MAGNA3, ALPHA', 'href' => '../circulators/index.php'),
                    array('label' => 'Погружные и канализационные', 'meta' => 'Unilift, SEG, SL', 'href' => '../submersible/index.php'),
                ),
            ),
        ),

        // ==================== GRUNDFOS: ЦИРКУЛЯЦИОННЫЕ ====================
        'grundfos/circulators' => array(
            'hero' => array(
                'badge' => 'Категория оборудования',
                'title' => 'Циркуляционные насосы',
                'lead' => 'Циркуляционные насосы Grundfos MAGNA3, MAGNA1, ALPHA2, ALPHA3: высокоэффективные решения для отопления, ГВС и кондиционирования. Расход до 77 м³/ч, напор до 18 м.',
                'facts' => array(
                    array('v' => '11', 'l' => 'серий'),
                    array('v' => 'до 77 м³/ч', 'l' => 'подача'),
                    array('v' => 'до 18 м', 'l' => 'напор'),
                    array('v' => 'EEI ≤ 0.20', 'l' => 'энергоэффективность'),
                ),
                'image' => 'img/hero.webp',
                'caption' => 'Циркуляционный насос MAGNA3',
            ),
            'overview' => array(
                'eyebrow' => 'Обзор категории',
                'title' => 'Энергоэффективность и интеллектуальное управление',
                'paragraphs' => array(
                    'MAGNA3 — премиальное решение со встроенным регулированием и мониторингом. Передача данных по BACnet, Modbus, Ethernet — для интеграции в систему управления зданием.',
                    'ALPHA3 — первый бытовой насос с управлением через приложение Grundfos GO. Функция AUTOADAPT автоматически подстраивает насос под систему.',
                    'ALPHA2 — надёжная классика с функцией AUTOADAPT. Подходит для большинства систем отопления и ГВС.',
                    'Все насосы соответствуют директиве ErP и имеют индекс энергоэффективности EEI ≤ 0.20.',
                ),
                'tabs' => array(
                    array('name' => 'Задачи', 'items' => array(
                        array('n' => '01', 'title' => 'Отопление', 'text' => 'Циркуляция теплоносителя в системах отопления, балансировка контуров.'),
                        array('n' => '02', 'title' => 'ГВС', 'text' => 'Рециркуляция горячей воды, сокращение времени ожидания.'),
                        array('n' => '03', 'title' => 'Кондиционирование', 'text' => 'Системы охлаждения и кондиционирования, температурный контроль.'),
                    )),
                    array('name' => 'Конструкция', 'items' => array(
                        array('n' => '01', 'title' => 'Мокрый ротор', 'text' => 'Подшипники скольжения смазываются перекачиваемой средой. Тихая работа, отсутствие обслуживания.'),
                        array('n' => '02', 'title' => 'Электронное регулирование', 'text' => 'Встроенный преобразователь частоты, постоянный или пропорциональный напор.'),
                        array('n' => '03', 'title' => 'AUTOADAPT', 'text' => 'Автоматическая подстройка насоса под систему без ручной настройки.'),
                    )),
                    array('name' => 'Эксплуатация', 'items' => array(
                        array('n' => '01', 'title' => 'Мониторинг', 'text' => 'MAGNA3 передаёт параметры и аварии в систему управления зданием.'),
                        array('n' => '02', 'title' => 'Управление', 'text' => 'ALPHA3 управляется через приложение Grundfos GO по Bluetooth.'),
                        array('n' => '03', 'title' => 'Сервис', 'text' => 'Диагностика и ремонт в сертифицированном центре, ЗИП со склада.'),
                    )),
                ),
            ),
            'quickpick' => array(
                'eyebrow' => 'Быстрый подбор',
                'title' => 'Типовые задачи',
                'sub' => 'Выберите насос по уровню автоматизации.',
                'cards' => array(
                    array('title' => 'Максимальный контроль', 'text' => 'MAGNA3 с мониторингом и передачей данных в систему управления зданием.', 'codes' => array('MAGNA3')),
                    array('title' => 'Умное управление', 'text' => 'ALPHA3 с приложением Grundfos GO и функцией AUTOADAPT.', 'codes' => array('ALPHA3')),
                    array('title' => 'Надёжная классика', 'text' => 'ALPHA2 с функцией AUTOADAPT для большинства систем.', 'codes' => array('ALPHA2')),
                    array('title' => 'Базовое решение', 'text' => 'MAGNA1 с электронным регулированием и базовыми функциями.', 'codes' => array('MAGNA1')),
                ),
            ),
            'catalog' => array(
                'eyebrow' => 'Каталог серий',
                'title' => 'Серии оборудования',
                'sub' => '11 серий циркуляционных насосов.',
                'filters' => array('Все серии', 'Премиум', 'С AUTOADAPT', 'Стандартные', 'В наличии'),
            ),
            'compare' => array(
                'eyebrow' => 'Сравнение',
                'title' => 'MAGNA3, ALPHA3 или ALPHA2',
                'sub' => 'Различия в уровне автоматизации и мониторинга.',
                'columns' => array('Серия', 'Рабочее колесо', 'DN', 'Подача', 'Напор', 'Мощность', 'Свободный проход', 'Среда', 'Типовое применение'),
            ),
            'why' => array(
                'eyebrow' => 'Почему Grossen',
                'title' => 'Grundfos с сервисом в России',
                'sub' => 'Поставка и обслуживание от официального дилера.',
                'cards' => array(
                    array('title' => 'Подбор по системе', 'text' => 'Инженер проверяет рабочую точку и режим работы.'),
                    array('title' => 'Наличие на складе', 'text' => 'Типовые позиции отгружаем со склада в Москве и Перми.'),
                    array('title' => 'Сертифицированный сервис', 'text' => 'Ремонт и диагностика в сертифицированном центре.'),
                    array('title' => 'Обучение', 'text' => 'Передаём протокол наладки и обучаем персонал эксплуатации.'),
                ),
            ),
            'faq' => array(
                'eyebrow' => 'FAQ',
                'title' => 'Частые вопросы',
                'items' => array(
                    array('q' => 'Что такое AUTOADAPT?', 'a' => 'Функция автоматической подстройки насоса под систему без ручной настройки. Насос сам определяет оптимальный режим работы.'),
                    array('q' => 'Нужен ли частотный преобразователь?', 'a' => 'В MAGNA3 и ALPHA3 он встроен. Для ALPHA2 — внешний при необходимости.'),
                    array('q' => 'Можно ли управлять через смартфон?', 'a' => 'Да, ALPHA3 управляется через приложение Grundfos GO по Bluetooth.'),
                    array('q' => 'Какой индекс энергоэффективности?', 'a' => 'Все насосы соответствуют директиве ErP и имеют EEI ≤ 0.20.'),
                ),
            ),
            'crosslinks' => array(
                'title' => 'Другие категории Grundfos',
                'items' => array(
                    array('label' => 'Вертикальные многоступенчатые', 'meta' => 'CR, CRE, CRN', 'href' => '../vertical-multi/index.php'),
                    array('label' => 'Погружные и канализационные', 'meta' => 'Unilift, SEG, SL', 'href' => '../submersible/index.php'),
                ),
            ),
        ),

        // ==================== GRUNDFOS: ОДНОСТУПЕНЧАТЫЕ ИН-ЛАЙН ====================
        'grundfos/inline-single' => array(
            'hero' => array(
                'badge' => 'Категория оборудования',
                'title' => 'Одноступенчатые «ин-лайн» насосы',
                'lead' => 'Одноступенчатые центробежные насосы Grundfos TP, TPD, TPED, TPE2, TPE3: компактное исполнение с патрубками в линию для встраивания в трубопровод.',
                'facts' => array(
                    array('v' => '5', 'l' => 'серий'),
                    array('v' => '«ин-лайн»', 'l' => 'монтаж'),
                    array('v' => 'до 16 бар', 'l' => 'давление'),
                    array('v' => 'IE3/IE4/IE5', 'l' => 'двигатель'),
                ),
                'image' => 'img/hero.webp',
                'caption' => 'Одноступенчатый насос TP',
            ),
            'overview' => array(
                'eyebrow' => 'Обзор категории',
                'title' => 'Компактность и простота монтажа',
                'paragraphs' => array(
                    'Насосы TP устанавливаются непосредственно в трубопровод без отдельного фундамента. Патрубки на одном уровне, компактные габариты.',
                    'TPE2 и TPE3 — исполнения со встроенным частотным регулированием. TPE3 оснащён двигателем IE5 — максимальная энергоэффективность.',
                    'TPD — сдвоенный насос для резервирования: один работает, второй в резерве. Переключение автоматическое.',
                    'TPED — сдвоенный с частотным регулированием: оба насоса управляются независимо.',
                ),
                'tabs' => array(
                    array('name' => 'Задачи', 'items' => array(
                        array('n' => '01', 'title' => 'Отопление', 'text' => 'Циркуляция теплоносителя в системах отопления, балансировка контуров.'),
                        array('n' => '02', 'title' => 'Водоснабжение', 'text' => 'Подача воды в зданиях, повышение давления.'),
                        array('n' => '03', 'title' => 'Промышленность', 'text' => 'Технологические процессы, охлаждение, водоподготовка.'),
                    )),
                    array('name' => 'Конструкция', 'items' => array(
                        array('n' => '01', 'title' => 'Ин-лайн монтаж', 'text' => 'Патрубки на одном уровне, установка непосредственно в трубопровод.'),
                        array('n' => '02', 'title' => 'Двигатели', 'text' => 'IE3 (TP), IE4 (TPE2), IE5 (TPE3) — максимальная энергоэффективность.'),
                        array('n' => '03', 'title' => 'Сдвоенные исполнения', 'text' => 'TPD и TPED — резервирование и независимое управление.'),
                    )),
                    array('name' => 'Эксплуатация', 'items' => array(
                        array('n' => '01', 'title' => 'Обслуживание', 'text' => 'Торцевые уплотнения и подшипники меняются без демонтажа корпуса.'),
                        array('n' => '02', 'title' => 'Резервирование', 'text' => 'TPD и TPED — автоматическое переключение при отказе основного насоса.'),
                        array('n' => '03', 'title' => 'Сервис', 'text' => 'Диагностика и ремонт в сертифицированном центре, ЗИП со склада.'),
                    )),
                ),
            ),
            'quickpick' => array(
                'eyebrow' => 'Быстрый подбор',
                'title' => 'Типовые задачи',
                'sub' => 'Выберите серию по способу управления.',
                'cards' => array(
                    array('title' => 'Стандартное исполнение', 'text' => 'TP с двигателем IE3 для базовых задач.', 'codes' => array('TP')),
                    array('title' => 'Энергоэффективность', 'text' => 'TPE3 со встроенным ЧРП и двигателем IE5.', 'codes' => array('TPE3')),
                    array('title' => 'Резервирование', 'text' => 'TPD — сдвоенный насос с автоматическим переключением.', 'codes' => array('TPD')),
                    array('title' => 'Резервирование + ЧРП', 'text' => 'TPED — сдвоенный с частотным регулированием.', 'codes' => array('TPED')),
                ),
            ),
            'catalog' => array(
                'eyebrow' => 'Каталог серий',
                'title' => 'Серии оборудования',
                'sub' => '5 серий одноступенчатых насосов.',
                'filters' => array('Все серии', 'Стандартные', 'С ЧРП', 'Сдвоенные', 'В наличии'),
            ),
            'compare' => array(
                'eyebrow' => 'Сравнение',
                'title' => 'TP, TPE2 или TPE3',
                'sub' => 'Различия в двигателе и способе управления.',
                'columns' => array('Серия', 'Рабочее колесо', 'DN', 'Подача', 'Напор', 'Мощность', 'Свободный проход', 'Среда', 'Типовое применение'),
            ),
            'why' => array(
                'eyebrow' => 'Почему Grossen',
                'title' => 'Grundfos с сервисом в России',
                'sub' => 'Поставка и обслуживание от официального дилера.',
                'cards' => array(
                    array('title' => 'Подбор по системе', 'text' => 'Инженер проверяет рабочую точку и режим работы.'),
                    array('title' => 'Наличие на складе', 'text' => 'Типовые позиции отгружаем со склада в Москве и Перми.'),
                    array('title' => 'Сертифицированный сервис', 'text' => 'Ремонт и замена уплотнений без отправки за границу.'),
                    array('title' => 'ЗИП', 'text' => 'Расходные материалы и узлы со склада.'),
                ),
            ),
            'faq' => array(
                'eyebrow' => 'FAQ',
                'title' => 'Частые вопросы',
                'items' => array(
                    array('q' => 'Чем TP отличается от TPE3?', 'a' => 'TPE3 имеет встроенный частотный преобразователь и двигатель IE5. Это снижает потребление и обеспечивает плавный пуск.'),
                    array('q' => 'Можно ли установить в существующий трубопровод?', 'a' => 'Да, «ин-лайн» исполнение позволяет встроить насос без переделки трубопровода.'),
                    array('q' => 'Зачем нужен сдвоенный насос?', 'a' => 'TPD и TPED обеспечивают резервирование: при отказе основного насоса автоматически включается резервный.'),
                    array('q' => 'Какой класс энергоэффективности?', 'a' => 'TP — IE3, TPE2 — IE4, TPE3 — IE5. Чем выше класс, тем ниже потребление.'),
                ),
            ),
            'crosslinks' => array(
                'title' => 'Другие категории Grundfos',
                'items' => array(
                    array('label' => 'Вертикальные многоступенчатые', 'meta' => 'CR, CRE', 'href' => '../vertical-multi/index.php'),
                    array('label' => 'Циркуляционные насосы', 'meta' => 'MAGNA3, ALPHA', 'href' => '../circulators/index.php'),
                ),
            ),
        ),

        // ==================== GRUNDFOS: КОНСОЛЬНЫЕ ====================
        'grundfos/end-suction' => array(
            'hero' => array(
                'badge' => 'Категория оборудования',
                'title' => 'Консольные и консольно-моноблочные насосы',
                'lead' => 'Консольные насосы Grundfos NB, NBE, NK, NKE: классическая схема для больших подач, температура от -45 до +200°C.',
                'facts' => array(
                    array('v' => '8', 'l' => 'серий'),
                    array('v' => 'до 3000 м³/ч', 'l' => 'подача'),
                    array('v' => '-45…+200°C', 'l' => 'температура'),
                    array('v' => 'IE1–IE4', 'l' => 'двигатель'),
                ),
                'image' => 'img/hero.webp',
                'caption' => 'Консольный насос NB',
            ),
            'overview' => array(
                'eyebrow' => 'Обзор категории',
                'title' => 'Классика для больших расходов',
                'paragraphs' => array(
                    'NB и NK — стандартные исполнения с двигателями IE1. Проверенная конструкция для водоснабжения, отопления, промышленности.',
                    'NBE и NKE — со встроенным частотным регулированием. Снижение потребления при переменном расходе, защита двигателя.',
                    'NBG и NKG — для высоких температур и агрессивных сред. Температура до +200°C, специальные уплотнения.',
                    'NBGE и NKGE — высокотемпературные с частотным регулированием. Максимальная гибкость и энергоэффективность.',
                ),
                'tabs' => array(
                    array('name' => 'Задачи', 'items' => array(
                        array('n' => '01', 'title' => 'Водоснабжение', 'text' => 'Подача воды в зданиях и промышленности, повышение давления.'),
                        array('n' => '02', 'title' => 'Отопление', 'text' => 'Циркуляция теплоносителя, работа при повышенной температуре.'),
                        array('n' => '03', 'title' => 'Промышленность', 'text' => 'Технологические процессы, ирригация, оборотное водоснабжение.'),
                    )),
                    array('name' => 'Конструкция', 'items' => array(
                        array('n' => '01', 'title' => 'Консольная схема', 'text' => 'Рабочее колесо на конце вала, обслуживание без демонтажа трубопровода.'),
                        array('n' => '02', 'title' => 'Материалы', 'text' => 'Чугун (NB, NK), бронза (NBG, NKG), нержавеющая сталь (опция).'),
                        array('n' => '03', 'title' => 'Высокие температуры', 'text' => 'NBG и NKG — до +200°C, специальные уплотнения и охлаждение.'),
                    )),
                    array('name' => 'Эксплуатация', 'items' => array(
                        array('n' => '01', 'title' => 'Обслуживание', 'text' => 'Торцевые уплотнения и подшипники меняются без демонтажа корпуса.'),
                        array('n' => '02', 'title' => 'Резервирование', 'text' => 'Сдвоенные исполнения для критичных систем.'),
                        array('n' => '03', 'title' => 'Сервис', 'text' => 'Диагностика и ремонт в сертифицированном центре, ЗИП со склада.'),
                    )),
                ),
            ),
            'quickpick' => array(
                'eyebrow' => 'Быстрый подбор',
                'title' => 'Типовые задачи',
                'sub' => 'Выберите серию по материалу и способу управления.',
                'cards' => array(
                    array('title' => 'Стандартное исполнение', 'text' => 'NB с двигателем IE1 для базовых задач.', 'codes' => array('NB')),
                    array('title' => 'Энергоэффективность', 'text' => 'NBE со встроенным ЧРП и защитой двигателя.', 'codes' => array('NBE')),
                    array('title' => 'Высокие температуры', 'text' => 'NBG для горячих сред до +200°C.', 'codes' => array('NBG')),
                    array('title' => 'Высокие температуры + ЧРП', 'text' => 'NBGE — максимальная гибкость.', 'codes' => array('NBGE')),
                ),
            ),
            'catalog' => array(
                'eyebrow' => 'Каталог серий',
                'title' => 'Серии оборудования',
                'sub' => '8 серий консольных насосов.',
                'filters' => array('Все серии', 'Стандартные', 'С ЧРП', 'Для высоких температур', 'В наличии'),
            ),
            'compare' => array(
                'eyebrow' => 'Сравнение',
                'title' => 'NB, NBE или NBG',
                'sub' => 'Различия в двигателе и материале.',
                'columns' => array('Серия', 'Рабочее колесо', 'DN', 'Подача', 'Напор', 'Мощность', 'Свободный проход', 'Среда', 'Типовое применение'),
            ),
            'why' => array(
                'eyebrow' => 'Почему Grossen',
                'title' => 'Grundfos с сервисом в России',
                'sub' => 'Поставка и обслуживание от официального дилера.',
                'cards' => array(
                    array('title' => 'Подбор по системе', 'text' => 'Инженер проверяет рабочую точку и режим работы.'),
                    array('title' => 'Наличие на складе', 'text' => 'Типовые позиции отгружаем со склада в Москве и Перми.'),
                    array('title' => 'Сертифицированный сервис', 'text' => 'Ремонт и замена уплотнений без отправки за границу.'),
                    array('title' => 'ЗИП', 'text' => 'Расходные материалы и узлы со склада.'),
                ),
            ),
            'faq' => array(
                'eyebrow' => 'FAQ',
                'title' => 'Частые вопросы',
                'items' => array(
                    array('q' => 'Чем NB отличается от NBE?', 'a' => 'NBE имеет встроенный частотный преобразователь. Это снижает потребление при переменном расходе и защищает двигатель.'),
                    array('q' => 'Какая максимальная температура?', 'a' => 'Для NBG и NKG — до +200°C. Для NB и NK — до +140°C.'),
                    array('q' => 'Можно ли отремонтировать в России?', 'a' => 'Да. Мы сертифицированный сервисный центр Grundfos.'),
                    array('q' => 'Зачем нужна консольная схема?', 'a' => 'Обслуживание без демонтажа трубопровода: меняются уплотнения и подшипники, корпус остаётся на месте.'),
                ),
            ),
            'crosslinks' => array(
                'title' => 'Другие категории Grundfos',
                'items' => array(
                    array('label' => 'Вертикальные многоступенчатые', 'meta' => 'CR, CRE', 'href' => '../vertical-multi/index.php'),
                    array('label' => 'Циркуляционные насосы', 'meta' => 'MAGNA3, ALPHA', 'href' => '../circulators/index.php'),
                ),
            ),
        ),

        // ==================== GRUNDFOS: ГОРИЗОНТАЛЬНЫЕ МНОГОСТУПЕНЧАТЫЕ ====================
        'grundfos/horizontal-multi' => array(
            'hero' => array(
                'badge' => 'Категория оборудования',
                'title' => 'Горизонтальные многоступенчатые насосы',
                'lead' => 'Горизонтальные многоступенчатые насосы Grundfos CM, CME, LS, LSV: высокий напор при компактных размерах.',
                'facts' => array(
                    array('v' => '4', 'l' => 'серии'),
                    array('v' => 'горизонт.', 'l' => 'монтаж'),
                    array('v' => 'многоступ.', 'l' => 'схема'),
                    array('v' => 'до 16 бар', 'l' => 'давление'),
                ),
                'image' => 'img/hero.webp',
                'caption' => 'Горизонтальный многоступенчатый насос CM',
            ),
            'overview' => array(
                'eyebrow' => 'Обзор категории',
                'title' => 'Высокий напор в горизонтальном исполнении',
                'paragraphs' => array(
                    'CM — стандартное исполнение для водоснабжения, повышения давления, технологических процессов.',
                    'CME — со встроенным частотным регулированием. Снижение потребления при переменном расходе.',
                    'LS и LSV — для специальных применений: большие расходы, специальные материалы.',
                ),
                'tabs' => array(
                    array('name' => 'Задачи', 'items' => array(
                        array('n' => '01', 'title' => 'Водоснабжение', 'text' => 'Повышение давления в зданиях и промышленных системах.'),
                        array('n' => '02', 'title' => 'Промышленность', 'text' => 'Технологические процессы, мойка, водоподготовка.'),
                        array('n' => '03', 'title' => 'Мойка', 'text' => 'Системы мойки и очистки, высокое давление.'),
                    )),
                    array('name' => 'Конструкция', 'items' => array(
                        array('n' => '01', 'title' => 'Многоступенчатая схема', 'text' => 'Высокий напор в компактном корпусе: несколько рабочих колёс на одном валу.'),
                        array('n' => '02', 'title' => 'Горизонтальный монтаж', 'text' => 'Установка на раме, удобное обслуживание.'),
                        array('n' => '03', 'title' => 'Частотное регулирование', 'text' => 'CME — встроенный преобразователь, защита двигателя.'),
                    )),
                    array('name' => 'Эксплуатация', 'items' => array(
                        array('n' => '01', 'title' => 'Обслуживание', 'text' => 'Торцевые уплотнения и подшипники меняются без демонтажа корпуса.'),
                        array('n' => '02', 'title' => 'Резервирование', 'text' => 'Сдвоенные исполнения для критичных систем.'),
                        array('n' => '03', 'title' => 'Сервис', 'text' => 'Диагностика и ремонт в сертифицированном центре, ЗИП со склада.'),
                    )),
                ),
            ),
            'quickpick' => array(
                'eyebrow' => 'Быстрый подбор',
                'title' => 'Типовые задачи',
                'sub' => 'Выберите серию по способу управления.',
                'cards' => array(
                    array('title' => 'Стандартное исполнение', 'text' => 'CM с двигателем IE3 для базовых задач.', 'codes' => array('CM')),
                    array('title' => 'Энергоэффективность', 'text' => 'CME со встроенным ЧРП и защитой двигателя.', 'codes' => array('CME')),
                ),
            ),
            'catalog' => array(
                'eyebrow' => 'Каталог серий',
                'title' => 'Серии оборудования',
                'sub' => '4 серии горизонтальных многоступенчатых насосов.',
                'filters' => array('Все серии', 'Стандартные', 'С ЧРП', 'В наличии'),
            ),
            'compare' => array(
                'eyebrow' => 'Сравнение',
                'title' => 'CM или CME',
                'sub' => 'Различия в способе управления.',
                'columns' => array('Серия', 'Рабочее колесо', 'DN', 'Подача', 'Напор', 'Мощность', 'Свободный проход', 'Среда', 'Типовое применение'),
            ),
            'why' => array(
                'eyebrow' => 'Почему Grossen',
                'title' => 'Grundfos с сервисом в России',
                'sub' => 'Поставка и обслуживание от официального дилера.',
                'cards' => array(
                    array('title' => 'Подбор по системе', 'text' => 'Инженер проверяет рабочую точку и режим работы.'),
                    array('title' => 'Наличие на складе', 'text' => 'Типовые позиции отгружаем со склада в Москве и Перми.'),
                    array('title' => 'Сертифицированный сервис', 'text' => 'Ремонт и замена уплотнений без отправки за границу.'),
                    array('title' => 'ЗИП', 'text' => 'Расходные материалы и узлы со склада.'),
                ),
            ),
            'faq' => array(
                'eyebrow' => 'FAQ',
                'title' => 'Частые вопросы',
                'items' => array(
                    array('q' => 'Чем CM отличается от CME?', 'a' => 'CME имеет встроенный частотный преобразователь. Это снижает потребление при переменном расходе и защищает двигатель.'),
                    array('q' => 'Какой максимальный напор?', 'a' => 'До 16 бар для стандартных исполнений. Для специальных серий — по каталогу.'),
                    array('q' => 'Можно ли отремонтировать в России?', 'a' => 'Да. Мы сертифицированный сервисный центр Grundfos.'),
                    array('q' => 'Зачем нужна многоступенчатая схема?', 'a' => 'Высокий напор в компактном корпусе: несколько рабочих колёс на одном валу.'),
                ),
            ),
            'crosslinks' => array(
                'title' => 'Другие категории Grundfos',
                'items' => array(
                    array('label' => 'Вертикальные многоступенчатые', 'meta' => 'CR, CRE', 'href' => '../vertical-multi/index.php'),
                    array('label' => 'Циркуляционные насосы', 'meta' => 'MAGNA3, ALPHA', 'href' => '../circulators/index.php'),
                ),
            ),
        ),

        // ==================== GRUNDFOS: ПОЛУПОГРУЖНЫЕ ====================
        'grundfos/semi-submersible' => array(
            'hero' => array(
                'badge' => 'Категория оборудования',
                'title' => 'Полупогружные насосы',
                'lead' => 'Полупогружные насосы Grundfos MTR, MTRE, SPK, MTH, MTA, MTS: для станков, систем охлаждения и технологических процессов.',
                'facts' => array(
                    array('v' => '6', 'l' => 'серий'),
                    array('v' => 'полупогруж.', 'l' => 'монтаж'),
                    array('v' => 'станки', 'l' => 'применение'),
                    array('v' => 'охлаждение', 'l' => 'системы'),
                ),
                'image' => 'img/hero.webp',
                'caption' => 'Полупогружной насос MTR',
            ),
            'overview' => array(
                'eyebrow' => 'Обзор категории',
                'title' => 'Для станков и систем охлаждения',
                'paragraphs' => array(
                    'MTR — стандартное исполнение для станков. Подача СОЖ, охлаждение, технологические процессы.',
                    'MTRE — со встроенным частотным регулированием. Снижение потребления при переменном расходе.',
                    'SPK, MTH, MTA, MTS — для специальных применений: различные материалы, исполнения, температуры.',
                ),
                'tabs' => array(
                    array('name' => 'Задачи', 'items' => array(
                        array('n' => '01', 'title' => 'Станки', 'text' => 'Подача СОЖ в станочное оборудование, охлаждение инструмента.'),
                        array('n' => '02', 'title' => 'Охлаждение', 'text' => 'Системы охлаждения, температурный контроль.'),
                        array('n' => '03', 'title' => 'Технология', 'text' => 'Технологические процессы, промывка, подача.'),
                    )),
                    array('name' => 'Конструкция', 'items' => array(
                        array('n' => '01', 'title' => 'Полупогружной монтаж', 'text' => 'Насос устанавливается в резервуар, двигатель над уровнем жидкости.'),
                        array('n' => '02', 'title' => 'Материалы', 'text' => 'Чугун, нержавеющая сталь, специальные сплавы.'),
                        array('n' => '03', 'title' => 'Частотное регулирование', 'text' => 'MTRE — встроенный преобразователь, защита двигателя.'),
                    )),
                    array('name' => 'Эксплуатация', 'items' => array(
                        array('n' => '01', 'title' => 'Обслуживание', 'text' => 'Торцевые уплотнения и подшипники меняются без демонтажа корпуса.'),
                        array('n' => '02', 'title' => 'Резервирование', 'text' => 'Сдвоенные исполнения для критичных систем.'),
                        array('n' => '03', 'title' => 'Сервис', 'text' => 'Диагностика и ремонт в сертифицированном центре, ЗИП со склада.'),
                    )),
                ),
            ),
            'quickpick' => array(
                'eyebrow' => 'Быстрый подбор',
                'title' => 'Типовые задачи',
                'sub' => 'Выберите серию по применению.',
                'cards' => array(
                    array('title' => 'Станки', 'text' => 'MTR для подачи СОЖ в станочное оборудование.', 'codes' => array('MTR')),
                    array('title' => 'Энергоэффективность', 'text' => 'MTRE со встроенным ЧРП и защитой двигателя.', 'codes' => array('MTRE')),
                ),
            ),
            'catalog' => array(
                'eyebrow' => 'Каталог серий',
                'title' => 'Серии оборудования',
                'sub' => '6 серий полупогружных насосов.',
                'filters' => array('Все серии', 'Стандартные', 'С ЧРП', 'В наличии'),
            ),
            'compare' => array(
                'eyebrow' => 'Сравнение',
                'title' => 'MTR или MTRE',
                'sub' => 'Различия в способе управления.',
                'columns' => array('Серия', 'Рабочее колесо', 'DN', 'Подача', 'Напор', 'Мощность', 'Свободный проход', 'Среда', 'Типовое применение'),
            ),
            'why' => array(
                'eyebrow' => 'Почему Grossen',
                'title' => 'Grundfos с сервисом в России',
                'sub' => 'Поставка и обслуживание от официального дилера.',
                'cards' => array(
                    array('title' => 'Подбор по системе', 'text' => 'Инженер проверяет рабочую точку и режим работы.'),
                    array('title' => 'Наличие на складе', 'text' => 'Типовые позиции отгружаем со склада в Москве и Перми.'),
                    array('title' => 'Сертифицированный сервис', 'text' => 'Ремонт и замена уплотнений без отправки за границу.'),
                    array('title' => 'ЗИП', 'text' => 'Расходные материалы и узлы со склада.'),
                ),
            ),
            'faq' => array(
                'eyebrow' => 'FAQ',
                'title' => 'Частые вопросы',
                'items' => array(
                    array('q' => 'Чем MTR отличается от MTRE?', 'a' => 'MTRE имеет встроенный частотный преобразователь. Это снижает потребление при переменном расходе и защищает двигатель.'),
                    array('q' => 'Для каких станков подходит?', 'a' => 'Для большинства станков с системой подачи СОЖ: токарные, фрезерные, шлифовальные.'),
                    array('q' => 'Можно ли отремонтировать в России?', 'a' => 'Да. Мы сертифицированный сервисный центр Grundfos.'),
                    array('q' => 'Зачем нужен полупогружной монтаж?', 'a' => 'Двигатель над уровнем жидкости: нет риска затопления, удобное обслуживание.'),
                ),
            ),
            'crosslinks' => array(
                'title' => 'Другие категории Grundfos',
                'items' => array(
                    array('label' => 'Вертикальные многоступенчатые', 'meta' => 'CR, CRE', 'href' => '../vertical-multi/index.php'),
                    array('label' => 'Циркуляционные насосы', 'meta' => 'MAGNA3, ALPHA', 'href' => '../circulators/index.php'),
                ),
            ),
        ),

        // ==================== GRUNDFOS: УСТАНОВКИ ПОВЫШЕНИЯ ДАВЛЕНИЯ ====================
        'grundfos/booster-sets' => array(
            'hero' => array(
                'badge' => 'Категория оборудования',
                'title' => 'Установки повышения давления',
                'lead' => 'Установки повышения давления Grundfos Hydro MPC, Hydro Multi-E, Hydro Multi-S: готовые решения для водоснабжения зданий.',
                'facts' => array(
                    array('v' => '3', 'l' => 'серии'),
                    array('v' => 'готовая', 'l' => 'установка'),
                    array('v' => '2–6 насосов', 'l' => 'каскад'),
                    array('v' => 'ЧРП', 'l' => 'управление'),
                ),
                'image' => 'img/hero.webp',
                'caption' => 'Установка повышения давления Hydro MPC',
            ),
            'overview' => array(
                'eyebrow' => 'Обзор категории',
                'title' => 'Готовые решения для водоснабжения',
                'paragraphs' => array(
                    'Hydro MPC — высокотехнологичная энергоэффективная система. 2–6 насосов, частотное регулирование, резервирование.',
                    'Hydro Multi-E и Hydro Multi-S — для средних и небольших объектов. Простой монтаж, базовые функции.',
                ),
                'tabs' => array(
                    array('name' => 'Задачи', 'items' => array(
                        array('n' => '01', 'title' => 'Водоснабжение зданий', 'text' => 'Повышение давления в жилых и коммерческих зданиях.'),
                        array('n' => '02', 'title' => 'Промышленность', 'text' => 'Технологические системы, повышение давления.'),
                        array('n' => '03', 'title' => 'Пожаротушение', 'text' => 'Системы пожаротушения, резервирование.'),
                    )),
                    array('name' => 'Конструкция', 'items' => array(
                        array('n' => '01', 'title' => 'Готовая установка', 'text' => 'Насосы, шкаф управления, обвязка, датчики — всё в одной раме.'),
                        array('n' => '02', 'title' => 'Частотное регулирование', 'text' => 'Плавное регулирование давления, снижение потребления.'),
                        array('n' => '03', 'title' => 'Резервирование', 'text' => '2–6 насосов, автоматическое переключение при отказе.'),
                    )),
                    array('name' => 'Эксплуатация', 'items' => array(
                        array('n' => '01', 'title' => 'Монтаж', 'text' => 'Готовая установка: подключение к трубопроводу и электросети.'),
                        array('n' => '02', 'title' => 'Наладка', 'text' => 'Настройка уставок давления, проверка работы защит.'),
                        array('n' => '03', 'title' => 'Сервис', 'text' => 'Диагностика и ремонт в сертифицированном центре, ЗИП со склада.'),
                    )),
                ),
            ),
            'quickpick' => array(
                'eyebrow' => 'Быстрый подбор',
                'title' => 'Типовые задачи',
                'sub' => 'Выберите установку по масштабу объекта.',
                'cards' => array(
                    array('title' => 'Крупные объекты', 'text' => 'Hydro MPC с 2–6 насосами, частотное регулирование, резервирование.', 'codes' => array('Hydro MPC')),
                    array('title' => 'Средние объекты', 'text' => 'Hydro Multi-E для средних зданий.', 'codes' => array('Hydro Multi-E')),
                    array('title' => 'Небольшие объекты', 'text' => 'Hydro Multi-S для небольших зданий.', 'codes' => array('Hydro Multi-S')),
                ),
            ),
            'catalog' => array(
                'eyebrow' => 'Каталог серий',
                'title' => 'Серии оборудования',
                'sub' => '3 серии установок повышения давления.',
                'filters' => array('Все серии', 'Крупные', 'Средние', 'Небольшие', 'В наличии'),
            ),
            'compare' => array(
                'eyebrow' => 'Сравнение',
                'title' => 'Hydro MPC, Multi-E или Multi-S',
                'sub' => 'Различия по масштабу объекта.',
                'columns' => array('Серия', 'Рабочее колесо', 'DN', 'Подача', 'Напор', 'Мощность', 'Свободный проход', 'Среда', 'Типовое применение'),
            ),
            'why' => array(
                'eyebrow' => 'Почему Grossen',
                'title' => 'Grundfos с сервисом в России',
                'sub' => 'Поставка и обслуживание от официального дилера.',
                'cards' => array(
                    array('title' => 'Подбор по объекту', 'text' => 'Инженер проверяет потребность в давлении и подбирает установку.'),
                    array('title' => 'Наличие на складе', 'text' => 'Типовые позиции отгружаем со склада в Москве и Перми.'),
                    array('title' => 'Сертифицированный сервис', 'text' => 'Ремонт и наладка в сертифицированном центре.'),
                    array('title' => 'ЗИП', 'text' => 'Расходные материалы и узлы со склада.'),
                ),
            ),
            'faq' => array(
                'eyebrow' => 'FAQ',
                'title' => 'Частые вопросы',
                'items' => array(
                    array('q' => 'Сколько насосов в установке?', 'a' => 'От 2 до 6 параллельно подключённых насосов. Количество зависит от потребности в давлении и резервирования.'),
                    array('q' => 'Нужен ли отдельный шкаф управления?', 'a' => 'Нет, шкаф встроен в установку. Всё готово к подключению.'),
                    array('q' => 'Можно ли отремонтировать в России?', 'a' => 'Да. Мы сертифицированный сервисный центр Grundfos.'),
                    array('q' => 'Зачем нужно частотное регулирование?', 'a' => 'Плавное регулирование давления, снижение потребления, защита двигателя.'),
                ),
            ),
            'crosslinks' => array(
                'title' => 'Другие категории Grundfos',
                'items' => array(
                    array('label' => 'Вертикальные многоступенчатые', 'meta' => 'CR, CRE', 'href' => '../vertical-multi/index.php'),
                    array('label' => 'Циркуляционные насосы', 'meta' => 'MAGNA3, ALPHA', 'href' => '../circulators/index.php'),
                ),
            ),
        ),

        // ==================== GRUNDFOS: ПОЖАРОТУШЕНИЕ ====================
        'grundfos/firefighting' => array(
            'hero' => array(
                'badge' => 'Категория оборудования',
                'title' => 'Насосные установки пожаротушения',
                'lead' => 'Насосные установки пожаротушения Grundfos Hydro EN, Fire NKF, Fire HSEF: сертифицированные решения для систем пожаротушения.',
                'facts' => array(
                    array('v' => '3', 'l' => 'серии'),
                    array('v' => 'пожаротуш.', 'l' => 'применение'),
                    array('v' => 'сертификат', 'l' => 'соответствие'),
                    array('v' => 'резерв.', 'l' => 'насос'),
                ),
                'image' => 'img/hero.webp',
                'caption' => 'Установка пожаротушения Hydro EN',
            ),
            'overview' => array(
                'eyebrow' => 'Обзор категории',
                'title' => 'Сертифицированные решения для пожаротушения',
                'paragraphs' => array(
                    'Hydro EN — установки с электродвигателем. Сертификат соответствия требованиям пожаротушения.',
                    'Fire NKF и Fire HSEF — с дизельным двигателем. Резервирование электроснабжения.',
                ),
                'tabs' => array(
                    array('name' => 'Задачи', 'items' => array(
                        array('n' => '01', 'title' => 'Пожаротушение', 'text' => 'Системы пожаротушения зданий, промышленных объектов.'),
                        array('n' => '02', 'title' => 'Промышленность', 'text' => 'Промышленные объекты, склады, производства.'),
                        array('n' => '03', 'title' => 'Инфраструктура', 'text' => 'Транспортные узлы, тоннели, метро.'),
                    )),
                    array('name' => 'Конструкция', 'items' => array(
                        array('n' => '01', 'title' => 'Сертификат', 'text' => 'Все установки сертифицированы для пожаротушения.'),
                        array('n' => '02', 'title' => 'Резервирование', 'text' => 'Основной и резервный насос, автоматическое переключение.'),
                        array('n' => '03', 'title' => 'Тип двигателя', 'text' => 'Электродвигатель (Hydro EN) или дизель (Fire NKF, Fire HSEF).'),
                    )),
                    array('name' => 'Эксплуатация', 'items' => array(
                        array('n' => '01', 'title' => 'Монтаж', 'text' => 'Готовая установка: подключение к трубопроводу и электросети.'),
                        array('n' => '02', 'title' => 'Наладка', 'text' => 'Настройка уставок давления, проверка работы защит.'),
                        array('n' => '03', 'title' => 'Сервис', 'text' => 'Диагностика и ремонт в сертифицированном центре, ЗИП со склада.'),
                    )),
                ),
            ),
            'quickpick' => array(
                'eyebrow' => 'Быстрый подбор',
                'title' => 'Типовые задачи',
                'sub' => 'Выберите установку по типу двигателя.',
                'cards' => array(
                    array('title' => 'Электродвигатель', 'text' => 'Hydro EN для объектов с надёжным электроснабжением.', 'codes' => array('Hydro EN')),
                    array('title' => 'Дизельный двигатель', 'text' => 'Fire NKF, Fire HSEF для резервирования электроснабжения.', 'codes' => array('Fire NKF', 'Fire HSEF')),
                ),
            ),
            'catalog' => array(
                'eyebrow' => 'Каталог серий',
                'title' => 'Серии оборудования',
                'sub' => '3 серии установок пожаротушения.',
                'filters' => array('Все серии', 'С электродвигателем', 'С дизелем', 'В наличии'),
            ),
            'compare' => array(
                'eyebrow' => 'Сравнение',
                'title' => 'Hydro EN, Fire NKF или Fire HSEF',
                'sub' => 'Различия в типе двигателя.',
                'columns' => array('Серия', 'Рабочее колесо', 'DN', 'Подача', 'Напор', 'Мощность', 'Свободный проход', 'Среда', 'Типовое применение'),
            ),
            'why' => array(
                'eyebrow' => 'Почему Grossen',
                'title' => 'Grundfos с сервисом в России',
                'sub' => 'Поставка и обслуживание от официального дилера.',
                'cards' => array(
                    array('title' => 'Подбор по объекту', 'text' => 'Инженер проверяет требования пожаротушения и подбирает установку.'),
                    array('title' => 'Наличие на складе', 'text' => 'Типовые позиции отгружаем со склада в Москве и Перми.'),
                    array('title' => 'Сертифицированный сервис', 'text' => 'Ремонт и наладка в сертифицированном центре.'),
                    array('title' => 'ЗИП', 'text' => 'Расходные материалы и узлы со склада.'),
                ),
            ),
            'faq' => array(
                'eyebrow' => 'FAQ',
                'title' => 'Частые вопросы',
                'items' => array(
                    array('q' => 'Какой тип двигателя выбрать?', 'a' => 'Электродвигатель — для объектов с надёжным электроснабжением. Дизель — для резервирования электроснабжения.'),
                    array('q' => 'Есть ли сертификат?', 'a' => 'Да, все установки сертифицированы для пожаротушения.'),
                    array('q' => 'Можно ли отремонтировать в России?', 'a' => 'Да. Мы сертифицированный сервисный центр Grundfos.'),
                    array('q' => 'Зачем нужно резервирование?', 'a' => 'Основной и резервный насос: при отказе основного автоматически включается резервный.'),
                ),
            ),
            'crosslinks' => array(
                'title' => 'Другие категории Grundfos',
                'items' => array(
                    array('label' => 'Вертикальные многоступенчатые', 'meta' => 'CR, CRE', 'href' => '../vertical-multi/index.php'),
                    array('label' => 'Установки повышения давления', 'meta' => 'Hydro MPC', 'href' => '../booster-sets/index.php'),
                ),
            ),
        ),

        // ==================== GRUNDFOS: ДОЗИРОВОЧНЫЕ ====================
        'grundfos/dosing' => array(
            'hero' => array(
                'badge' => 'Категория оборудования',
                'title' => 'Дозировочные насосы',
                'lead' => 'Дозировочные насосы Grundfos DDA, DDC, DDE, DME, DMX, DMH: точное дозирование реагентов для водоподготовки и промышленности.',
                'facts' => array(
                    array('v' => '6', 'l' => 'серий'),
                    array('v' => 'до 940 л/ч', 'l' => 'подача'),
                    array('v' => 'до 16 бар', 'l' => 'давление'),
                    array('v' => 'Smart Digital', 'l' => 'управление'),
                ),
                'image' => 'img/hero.webp',
                'caption' => 'Дозировочный насос DDA',
            ),
            'overview' => array(
                'eyebrow' => 'Обзор категории',
                'title' => 'Точное дозирование реагентов',
                'paragraphs' => array(
                    'DDA и DDC — цифровые мембранные насосы. Точное дозирование, широкий диапазон расходов.',
                    'DME — насосы Smart Digital с производительностью до 940 л/ч. Максимальная точность и гибкость.',
                    'DMX и DMH — для специальных применений: высокие давления, специальные материалы.',
                ),
                'tabs' => array(
                    array('name' => 'Задачи', 'items' => array(
                        array('n' => '01', 'title' => 'Водоподготовка', 'text' => 'Дозирование реагентов для очистки воды: коагулянты, флокулянты, дезинфекция.'),
                        array('n' => '02', 'title' => 'Промышленность', 'text' => 'Технологические процессы, дозирование химикатов.'),
                        array('n' => '03', 'title' => 'Котлы', 'text' => 'Водоподготовка для котельных: умягчение, деаэрация.'),
                    )),
                    array('name' => 'Конструкция', 'items' => array(
                        array('n' => '01', 'title' => 'Мембранная схема', 'text' => 'Точное дозирование, отсутствие утечек, широкий диапазон расходов.'),
                        array('n' => '02', 'title' => 'Цифровое управление', 'text' => 'DDA, DDC, DME — цифровое управление, точное дозирование.'),
                        array('n' => '03', 'title' => 'Материалы', 'text' => 'ПВХ, ПВДФ, нержавеющая сталь — под состав реагента.'),
                    )),
                    array('name' => 'Эксплуатация', 'items' => array(
                        array('n' => '01', 'title' => 'Настройка', 'text' => 'Настройка расхода и давления, калибровка.'),
                        array('n' => '02', 'title' => 'Обслуживание', 'text' => 'Замена мембраны и клапанов, проверка характеристик.'),
                        array('n' => '03', 'title' => 'Сервис', 'text' => 'Диагностика и ремонт в сертифицированном центре, ЗИП со склада.'),
                    )),
                ),
            ),
            'quickpick' => array(
                'eyebrow' => 'Быстрый подбор',
                'title' => 'Типовые задачи',
                'sub' => 'Выберите насос по производительности.',
                'cards' => array(
                    array('title' => 'Малая производительность', 'text' => 'DDC до 15 л/ч для небольших систем.', 'codes' => array('DDC')),
                    array('title' => 'Средняя производительность', 'text' => 'DDA до 200 л/ч для большинства задач.', 'codes' => array('DDA')),
                    array('title' => 'Высокая производительность', 'text' => 'DME до 940 л/ч для крупных систем.', 'codes' => array('DME')),
                ),
            ),
            'catalog' => array(
                'eyebrow' => 'Каталог серий',
                'title' => 'Серии оборудования',
                'sub' => '6 серий дозировочных насосов.',
                'filters' => array('Все серии', 'Малая', 'Средняя', 'Высокая', 'В наличии'),
            ),
            'compare' => array(
                'eyebrow' => 'Сравнение',
                'title' => 'DDA, DDC или DME',
                'sub' => 'Различия по производительности.',
                'columns' => array('Серия', 'Рабочее колесо', 'DN', 'Подача', 'Напор', 'Мощность', 'Свободный проход', 'Среда', 'Типовое применение'),
            ),
            'why' => array(
                'eyebrow' => 'Почему Grossen',
                'title' => 'Grundfos с сервисом в России',
                'sub' => 'Поставка и обслуживание от официального дилера.',
                'cards' => array(
                    array('title' => 'Подбор по задаче', 'text' => 'Инженер проверяет требуемую дозировку и подбирает насос.'),
                    array('title' => 'Наличие на складе', 'text' => 'Типовые позиции отгружаем со склада в Москве и Перми.'),
                    array('title' => 'Сертифицированный сервис', 'text' => 'Ремонт и замена мембран в сертифицированном центре.'),
                    array('title' => 'ЗИП', 'text' => 'Расходные материалы и узлы со склада.'),
                ),
            ),
            'faq' => array(
                'eyebrow' => 'FAQ',
                'title' => 'Частые вопросы',
                'items' => array(
                    array('q' => 'Какая максимальная производительность?', 'a' => 'DME — до 940 л/ч. Для больших расходов — несколько насосов в параллель.'),
                    array('q' => 'Можно ли дозировать агрессивные реагенты?', 'a' => 'Да, есть исполнения из специальных материалов: ПВХ, ПВДФ, нержавеющая сталь.'),
                    array('q' => 'Можно ли отремонтировать в России?', 'a' => 'Да. Мы сертифицированный сервисный центр Grundfos.'),
                    array('q' => 'Зачем нужно точное дозирование?', 'a' => 'Точное дозирование реагентов снижает расход химикатов и улучшает качество воды.'),
                ),
            ),
            'crosslinks' => array(
                'title' => 'Другие категории Grundfos',
                'items' => array(
                    array('label' => 'Вертикальные многоступенчатые', 'meta' => 'CR, CRE', 'href' => '../vertical-multi/index.php'),
                    array('label' => 'Циркуляционные насосы', 'meta' => 'MAGNA3, ALPHA', 'href' => '../circulators/index.php'),
                ),
            ),
        ),
    );
}

function getHubCss() {
    return '
/* Hub tabs */
.hub-tabs { margin-top: 40px; }
.hub-tabs__nav { display: flex; gap: 8px; border-bottom: 1px solid #E5E9ED; margin-bottom: 24px; flex-wrap: wrap; }
.hub-tabs__btn { background: transparent; border: none; padding: 12px 20px; font-size: 15px; font-weight: 500; color: #555; cursor: pointer; border-bottom: 2px solid transparent; font-family: inherit; transition: color .2s, border-color .2s; }
.hub-tabs__btn:hover { color: #004F9E; }
.hub-tabs__btn--active { color: #004F9E; border-bottom-color: #004F9E; }
.hub-tabs__panel { display: none; }
.hub-tabs__panel--active { display: block; }
.hub-tabs__grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(260px, 1fr)); gap: 20px; }
.hub-tab-card { background: #fff; border: 1px solid #E5E9ED; border-radius: 12px; padding: 24px; transition: transform .2s, box-shadow .2s; }
.hub-tab-card:hover { transform: translateY(-2px); box-shadow: 0 8px 24px rgba(0,79,158,.08); }
.hub-tab-card__num { display: inline-block; font-size: 13px; font-weight: 600; color: #004F9E; background: #E6F3FA; padding: 4px 10px; border-radius: 20px; margin-bottom: 12px; }
.hub-tab-card__title { font-size: 18px; font-weight: 600; margin: 0 0 8px; color: #1A1A1B; }
.hub-tab-card__text { margin: 0; font-size: 14px; line-height: 1.6; color: #555; }

/* Hub quick */
.hub-quick { padding: 80px 0; background: #F4F7F9; }
.hub-quick__grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(260px, 1fr)); gap: 20px; margin-top: 32px; }
.hub-quick-card { background: #fff; border: 1px solid #E5E9ED; border-radius: 12px; padding: 28px; display: flex; flex-direction: column; gap: 12px; }
.hub-quick-card__title { font-size: 18px; font-weight: 600; margin: 0; color: #1A1A1B; }
.hub-quick-card__text { margin: 0; font-size: 14px; line-height: 1.6; color: #555; flex: 1; }
.hub-quick-card__codes { display: flex; gap: 6px; flex-wrap: wrap; }
.hub-quick-card__code { font-size: 12px; font-weight: 600; color: #004F9E; background: #E6F3FA; padding: 4px 10px; border-radius: 20px; }
.hub-quick-card__link { font-size: 14px; font-weight: 600; color: #004F9E; text-decoration: none; margin-top: 8px; }
.hub-quick-card__link:hover { text-decoration: underline; }

/* Hub filters */
.hub-filters { display: flex; gap: 8px; flex-wrap: wrap; margin-top: 20px; }
.hub-filter { background: #fff; border: 1px solid #E5E9ED; padding: 8px 16px; border-radius: 20px; font-size: 13px; font-weight: 500; cursor: pointer; font-family: inherit; transition: all .2s; }
.hub-filter:hover { border-color: #004F9E; color: #004F9E; }
.hub-filter--active { background: #004F9E; color: #fff; border-color: #004F9E; }

/* Hub compare */
.hub-compare { padding: 80px 0; background: #fff; }
.hub-compare__wrap { margin-top: 32px; overflow-x: auto; border-radius: 12px; border: 1px solid #E5E9ED; }
.hub-compare__table { width: 100%; border-collapse: collapse; font-size: 14px; min-width: 720px; }
.hub-compare__table th, .hub-compare__table td { padding: 14px 16px; text-align: left; border-bottom: 1px solid #E5E9ED; vertical-align: top; }
.hub-compare__table thead th { background: #F4F7F9; font-weight: 600; color: #1A1A1B; }
.hub-compare__table tbody th { font-weight: 600; color: #004F9E; background: #FAFBFC; }

/* Hub why */
.hub-why { padding: 80px 0; background: #F4F7F9; }
.hub-why__grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); gap: 20px; margin-top: 32px; }
.hub-why-card { background: #fff; border: 1px solid #E5E9ED; border-radius: 12px; padding: 28px; }
.hub-why-card__icon { width: 44px; height: 44px; background: #E6F3FA; color: #004F9E; border-radius: 10px; display: flex; align-items: center; justify-content: center; margin-bottom: 16px; }
.hub-why-card h3 { font-size: 17px; font-weight: 600; margin: 0 0 8px; color: #1A1A1B; }
.hub-why-card p { margin: 0; font-size: 14px; line-height: 1.6; color: #555; }

/* Hub cross */
.hub-cross { padding: 60px 0; background: #fff; border-top: 1px solid #E5E9ED; }
.hub-cross__grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); gap: 16px; margin-top: 24px; }
.hub-cross-card { display: flex; flex-direction: column; gap: 4px; padding: 20px; border: 1px solid #E5E9ED; border-radius: 12px; text-decoration: none; transition: all .2s; }
.hub-cross-card:hover { border-color: #004F9E; background: #F4F7F9; transform: translateY(-2px); }
.hub-cross-card__label { font-size: 15px; font-weight: 600; color: #1A1A1B; }
.hub-cross-card__meta { font-size: 13px; color: #004F9E; }
';
}

function getHubTabsJs() {
    return '/* Hub tabs */
(function() {
  var tabs = document.getElementById("hubTabs");
  if (!tabs) return;
  var buttons = tabs.querySelectorAll(".hub-tabs__btn");
  var panels = tabs.querySelectorAll(".hub-tabs__panel");
  buttons.forEach(function(btn) {
    btn.addEventListener("click", function() {
      var idx = btn.getAttribute("data-tab");
      buttons.forEach(function(b) { b.classList.remove("hub-tabs__btn--active"); });
      panels.forEach(function(p) { p.classList.remove("hub-tabs__panel--active"); });
      btn.classList.add("hub-tabs__btn--active");
      var panel = tabs.querySelector("[data-panel=\\"" + idx + "\\"]");
      if (panel) panel.classList.add("hub-tabs__panel--active");
    });
  });
})();
';
}
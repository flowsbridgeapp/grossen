<?php
error_reporting(E_ALL); ini_set('display_errors', 1);

$root = realpath(__DIR__ . '/..');

// Групповые категории, которые НУЖНО оставить
$keep = [
    'grundfos' => ['vertical-multi','inline-single','end-suction','horizontal-multi',
                   'circulators','semi-submersible','booster-sets','firefighting',
                   'dosing','submersible'],
    'ridan'    => ['centrifugal','circulators','drainage'],
    'shinhoo'  => ['circulators'],
];

$removed = 0;
foreach ($keep as $brand => $groups) {
    $brandDir = $root . '/' . $brand;
    if (!is_dir($brandDir)) continue;
    
    foreach (scandir($brandDir) as $item) {
        if ($item === '.' || $item === '..' || $item === 'index.php') continue;
        if (in_array($item, $groups, true)) continue;
        
        $path = $brandDir . '/' . $item;
        if (is_dir($path)) {
            // Удаляем папку рекурсивно
            $it = new RecursiveIteratorIterator(
                new RecursiveDirectoryIterator($path, RecursiveDirectoryIterator::SKIP_DOTS),
                RecursiveIteratorIterator::CHILD_FIRST
            );
            foreach ($it as $f) {
                if ($f->isDir()) rmdir($f->getPathname());
                else unlink($f->getPathname());
            }
            rmdir($path);
            echo "✓ Удалена папка {$brand}/{$item}<br>";
            $removed++;
        }
    }
}

echo "<hr>Удалено папок: {$removed}. <a href='?action=products'>← В админку</a>";
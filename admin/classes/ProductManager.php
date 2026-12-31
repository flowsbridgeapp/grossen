<?php
/**
 * ProductManager.php — управление каталогом продукции (серии + справочники)
 * Данные: admin/products.json
 */
class ProductManager {
    private $root;
    private $jsonFile;
    private $data;

    public function __construct() {
        $this->root = realpath(__DIR__ . '/..');
        $this->jsonFile = $this->root . '/products.json';
        $this->load();
    }

    private function load() {
        $this->data = array('applications' => array(), 'equipment_types' => array(), 'series' => array());
        if (file_exists($this->jsonFile)) {
            $decoded = json_decode(file_get_contents($this->jsonFile), true);
            if (is_array($decoded)) {
                $this->data = array_merge($this->data, $decoded);
            }
        }
    }

    public function save() {
        $flags = JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES;
        return file_put_contents($this->jsonFile, json_encode($this->data, $flags)) !== false;
    }

    /* ---------- СПРАВОЧНИК: Применение ---------- */
    public function getApplications() { return $this->data['applications']; }

    public function getApplication($id) {
        foreach ($this->data['applications'] as $a) { if ($a['id'] === $id) return $a; }
        return null;
    }

    public function addApplication($id, $label) {
        foreach ($this->data['applications'] as $a) { if ($a['id'] === $id) return false; }
        $this->data['applications'][] = array('id' => $id, 'label' => $label);
        return $this->save();
    }

    public function updateApplication($id, $label) {
        foreach ($this->data['applications'] as &$a) {
            if ($a['id'] === $id) { $a['label'] = $label; return $this->save(); }
        }
        return false;
    }

    public function deleteApplication($id) {
        $out = array();
        foreach ($this->data['applications'] as $a) { if ($a['id'] !== $id) $out[] = $a; }
        $this->data['applications'] = $out;
        // Удаляем ссылку из серий
        foreach ($this->data['series'] as &$s) {
            $s['applications'] = array_values(array_filter($s['applications'] ?? array(), function($aid) use ($id) { return $aid !== $id; }));
        }
        return $this->save();
    }

    /* ---------- СПРАВОЧНИК: Типы оборудования ---------- */
    public function getEquipmentTypes() { return $this->data['equipment_types']; }

    public function getEquipmentType($id) {
        foreach ($this->data['equipment_types'] as $t) { if ($t['id'] === $id) return $t; }
        return null;
    }

    public function addEquipmentType($id, $label, $catId = null) {
        foreach ($this->data['equipment_types'] as $t) { if ($t['id'] === $id) return false; }
        $this->data['equipment_types'][] = array('id' => $id, 'label' => $label, 'cat_id' => $catId);
        return $this->save();
    }

    public function updateEquipmentType($id, $label, $catId = null) {
        foreach ($this->data['equipment_types'] as &$t) {
            if ($t['id'] === $id) { $t['label'] = $label; $t['cat_id'] = $catId; return $this->save(); }
        }
        return false;
    }

    public function deleteEquipmentType($id) {
        $out = array();
        foreach ($this->data['equipment_types'] as $t) { if ($t['id'] !== $id) $out[] = $t; }
        $this->data['equipment_types'] = $out;
        return $this->save();
    }

    /* ---------- СЕРИИ ---------- */
    public function getSeries() { return $this->data['series']; }

    public function getSeriesById($id) {
        foreach ($this->data['series'] as $s) { if ($s['id'] === $id) return $s; }
        return null;
    }

    /** Получить серии, привязанные к категории */
    public function getSeriesByCategory($categoryKey) {
        $out = array();
        foreach ($this->data['series'] as $s) {
            if (($s['category_key'] ?? '') === $categoryKey) $out[] = $s;
        }
        return $out;
    }

    public function getSeriesByBrandCategory($brandId, $categoryKey) {
    $out = array();
    foreach ($this->data['series'] as $s) {
        if (($s['brand_id'] ?? '') === $brandId && ($s['category_key'] ?? '') === $categoryKey) $out[] = $s;
        }
        return $out;
    }

    /** Получить серии по бренду */
    public function getSeriesByBrand($brandId) {
        $out = array();
        foreach ($this->data['series'] as $s) {
            if (($s['brand_id'] ?? '') === $brandId) $out[] = $s;
        }
        return $out;
    }

    public function addSeries($data) {
        $id = $data['id'] ?? '';
        if ($id === '') return false;
        if ($this->getSeriesById($id)) return false;

        $series = array(
            'id'              => $id,
            'code'            => $data['code'] ?? '',
            'name'            => $data['name'] ?? '',
            'brand_id'        => $data['brand_id'] ?? '',
            'category_key'    => $data['category_key'] ?? '',
            'equipment_type'  => $data['equipment_type'] ?? '',
            'equipment_category' => $data['equipment_category'] ?? 'pumps',
            'applications'    => $data['applications'] ?? array(),
            'in_stock'        => !empty($data['in_stock']),
            'flow_max'        => $this->parseFloat($data['flow_max'] ?? null),
            'flow_label'      => $data['flow_label'] ?? '',
            'head_max'        => $this->parseFloat($data['head_max'] ?? null),
            'head_label'      => $data['head_label'] ?? '',
            'pressure_max'    => $this->parseFloat($data['pressure_max'] ?? null),
            'pressure_label'  => $data['pressure_label'] ?? '',
            'temp_range'      => $data['temp_range'] ?? '',
            'analog'          => $data['analog'] ?? '',
            'page_url'        => $data['page_url'] ?? '',
            'specs'           => $data['specs'] ?? array(),
        );
        $this->data['series'][] = $series;
        return $this->save();
    }

    public function updateSeries($id, $data) {
        foreach ($this->data['series'] as &$s) {
            if ($s['id'] !== $id) continue;

            // Строковые поля — обновляем, если ключ присутствует
            if (array_key_exists('code', $data))           $s['code'] = $data['code'];
            if (array_key_exists('name', $data))           $s['name'] = $data['name'];
            if (array_key_exists('brand_id', $data))       $s['brand_id'] = $data['brand_id'];
            if (array_key_exists('category_key', $data))   $s['category_key'] = $data['category_key'];
            if (array_key_exists('equipment_type', $data)) $s['equipment_type'] = $data['equipment_type'];
            if (array_key_exists('equipment_category', $data)) $s['equipment_category'] = $data['equipment_category'];
            if (array_key_exists('flow_label', $data))     $s['flow_label'] = $data['flow_label'];
            if (array_key_exists('head_label', $data))     $s['head_label'] = $data['head_label'];
            if (array_key_exists('pressure_label', $data)) $s['pressure_label'] = $data['pressure_label'];
            if (array_key_exists('temp_range', $data))     $s['temp_range'] = $data['temp_range'];
            if (array_key_exists('analog', $data))         $s['analog'] = $data['analog'];
            if (array_key_exists('page_url', $data))       $s['page_url'] = $data['page_url'];
            if (array_key_exists('specs', $data))          $s['specs'] = $data['specs'];

            // Числовые поля — обновляем, если ключ присутствует (включая null)
            if (array_key_exists('flow_max', $data))       $s['flow_max'] = $this->parseFloat($data['flow_max']);
            if (array_key_exists('head_max', $data))       $s['head_max'] = $this->parseFloat($data['head_max']);
            if (array_key_exists('pressure_max', $data))   $s['pressure_max'] = $this->parseFloat($data['pressure_max']);

            // Булево поле
            if (array_key_exists('in_stock', $data))       $s['in_stock'] = !empty($data['in_stock']);

            // Массив applications — обновляем, если ключ присутствует
            if (array_key_exists('applications', $data))   $s['applications'] = $data['applications'];

            return $this->save();
        }
        return false;
    }

    public function deleteSeries($id) {
        $out = array();
        foreach ($this->data['series'] as $s) { if ($s['id'] !== $id) $out[] = $s; }
        $this->data['series'] = $out;
        return $this->save();
    }

    /* ---------- ПОИСК / ФИЛЬТРАЦИЯ ---------- */
    public function searchSeries($filters = array()) {
        $q        = strtolower($filters['q'] ?? '');
        $catKey   = $filters['category_key'] ?? '';
        $brandId  = $filters['brand_id'] ?? '';
        $typeId   = $filters['equipment_type'] ?? '';
        $appIds   = $filters['applications'] ?? array();
        $inStock  = isset($filters['in_stock']) ? (bool)$filters['in_stock'] : null;
        $flowMin  = isset($filters['flow_min']) ? (float)$filters['flow_min'] : null;
        $flowMax  = isset($filters['flow_max']) ? (float)$filters['flow_max'] : null;
        $headMin  = isset($filters['head_min']) ? (float)$filters['head_min'] : null;
        $headMax  = isset($filters['head_max']) ? (float)$filters['head_max'] : null;

        $out = array();
        foreach ($this->data['series'] as $s) {
            if ($q !== '' && stripos($s['code'] . ' ' . $s['name'], $q) === false) continue;
            if ($catKey !== '' && ($s['category_key'] ?? '') !== $catKey) continue;
            if ($brandId !== '' && ($s['brand_id'] ?? '') !== $brandId) continue;
            if ($typeId !== '' && ($s['equipment_type'] ?? '') !== $typeId) continue;
            if (!empty($appIds)) {
                $sApps = $s['applications'] ?? array();
                if (count(array_intersect($appIds, $sApps)) === 0) continue;
            }
            if ($inStock !== null && !empty($s['in_stock']) !== $inStock) continue;
            if ($flowMin !== null && ($s['flow_max'] === null || $s['flow_max'] < $flowMin)) continue;
            if ($flowMax !== null && ($s['flow_max'] === null || $s['flow_max'] > $flowMax)) continue;
            if ($headMin !== null && ($s['head_max'] === null || $s['head_max'] < $headMin)) continue;
            if ($headMax !== null && ($s['head_max'] === null || $s['head_max'] > $headMax)) continue;
            $out[] = $s;
        }
        return $out;
    }

    /* ---------- СТАТИСТИКА ---------- */
    public function countSeries() { return count($this->data['series']); }

    public function countInStock() {
        $n = 0;
        foreach ($this->data['series'] as $s) { if (!empty($s['in_stock'])) $n++; }
        return $n;
    }

    /** Экспорт для JS-каталога (формат, совместимый с DATA в vandjord-catalog.php) */
    public function exportForCatalogJs() {
        $rows = array();
        foreach ($this->data['series'] as $s) {
            $rows[] = array(
                $s['code'],
                $s['name'],
                $s['equipment_type'],
                $s['flow_max'],
                $s['head_max'],
                $s['flow_label'],
                $s['head_label'],
                $s['analog'],
                $s['in_stock'] ? 1 : 0,
                $s['page_url'],
            );
        }
        return $rows;
    }

    /* ---------- УТИЛИТЫ ---------- */

    /**
     * Безопасный парсинг float. null, '' и нечисловые строки → null.
     */
    private function parseFloat($value) {
        if ($value === null || $value === '') return null;
        $num = (float)$value;
        return is_finite($num) ? $num : null;
    }
}
<?php
/**
 * DocHub.php — управление разделом /doc-hub/
 * Данные: admin/doc-hub.json
 * Файлы:  doc-hub/docs/
 */
class DocHub {
    private $root;
    private $projectRoot;
    private $jsonFile;
    private $docsDir;
    private $data;
    private $allowed = array('pdf','doc','docx','xls','xlsx','jpg','jpeg','webp');

    public function __construct() {
        $this->root = realpath(__DIR__ . '/..');
        $this->projectRoot = realpath($this->root . '/..');
        $this->jsonFile = $this->root . '/doc-hub.json';
        $this->docsDir  = $this->projectRoot . '/doc-hub/docs';
        $this->load();
    }

    private function load() {
        $this->data = array('categories' => array());
        if (file_exists($this->jsonFile)) {
            $decoded = json_decode(file_get_contents($this->jsonFile), true);
            if (is_array($decoded) && isset($decoded['categories'])) {
                $this->data['categories'] = $decoded['categories'];
            }
        }
    }

    public function save() {
        $flags = JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES;
        return file_put_contents($this->jsonFile, json_encode($this->data, $flags)) !== false;
    }

    /* ---------- РАЗДЕЛЫ ---------- */
    public function getCategories() { return $this->data['categories']; }

    public function getCategory($id) {
        foreach ($this->data['categories'] as $c) { if ($c['id'] === $id) return $c; }
        return null;
    }

    public function addCategory($id, $title) {
        foreach ($this->data['categories'] as $c) { if ($c['id'] === $id) return false; }
        $this->data['categories'][] = array('id' => $id, 'title' => $title, 'docs' => array());
        return $this->save();
    }

    public function updateCategory($id, $title) {
        foreach ($this->data['categories'] as &$c) {
            if ($c['id'] === $id) { $c['title'] = $title; return $this->save(); }
        }
        return false;
    }

    /** Удаляет раздел. Файлы на диске НЕ трогает (могут быть общими). */
    public function deleteCategory($id) {
        $out = array();
        foreach ($this->data['categories'] as $c) { if ($c['id'] !== $id) $out[] = $c; }
        $this->data['categories'] = $out;
        return $this->save();
    }

    /** Перемещение раздела: $dir = -1 вверх, +1 вниз */
    public function moveCategory($id, $dir) {
        $cats = $this->data['categories'];
        $pos = null;
        foreach ($cats as $i => $c) { if ($c['id'] === $id) { $pos = $i; break; } }
        if ($pos === null) return false;
        $new = $pos + $dir;
        if ($new < 0 || $new >= count($cats)) return false;
        $tmp = $cats[$pos]; $cats[$pos] = $cats[$new]; $cats[$new] = $tmp;
        $this->data['categories'] = $cats;
        return $this->save();
    }

    /* ---------- ДОКУМЕНТЫ ---------- */
    /** Загрузка файла + добавление записи в раздел */
    public function uploadDoc($catId, $name, $file) {
        $cat = $this->getCategory($catId);
        if (!$cat) return array('ok' => false, 'error' => 'Раздел не найден');
        if (!isset($file['name']) || $file['name'] === '') return array('ok' => false, 'error' => 'Файл не выбран');
        if ($file['error'] !== UPLOAD_ERR_OK) return array('ok' => false, 'error' => 'Ошибка загрузки (' . $file['error'] . ')');

        $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        if (!in_array($ext, $this->allowed, true)) return array('ok' => false, 'error' => 'Формат не разрешён');

        if (!is_dir($this->docsDir)) @mkdir($this->docsDir, 0755, true);

        // Санитизация имени файла
        $base = pathinfo($file['name'], PATHINFO_FILENAME);
        $slug = preg_replace('/[^a-zA-Z0-9_\-]/', '-', $base);
        $slug = trim(preg_replace('/-+/', '-', $slug), '-');
        if ($slug === '') $slug = 'doc';
        $target = $slug . '.' . $ext;
        $c = 1;
        while (file_exists($this->docsDir . '/' . $target)) { $target = $slug . '-' . $c . '.' . $ext; $c++; }

        if (!move_uploaded_file($file['tmp_name'], $this->docsDir . '/' . $target)) {
            return array('ok' => false, 'error' => 'Не удалось сохранить файл');
        }

        foreach ($this->data['categories'] as &$catRef) {
            if ($catRef['id'] === $catId) {
                $catRef['docs'][] = array('name' => $name, 'file' => $target, 'type' => $ext);
                $this->save();
                return array('ok' => true, 'file' => $target);
            }
        }
        return array('ok' => false, 'error' => 'Ошибка записи');
    }

    /** Удаление записи о документе + файла с диска */
    public function deleteDoc($catId, $filename) {
        $safe = basename($filename);
        foreach ($this->data['categories'] as &$cat) {
            if ($cat['id'] !== $catId) continue;
            $out = array();
            foreach ($cat['docs'] as $d) { if ($d['file'] !== $safe) $out[] = $d; }
            $cat['docs'] = $out;
            $this->save();
            $path = $this->docsDir . '/' . $safe;
            $real = realpath($path); $realDir = realpath($this->docsDir);
            if ($real !== false && $realDir !== false && strpos($real, $realDir) === 0 && is_file($real)) {
                @unlink($real);
            }
            return true;
        }
        return false;
    }

    /* ---------- УТИЛИТЫ ---------- */
    public function docExists($filename) {
        return is_file($this->docsDir . '/' . basename($filename));
    }

    public function docSize($filename) {
        $path = $this->docsDir . '/' . basename($filename);
        return is_file($path) ? filesize($path) : 0;
    }

    public static function humanSize($bytes) {
        if ($bytes <= 0) return '—';
        $units = array('Б','КБ','МБ','ГБ');
        $i = (int)floor(log($bytes, 1024));
        if ($i >= count($units)) $i = count($units) - 1;
        return round($bytes / pow(1024, $i), 1) . ' ' . $units[$i];
    }

    public function getDocsDir() { return $this->docsDir; }
}
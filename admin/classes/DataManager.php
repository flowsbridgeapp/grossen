<?php
class DataManager {
    private $root;
    private $projectRoot;
    private $files;
    private $data;

    public function __construct() {
        $this->root = realpath(__DIR__ . '/..');
        $this->projectRoot = realpath($this->root . '/..');
        $this->files = array(
            'config'    => $this->root . '/config.json',
            'templates' => $this->root . '/templates.json',
            'pages'     => $this->root . '/pages.json',
            'settings'  => $this->root . '/settings.json',
            'hubs'      => $this->root . '/hubs.json',
        );
        $this->data = array();
        $this->loadAll();
    }

    private function loadAll() {
        $this->data['config']    = $this->readJson($this->files['config'],    array('brands' => array()));
        $this->data['templates'] = $this->readJson($this->files['templates'], array());
        $this->data['pages']     = $this->readJson($this->files['pages'],     array());
        $this->data['settings']  = $this->readJson($this->files['settings'],  array());
        $this->data['hubs'] = $this->readJson($this->files['hubs'], array());
    }

    private function readJson($path, $default) {
        if (!file_exists($path)) return $default;
        $raw = file_get_contents($path);
        $decoded = json_decode($raw, true);
        return is_array($decoded) ? $decoded : $default;
    }

    private function saveSection($section) {
        $flags = JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES;
        return file_put_contents($this->files[$section], json_encode($this->data[$section], $flags)) !== false;
    }

    /* ---------- БРЕНДЫ ---------- */
    public function getBrands() { return $this->data['config']['brands'] ?? array(); }
    public function getBrand($id) {
        foreach ($this->getBrands() as $b) { if ($b['id'] === $id) return $b; }
        return null;
    }
    public function addBrand($id, $label, $ready = false) {
        if ($this->getBrand($id)) return false;
        $this->data['config']['brands'][] = array('id' => $id, 'label' => $label, 'ready' => $ready, 'categories' => array());
        return $this->saveSection('config');
    }
    public function updateBrand($id, $label, $ready) {
        foreach ($this->data['config']['brands'] as &$b) {
            if ($b['id'] === $id) { $b['label'] = $label; $b['ready'] = $ready; return $this->saveSection('config'); }
        }
        return false;
    }
    public function deleteBrand($id) {
        $out = array(); foreach ($this->getBrands() as $b) { if ($b['id'] !== $id) $out[] = $b; }
        $this->data['config']['brands'] = $out;
        return $this->saveSection('config');
    }

    /* ---------- КАТЕГОРИИ ---------- */
    public function getCategories($brandId) {
        $brand = $this->getBrand($brandId);
        return ($brand && isset($brand['categories'])) ? $brand['categories'] : array();
    }

    public function getHub($brandId, $key) {
    return $this->data['hubs'][$brandId . '/' . $key] ?? null;
    }
    
    public function addCategory($brandId, $key, $label, $href = null) {
        foreach ($this->data['config']['brands'] as &$brand) {
            if ($brand['id'] !== $brandId) continue;
            if (!isset($brand['categories'])) $brand['categories'] = array();
            foreach ($brand['categories'] as $c) { if ($c['key'] === $key) return false; }
            $brand['categories'][] = array('key' => $key, 'label' => $label, 'href' => $href, 'images' => array());
            $this->saveSection('config');
            $this->ensureCategoryDir($brandId, $key);
            return true;
        }
        return false;
    }
    public function updateCategory($brandId, $key, $label, $href) {
        foreach ($this->data['config']['brands'] as &$brand) {
            if ($brand['id'] !== $brandId) continue;
            foreach ($brand['categories'] as &$c) {
                if ($c['key'] === $key) { $c['label'] = $label; $c['href'] = $href; return $this->saveSection('config'); }
            }
        }
        return false;
    }
    public function deleteCategory($brandId, $key) {
        foreach ($this->data['config']['brands'] as &$brand) {
            if ($brand['id'] !== $brandId) continue;
            $out = array(); foreach ($brand['categories'] as $c) { if ($c['key'] !== $key) $out[] = $c; }
            $brand['categories'] = $out;
            return $this->saveSection('config');
        }
        return false;
    }
    public function categoryDirExists($brandId, $key) {
        return is_dir($this->projectRoot . '/' . $brandId . '/' . $key);
    }

    /** Создаёт brand/key/ и brand/key/img/ */
    private function ensureCategoryDir($brandId, $key) {
        $dir = $this->projectRoot . '/' . $brandId . '/' . $key;
        if (!is_dir($dir)) @mkdir($dir, 0755, true);
        $img = $dir . '/img';
        if (!is_dir($img)) @mkdir($img, 0755, true);
        return is_dir($img);
    }

    /* ---------- ИЗОБРАЖЕНИЯ ---------- */
    public function categoryImgDir($brandId, $key) {
        return $this->projectRoot . '/' . $brandId . '/' . $key . '/img';
    }
    public function listCategoryImages($brandId, $key) {
        $dir = $this->categoryImgDir($brandId, $key);
        if (!is_dir($dir)) return array();
        $allowed = array('webp', 'jpg', 'jpeg', 'png');
        $out = array();
        foreach (scandir($dir) as $f) {
            if ($f === '.' || $f === '..') continue;
            $ext = strtolower(pathinfo($f, PATHINFO_EXTENSION));
            if (in_array($ext, $allowed, true) && is_file($dir . '/' . $f)) {
                $out[] = array('name' => $f, 'size' => filesize($dir . '/' . $f), 'mtime' => filemtime($dir . '/' . $f));
            }
        }
        usort($out, function ($a, $b) { return strcmp($a['name'], $b['name']); });
        return $out;
    }
    public function uploadCategoryImages($brandId, $key, $files) {
        $dir = $this->categoryImgDir($brandId, $key);
        if (!is_dir($dir)) @mkdir($dir, 0755, true);
        $allowed = array('webp', 'jpg', 'jpeg', 'png');
        $added = 0; $errors = array();
        if (!isset($files['name'])) return array('added' => 0, 'errors' => array('Файлы не переданы'));
        $names = (array)$files['name']; $tmps = (array)$files['tmp_name']; $errs = (array)$files['error'];
        foreach ($names as $i => $name) {
            if ($errs[$i] !== UPLOAD_ERR_OK) { $errors[] = "$name: ошибка {$errs[$i]}"; continue; }
            $ext = strtolower(pathinfo($name, PATHINFO_EXTENSION));
            if (!in_array($ext, $allowed, true)) { $errors[] = "$name: формат не разрешён"; continue; }
            if (@getimagesize($tmps[$i]) === false) { $errors[] = "$name: не изображение"; continue; }
            $base = pathinfo($name, PATHINFO_FILENAME);
            $slug = preg_replace('/[^a-zA-Z0-9_\-]/', '-', $base);
            $slug = trim(preg_replace('/-+/', '-', $slug), '-');
            if ($slug === '') $slug = 'img';
            $target = $dir . '/' . $slug . '.' . $ext;
            $c = 1;
            while (file_exists($target)) { $target = $dir . '/' . $slug . '-' . $c . '.' . $ext; $c++; }
            if (!move_uploaded_file($tmps[$i], $target)) { $errors[] = "$name: не удалось сохранить"; continue; }
            $added++;
        }
        return array('added' => $added, 'errors' => $errors);
    }
    public function deleteCategoryImage($brandId, $key, $filename) {
        $dir = $this->categoryImgDir($brandId, $key);
        $safe = basename($filename);
        $path = $dir . '/' . $safe;
        $real = realpath($path); $realDir = realpath($dir);
        if ($real === false || $realDir === false || strpos($real, $realDir) !== 0) return false;
        $ext = strtolower(pathinfo($safe, PATHINFO_EXTENSION));
        if (!in_array($ext, array('webp', 'jpg', 'jpeg', 'png'), true)) return false;
        return is_file($real) ? unlink($real) : false;
    }

    /* ---------- ГАЛЕРЕЯ (задел) ---------- */
    public function getGallerySettings($brandId, $key) {
        $brand = $this->getBrand($brandId); if (!$brand) return null;
        foreach ($brand['categories'] as $c) {
            if ($c['key'] === $key) return $c['gallery'] ?? array('width' => null, 'height' => null, 'fit' => 'contain');
        }
        return null;
    }
    public function setGallerySettings($brandId, $key, $settings) {
        foreach ($this->data['config']['brands'] as &$brand) {
            if ($brand['id'] !== $brandId) continue;
            foreach ($brand['categories'] as &$c) {
                if ($c['key'] === $key) { $c['gallery'] = $settings; return $this->saveSection('config'); }
            }
        }
        return false;
    }

    /* ---------- ШАБЛОНЫ / СТРАНИЦЫ / НАСТРОЙКИ ---------- */
    public function getTemplates() { return $this->data['templates']; }
    public function addTemplate($id, $name, $description, $headerFile, $footerFile) {
        foreach ($this->data['templates'] as $t) { if ($t['id'] === $id) return false; }
        $this->data['templates'][] = array('id' => $id, 'name' => $name, 'description' => $description, 'header_file' => $headerFile, 'footer_file' => $footerFile);
        return $this->saveSection('templates');
    }
    public function deleteTemplate($id) {
        $out = array(); foreach ($this->data['templates'] as $t) { if ($t['id'] !== $id) $out[] = $t; }
        $this->data['templates'] = $out; return $this->saveSection('templates');
    }
    public function getPages() { return $this->data['pages']; }
    public function getPage($id) { foreach ($this->data['pages'] as $p) { if ($p['id'] === $id) return $p; } return null; }
    public function addPage($data) {
        if (!isset($data['id']) || $data['id'] === '') $data['id'] = uniqid('page_');
        if (!isset($data['created_at'])) $data['created_at'] = date('Y-m-d H:i:s');
        $this->data['pages'][] = $data; return $this->saveSection('pages');
    }
    public function updatePage($id, $data) {
        foreach ($this->data['pages'] as &$p) { if ($p['id'] === $id) { $p = array_merge($p, $data); return $this->saveSection('pages'); } }
        return false;
    }
    public function deletePage($id) {
        $out = array(); foreach ($this->data['pages'] as $p) { if ($p['id'] !== $id) $out[] = $p; }
        $this->data['pages'] = $out; return $this->saveSection('pages');
    }
    public function getSettings() { return $this->data['settings']; }
    public function updateSettings($settings) { $this->data['settings'] = $settings; return $this->saveSection('settings'); }

    public function scanGallery($relativeFolder) {
        $path = $this->projectRoot . '/' . ltrim($relativeFolder, '/');
        if (!is_dir($path)) return array();
        $files = glob($path . '/*.{jpg,jpeg,png,webp,svg,avif,JPG,JPEG,PNG,WEBP,SVG,AVIF}', GLOB_BRACE);
        if (!$files) $files = array();
        $files = array_values(array_filter($files, 'is_file')); sort($files);
        $out = array(); foreach ($files as $abs) { $out[] = ltrim(str_replace($this->projectRoot, '', $abs), '/'); }
        return $out;
    }
    public function getProjectRoot() { return $this->projectRoot; }
}
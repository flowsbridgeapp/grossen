<?php
error_reporting(E_ALL);
ini_set('display_errors', '1');
require_once __DIR__ . '/classes/DataManager.php';
$dm = new DataManager();

require_once __DIR__ . '/classes/DocHub.php';
$dochub = new DocHub();

require_once __DIR__ . '/classes/ProductManager.php';
$pm = new ProductManager();

$action  = $_GET['action'] ?? 'dashboard';
$message = '';
$msgType = 'success';

/* ---------- POST ---------- */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $pa = $_POST['action'] ?? '';

    /* --- БРЕНДЫ --- */
    if ($pa === 'add_brand') {
        $id = strtolower(preg_replace('/[^a-zA-Z0-9_\-]/', '', $_POST['id']));
        $label = trim($_POST['label']);
        $ready = isset($_POST['ready']);
        if ($id === '' || $label === '') { $message='Заполните поля'; $msgType='error'; }
        elseif ($dm->getBrand($id))      { $message="Бренд '{$id}' уже есть"; $msgType='error'; }
        elseif ($dm->addBrand($id,$label,$ready)) { $message="Бренд '{$label}' добавлен"; }
        else { $message='Ошибка сохранения'; $msgType='error'; }
    }
    if ($pa === 'update_brand') {
        $message = $dm->updateBrand($_POST['id'], trim($_POST['label']), isset($_POST['ready']))
            ? 'Бренд обновлён' : 'Ошибка обновления';
        if ($message !== 'Бренд обновлён') $msgType='error';
    }
    if ($pa === 'delete_brand') {
        $id = $_POST['id'] ?? '';
        if ($dm->deleteBrand($id)) {
            $root = realpath(__DIR__ . '/..');
            $dir = $root . '/' . $id;
            if (is_dir($dir)) {
                $it = new RecursiveIteratorIterator(
                    new RecursiveDirectoryIterator($dir, RecursiveDirectoryIterator::SKIP_DOTS),
                    RecursiveIteratorIterator::CHILD_FIRST
                );
                foreach ($it as $f) {
                    if ($f->isDir()) rmdir($f->getPathname()); else unlink($f->getPathname());
                }
                rmdir($dir);
            }
            $message = 'Бренд удалён, папка удалена';
        } else { $message = 'Ошибка удаления'; $msgType='error'; }
    }

    /* --- КАТЕГОРИИ --- */
    if ($pa === 'add_category') {
        $bid = $_POST['brand_id'];
        $key = strtolower(preg_replace('/[^a-zA-Z0-9_\-]/','-',trim($_POST['key'])));
        $label = trim($_POST['label']);
        $href = trim($_POST['href']);
        if ($key===''||$label==='') { $message='Заполните ключ и название'; $msgType='error'; }
        else {
            if ($href==='') $href = $bid.'/'.$key.'/index.php';
            if ($dm->addCategory($bid,$key,$label,$href)) {
                // addCategory уже создал brand/key и brand/key/img через ensureCategoryDir
                $root = realpath(__DIR__ . '/..');
                $indexFile = $root . '/' . $bid . '/' . $key . '/index.php';
                if (!file_exists($indexFile)) {
                    $tpl = "<?php\n";
                    $tpl .= "\$page_title = '" . addslashes($label) . " | GROSSEN GROUP';\n";
                    $tpl .= "\$page_description = '" . addslashes($label) . "';\n";
                    $tpl .= "\$current_page = 'catalog';\n";
                    $tpl .= "\$base_path = '../../';\n";
                    $tpl .= "require __DIR__ . '/../../header.php';\n";
                    $tpl .= "?>\n";
                    $tpl .= "<section class=\"page-section\">\n";
                    $tpl .= "  <div class=\"container\">\n";
                    $tpl .= "    <h1>" . htmlspecialchars($label) . "</h1>\n";
                    $tpl .= "    <p>Раздел в разработке.</p>\n";
                    $tpl .= "  </div>\n";
                    $tpl .= "</section>\n";
                    $tpl .= "<?php require __DIR__ . '/../../footer.php'; ?>\n";
                    file_put_contents($indexFile, $tpl);
                }
                $message = "Категория '{$label}' добавлена, папка и index.php созданы";
            } else { $message='Ошибка: ключ занят или бренд не найден'; $msgType='error'; }
        }
    }
    if ($pa === 'update_category') {
        $message = $dm->updateCategory($_POST['brand_id'], $_POST['key'], trim($_POST['label']), trim($_POST['href']))
            ? 'Категория обновлена' : 'Ошибка обновления';
        if ($message !== 'Категория обновлена') $msgType='error';
    }
    if ($pa === 'delete_category') {
        $bid = $_POST['brand_id'] ?? '';
        $key = $_POST['key'] ?? '';
        if ($dm->deleteCategory($bid, $key)) {
            $root = realpath(__DIR__ . '/..');
            $dir = $root . '/' . $bid . '/' . $key;
            if (is_dir($dir)) {
                $it = new RecursiveIteratorIterator(
                    new RecursiveDirectoryIterator($dir, RecursiveDirectoryIterator::SKIP_DOTS),
                    RecursiveIteratorIterator::CHILD_FIRST
                );
                foreach ($it as $f) {
                    if ($f->isDir()) rmdir($f->getPathname()); else unlink($f->getPathname());
                }
                rmdir($dir);
            }
            $message = 'Категория удалена, папка удалена';
        } else { $message='Ошибка удаления'; $msgType='error'; }
    }

    /* --- ИЗОБРАЖЕНИЯ (PRG-редирект) --- */
    if ($pa === 'upload_images') {
        $bid = $_POST['brand_id'] ?? '';
        $key = $_POST['key'] ?? '';
        $res = $dm->uploadCategoryImages($bid, $key, isset($_FILES['images']) ? $_FILES['images'] : array());
        $msg = "Загружено: {$res['added']}"; $type = 'success';
        if (!empty($res['errors'])) { $msg .= ' | Ошибки: ' . implode(', ', $res['errors']); $type = 'error'; }
        header('Location: ' . $_SERVER['PHP_SELF'] . '?action=edit_category&brand=' . urlencode($bid) . '&key=' . urlencode($key) . '&notice=' . urlencode($msg) . '&ntype=' . $type);
        exit;
    }
    if ($pa === 'delete_image') {
        $bid = $_POST['brand_id'] ?? '';
        $key = $_POST['key'] ?? '';
        $ok = $dm->deleteCategoryImage($bid, $key, $_POST['file'] ?? '');
        $msg = $ok ? 'Изображение удалено' : 'Ошибка удаления';
        header('Location: ' . $_SERVER['PHP_SELF'] . '?action=edit_category&brand=' . urlencode($bid) . '&key=' . urlencode($key) . '&notice=' . urlencode($msg) . '&ntype=' . ($ok ? 'success' : 'error'));
        exit;
    }
    if ($pa === 'save_gallery') {
        $bid = $_POST['brand_id'] ?? '';
        $key = $_POST['key'] ?? '';
        $w = (int)($_POST['width'] ?? 0);
        $h = (int)($_POST['height'] ?? 0);
        $fit = in_array($_POST['fit'] ?? '', array('contain','cover','fill'), true) ? $_POST['fit'] : 'contain';
        $ok = $dm->setGallerySettings($bid, $key, array('width' => $w ?: null, 'height' => $h ?: null, 'fit' => $fit));
        $msg = $ok ? 'Параметры галереи сохранены' : 'Ошибка сохранения';
        header('Location: ' . $_SERVER['PHP_SELF'] . '?action=edit_category&brand=' . urlencode($bid) . '&key=' . urlencode($key) . '&notice=' . urlencode($msg) . '&ntype=' . ($ok ? 'success' : 'error'));
        exit;
    }
        /* --- DOC-HUB --- */
    if ($pa === 'add_dochub_cat') {
        $id = strtolower(preg_replace('/[^a-zA-Z0-9_\-]/', '-', trim($_POST['id'])));
        $title = trim($_POST['title']);
        if ($id === '' || $title === '') { $message = 'Заполните id и название'; $msgType = 'error'; }
        elseif ($dochub->getCategory($id)) { $message = 'Раздел с таким id уже есть'; $msgType = 'error'; }
        else { $message = $dochub->addCategory($id, $title) ? 'Раздел добавлен' : 'Ошибка'; if ($message !== 'Раздел добавлен') $msgType = 'error'; }
    }
    if ($pa === 'update_dochub_cat') {
        $message = $dochub->updateCategory($_POST['id'], trim($_POST['title'])) ? 'Раздел обновлён' : 'Ошибка';
        if ($message !== 'Раздел обновлён') $msgType = 'error';
    }
    if ($pa === 'delete_dochub_cat') {
        $message = $dochub->deleteCategory($_POST['id']) ? 'Раздел удалён (файлы на диске остались)' : 'Ошибка';
        if ($message !== 'Раздел удалён (файлы на диске остались)') $msgType = 'error';
    }
    if ($pa === 'move_dochub_cat') {
        $message = $dochub->moveCategory($_POST['id'], (int)$_POST['dir']) ? 'Порядок изменён' : 'Ошибка';
        if ($message !== 'Порядок изменён') $msgType = 'error';
    }
    if ($pa === 'upload_doc') {
        $res = $dochub->uploadDoc($_POST['cat_id'], trim($_POST['name']), isset($_FILES['doc']) ? $_FILES['doc'] : array());
        if ($res['ok']) { $message = "Документ добавлен: {$res['file']}"; }
        else { $message = 'Ошибка: ' . $res['error']; $msgType = 'error'; }
    }
    if ($pa === 'delete_doc') {
        $message = $dochub->deleteDoc($_POST['cat_id'], $_POST['file']) ? 'Документ удалён' : 'Ошибка';
        if ($message !== 'Документ удалён') $msgType = 'error';
    }
        /* --- ПРОДУКЦИЯ: СПРАВОЧНИКИ --- */
    if ($pa === 'add_application') {
        $id = strtolower(preg_replace('/[^a-zA-Z0-9_\-]/', '-', trim($_POST['id'])));
        $label = trim($_POST['label']);
        if ($id === '' || $label === '') { $message = 'Заполните поля'; $msgType = 'error'; }
        elseif ($pm->getApplication($id)) { $message = 'Применение уже существует'; $msgType = 'error'; }
        else { $message = $pm->addApplication($id, $label) ? 'Применение добавлено' : 'Ошибка'; if ($message !== 'Применение добавлено') $msgType = 'error'; }
    }
    if ($pa === 'update_application') {
        $message = $pm->updateApplication($_POST['id'], trim($_POST['label'])) ? 'Применение обновлено' : 'Ошибка';
        if ($message !== 'Применение обновлено') $msgType = 'error';
    }
    if ($pa === 'delete_application') {
        $message = $pm->deleteApplication($_POST['id']) ? 'Применение удалено' : 'Ошибка';
        if ($message !== 'Применение удалено') $msgType = 'error';
    }
    if ($pa === 'add_equipment_type') {
        $id = strtolower(preg_replace('/[^a-zA-Z0-9_\-]/', '-', trim($_POST['id'])));
        $label = trim($_POST['label']);
        $catId = isset($_POST['cat_id']) ? (int)$_POST['cat_id'] : null;
        if ($id === '' || $label === '') { $message = 'Заполните поля'; $msgType = 'error'; }
        elseif ($pm->getEquipmentType($id)) { $message = 'Тип уже существует'; $msgType = 'error'; }
        else { $message = $pm->addEquipmentType($id, $label, $catId) ? 'Тип добавлен' : 'Ошибка'; if ($message !== 'Тип добавлен') $msgType = 'error'; }
    }
    if ($pa === 'update_equipment_type') {
        $catId = isset($_POST['cat_id']) ? (int)$_POST['cat_id'] : null;
        $message = $pm->updateEquipmentType($_POST['id'], trim($_POST['label']), $catId) ? 'Тип обновлён' : 'Ошибка';
        if ($message !== 'Тип обновлён') $msgType = 'error';
    }
    if ($pa === 'delete_equipment_type') {
        $message = $pm->deleteEquipmentType($_POST['id']) ? 'Тип удалён' : 'Ошибка';
        if ($message !== 'Тип удалён') $msgType = 'error';
    }

    /* --- ПРОДУКЦИЯ: СЕРИИ --- */
    if ($pa === 'add_series') {
        $id = strtolower(preg_replace('/[^a-zA-Z0-9_\-]/', '-', trim($_POST['id'])));
        $data = array(
            'id' => $id,
            'code' => trim($_POST['code']),
            'name' => trim($_POST['name']),
            'brand_id' => trim($_POST['brand_id']),
            'category_key' => trim($_POST['category_key']),
            'equipment_type' => trim($_POST['equipment_type']),
            'applications' => isset($_POST['applications']) ? $_POST['applications'] : array(),
            'in_stock' => isset($_POST['in_stock']),
            'flow_max' => $_POST['flow_max'] ?? '',
            'flow_label' => trim($_POST['flow_label']),
            'head_max' => $_POST['head_max'] ?? '',
            'head_label' => trim($_POST['head_label']),
            'analog' => trim($_POST['analog']),
            'page_url' => trim($_POST['page_url']),
        );
        if ($id === '' || $data['code'] === '' || $data['name'] === '') { $message = 'Заполните ID, код и название'; $msgType = 'error'; }
        elseif ($pm->getSeriesById($id)) { $message = 'Серия уже существует'; $msgType = 'error'; }
        else { $message = $pm->addSeries($data) ? 'Серия добавлена' : 'Ошибка'; if ($message !== 'Серия добавлена') $msgType = 'error'; }
    }
    if ($pa === 'update_series') {
        $id = $_POST['id'] ?? '';
        $data = array(
            'code' => trim($_POST['code']),
            'name' => trim($_POST['name']),
            'brand_id' => trim($_POST['brand_id']),
            'category_key' => trim($_POST['category_key']),
            'equipment_type' => trim($_POST['equipment_type']),
            'applications' => isset($_POST['applications']) ? $_POST['applications'] : array(),
            'in_stock' => isset($_POST['in_stock']),
            'flow_max' => $_POST['flow_max'] ?? '',
            'flow_label' => trim($_POST['flow_label']),
            'head_max' => $_POST['head_max'] ?? '',
            'head_label' => trim($_POST['head_label']),
            'analog' => trim($_POST['analog']),
            'page_url' => trim($_POST['page_url']),
        );
        $message = $pm->updateSeries($id, $data) ? 'Серия обновлена' : 'Ошибка';
        if ($message !== 'Серия обновлена') $msgType = 'error';
    }
    if ($pa === 'delete_series') {
        $message = $pm->deleteSeries($_POST['id']) ? 'Серия удалена' : 'Ошибка';
        if ($message !== 'Серия удалена') $msgType = 'error';
    }

        /* --- СТРАНИЦЫ --- */
    if ($pa === 'add_page') {
        $id = strtolower(preg_replace('/[^a-zA-Z0-9_\-]/', '-', trim($_POST['id'])));
        $title = trim($_POST['title']);
        $description = trim($_POST['description']);
        $path = trim($_POST['path']);
        $templateId = trim($_POST['template_id']);
        $currentPage = trim($_POST['current_page']);
        $brandId = trim($_POST['brand_id']) ?: null;
        $categoryKey = trim($_POST['category_key']) ?: null;

        if ($id === '' || $title === '' || $path === '') {
            $message = 'Заполните ID, название и путь';
            $msgType = 'error';
        } elseif ($dm->getPage($id)) {
            $message = "Страница с ID '{$id}' уже существует";
            $msgType = 'error';
        } else {
            $data = array(
                'id' => $id,
                'title' => $title,
                'description' => $description,
                'path' => $path,
                'template_id' => $templateId,
                'current_page' => $currentPage,
                'brand_id' => $brandId,
                'category_key' => $categoryKey,
            );
            if ($dm->addPage($data)) {
                // Генерируем PHP-файл
                $root = realpath(__DIR__ . '/..');
                $filePath = $root . '/' . $path;
                $dir = dirname($filePath);
                if (!is_dir($dir)) @mkdir($dir, 0755, true);
                
                if (!file_exists($filePath)) {
                    $phpContent = generatePageFile($title, $description, $currentPage, $path);
                    file_put_contents($filePath, $phpContent);
                }
                $message = "Страница '{$title}' создана, файл сгенерирован";
            } else {
                $message = 'Ошибка сохранения';
                $msgType = 'error';
            }
        }
    }

    if ($pa === 'update_page') {
        $id = $_POST['id'] ?? '';
        $data = array(
            'title' => trim($_POST['title']),
            'description' => trim($_POST['description']),
            'path' => trim($_POST['path']),
            'template_id' => trim($_POST['template_id']),
            'current_page' => trim($_POST['current_page']),
            'brand_id' => trim($_POST['brand_id']) ?: null,
            'category_key' => trim($_POST['category_key']) ?: null,
        );
        if ($dm->updatePage($id, $data)) {
            // Обновляем PHP-файл
            $root = realpath(__DIR__ . '/..');
            $filePath = $root . '/' . $data['path'];
            if (file_exists($filePath)) {
                $phpContent = generatePageFile($data['title'], $data['description'], $data['current_page'], $data['path']);
                file_put_contents($filePath, $phpContent);
            }
            $message = 'Страница обновлена';
        } else {
            $message = 'Ошибка обновления';
            $msgType = 'error';
        }
    }

    if ($pa === 'delete_page') {
        $id = $_POST['id'] ?? '';
        $page = $dm->getPage($id);
        if ($dm->deletePage($id)) {
            // Удаляем файл
            if ($page && isset($page['path'])) {
                $root = realpath(__DIR__ . '/..');
                $filePath = $root . '/' . $page['path'];
                if (file_exists($filePath)) @unlink($filePath);
            }
            $message = 'Страница удалена';
        } else {
            $message = 'Ошибка удаления';
            $msgType = 'error';
        }
    }
        /* --- НАСТРОЙКИ --- */
    if ($pa === 'update_settings') {
    $settings = $dm->getSettings();
    
    // Если settings.json пустой — инициализируем значениями по умолчанию
    if (empty($settings)) {
        $settings = array(
            'site_name' => 'Grossen Group',
            'site_tagline' => 'Официальный дилер VANDJORD, VAG, АДЛ',
            'default_title' => 'GROSSEN — Официальный партнёр VANDJORD | Насосное оборудование',
            'default_description' => 'Поставка насосного оборудования Vandjord, VAG, АДЛ. Проектирование, монтаж, сервис.',
            'phone_main' => '8 (495) 580-95-89',
            'phone_service' => '8 (342) 214-21-14',
            'phone_mobile' => '8 915 260-35-19',
            'email_main' => 'info@grossen.ru',
            'email_moscow' => 'moscow@grossen.ru',
            'email_service' => 'service@grossen.ru',
            'email_logistics' => 'ermakov@grossen.ru',
            'email_service_center' => 'kkuzvacheva@grossen.ru',
            'telegram' => '@A_leksey27',
            'address_moscow' => 'г. Москва, ул. Флотская, 5Б, оф. 203',
            'address_perm' => 'г. Пермь, ул. Дзержинского, 47',
            'work_hours' => 'Пн-Пт 09:00 — 18:00',
            'catalog_pdf_url' => ''
        );
    }
    
    // Обновляем значения из формы
    $textKeys = array_keys($settings);
    foreach ($textKeys as $k) {
        if (isset($_POST[$k])) $settings[$k] = trim($_POST[$k]);
    }
    
    $message = $dm->updateSettings($settings) ? 'Настройки сохранены' : 'Ошибка сохранения';
    if ($message !== 'Настройки сохранены') $msgType = 'error';
}
}

/* ---------- данные для шапки ---------- */
$brands    = $dm->getBrands();
$templates = $dm->getTemplates();
$pages     = $dm->getPages();
$totalCats = 0; $activeBrands = 0;
foreach ($brands as $b) {
    $totalCats += count($b['categories'] ?? []);
    if (!empty($b['ready'])) $activeBrands++;
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Админ-панель Grossen Group</title>
<style>
*{margin:0;padding:0;box-sizing:border-box}
body{font-family:-apple-system,BlinkMacSystemFont,'Segoe UI',sans-serif;background:#f5f5f5}
.admin-header{background:#004F9E;color:#fff;padding:20px}
.admin-header h1{font-size:24px}
.admin-nav{background:#fff;border-bottom:1px solid #e5e5e5;padding:0 20px}
.admin-nav a{display:inline-block;padding:15px 20px;text-decoration:none;color:#333;border-bottom:3px solid transparent}
.admin-nav a:hover,.admin-nav a.active{color:#004F9E;border-bottom-color:#004F9E}
.admin-content{max-width:1200px;margin:30px auto;padding:0 20px}
.message{padding:15px;border-radius:4px;margin-bottom:20px}
.message.success{background:#d4edda;color:#155724}
.message.error{background:#f8d7da;color:#721c24}
.card{background:#fff;padding:24px;border-radius:8px;box-shadow:0 2px 4px rgba(0,0,0,.1);margin-bottom:20px}
.card h2{margin-bottom:20px;color:#004F9E}
.card h3{margin-bottom:16px;color:#333}
.form-group{margin-bottom:16px}
.form-group label{display:block;margin-bottom:6px;font-weight:600;color:#333}
.form-group input,.form-group select,.form-group textarea{width:100%;padding:10px;border:1px solid #ddd;border-radius:4px;font-size:14px}
.hint{font-size:12px;color:#888;margin-top:4px}
.btn{padding:10px 20px;border:none;border-radius:4px;cursor:pointer;font-size:14px;font-weight:600;text-decoration:none;display:inline-block}
.btn-primary{background:#004F9E;color:#fff}
.btn-secondary{background:#6c757d;color:#fff}
.btn-danger{background:#dc3545;color:#fff}
table{width:100%;border-collapse:collapse}
th,td{padding:10px 12px;text-align:left;border-bottom:1px solid #e5e5e5;vertical-align:middle}
th{background:#f8f9fa;font-weight:600}
.badge{display:inline-block;padding:4px 8px;border-radius:4px;font-size:12px;font-weight:600}
.badge-success{background:#d4edda;color:#155724}
.badge-warning{background:#fff3cd;color:#856404}
.breadcrumb{margin-bottom:16px}
.breadcrumb a{color:#004F9E;text-decoration:none}
code{font-family:ui-monospace,monospace;font-size:13px}
/* ---------- компактные иконки-кнопки ---------- */
.icon-btn{
    display:inline-flex;align-items:center;justify-content:center;
    width:30px;height:30px;border-radius:6px;border:none;cursor:pointer;
    background:#eef2f6;color:#4a5560;transition:all .15s ease;text-decoration:none;
}
.icon-btn svg{width:16px;height:16px}
.icon-btn:hover{transform:translateY(-1px)}
.icon-btn--cat{background:#e6f0fb;color:#004F9E}
.icon-btn--cat:hover{background:#004F9E;color:#fff}
.icon-btn--edit{background:#eef2f6;color:#4a5560}
.icon-btn--edit:hover{background:#4a5560;color:#fff}
.icon-btn--img{background:#e8f7ee;color:#1e8a4c}
.icon-btn--img:hover{background:#1e8a4c;color:#fff}
.icon-btn--del{background:#fdecea;color:#dc3545}
.icon-btn--del:hover{background:#dc3545;color:#fff}
.actions-icons{display:flex;gap:6px;align-items:center;justify-content:flex-end}
.actions-icons form{display:inline}
</style>
</head>
<body>
<div class="admin-header"><h1>Админ-панель Grossen Group</h1></div>
<nav class="admin-nav">
<a href="?action=dashboard" class="<?= $action==='dashboard'?'active':'' ?>">Дашборд</a>
<a href="?action=brands" class="<?= in_array($action,['brands','brand','edit_brand','edit_category'])?'active':'' ?>">Бренды</a>
<a href="?action=products" class="<?= in_array($action,['products','edit_series','edit_applications','edit_equipment_types'])?'active':'' ?>">Продукция</a>
<a href="?action=templates" class="<?= $action==='templates'?'active':'' ?>">Шаблоны</a>
<a href="?action=pages" class="<?= $action==='pages'?'active':'' ?>">Страницы</a>
<a href="?action=dochub" class="<?= $action==='dochub'?'active':'' ?>">Док-хаб</a>
<a href="?action=settings" class="<?= $action==='settings'?'active':'' ?>">Настройки сайта</a>
</nav>
<div class="admin-content">
<?php if ($message): ?><div class="message <?= $msgType ?>"><?= htmlspecialchars($message) ?></div><?php endif; ?>

<?php
#======== Роутинг ============#
$view = [
    'dashboard'=>'dashboard','brands'=>'brands','brand'=>'brand',
    'edit_brand'=>'edit_brand','edit_category'=>'edit_category',
    'templates'=>'templates','pages'=>'pages','edit_page'=>'edit_page', 'dochub'=>'dochub', 'settings'=>'settings',
    'products'=>'products','edit_series'=>'edit_series',
    'edit_applications'=>'edit_applications','edit_equipment_types'=>'edit_equipment_types'
][$action] ?? 'dashboard';

$file = __DIR__ . '/actions/' . $view . '.php';
if (file_exists($file)) { require $file; }
else { echo "<div class='card'><h2>Раздел '{$view}' не найден</h2><p>Файл admin/actions/{$view}.php отсутствует.</p></div>"; }


/**
 * Генерирует содержимое PHP-файла страницы
 */
function generatePageFile($title, $description, $currentPage, $path, $seriesData = null) {
    $depth = substr_count($path, '/');
    $prefix = str_repeat('../', $depth);
    
    $php = "<?php\n";
    $php .= "\$page_title = '" . addslashes($title) . "';\n";
    $php .= "\$page_description = '" . addslashes($description) . "';\n";
    $php .= "\$current_page = '{$currentPage}';\n";
    $php .= "\$base_path = '{$prefix}';\n";
    $php .= "require __DIR__ . '/{$prefix}header.php';\n";
    $php .= "?>\n\n";
    
    if ($seriesData) {
        // Если есть данные серии — используем шаблон
        $php .= "<!-- Автогенерировано из шаблона series-card.php -->\n";
        $php .= "<p>Страница создана. Контент будет добавлен вручную.</p>\n";
    } else {
        $php .= "<section class=\"page-section\">\n";
        $php .= "  <div class=\"container\">\n";
        $php .= "    <h1>" . htmlspecialchars($title) . "</h1>\n";
        $php .= "    <p class=\"lead\">" . htmlspecialchars($description) . "</p>\n";
        $php .= "    <p>Раздел в разработке.</p>\n";
        $php .= "  </div>\n";
        $php .= "</section>\n";
    }
    
    $php .= "\n<?php require __DIR__ . '/{$prefix}footer.php'; ?>\n";
    
    return $php;
}
?>
</div>
</body>
</html>
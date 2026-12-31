<?php
$brandId = $_GET['brand'] ?? '';
$key     = $_GET['key'] ?? '';
$brand   = $dm->getBrand($brandId);
$cat     = null;
foreach ($dm->getCategories($brandId) as $c) { if ($c['key'] === $key) { $cat = $c; break; } }

$notice = $_GET['notice'] ?? '';
$noticeType = $_GET['ntype'] ?? 'success';

// Безопасный вызов: если метода нет — пустой массив
$images = array();
$gallery = array('width' => null, 'height' => null, 'fit' => 'contain');
if ($brand && $cat) {
    if (method_exists($dm, 'listCategoryImages')) {
        $images = $dm->listCategoryImages($brandId, $key);
    }
    if (method_exists($dm, 'getGallerySettings')) {
        $gs = $dm->getGallerySettings($brandId, $key);
        if ($gs) $gallery = $gs;
    }
}
$fit     = $gallery['fit'] ?? 'contain';
$gWidth  = $gallery['width'] ?? '';
$gHeight = $gallery['height'] ?? '';
?>
<div class="breadcrumb">
    <a href="?action=brands">← Бренды</a> /
    <a href="?action=brand&id=<?= urlencode($brandId) ?>"><?= htmlspecialchars($brand ? $brand['label'] : $brandId) ?></a>
</div>

<?php if (!$brand || !$cat): ?>
    <div class="card"><p>Категория не найдена</p></div>
<?php else: ?>

<?php if ($notice): ?>
    <div class="message <?= $noticeType ?>"><?= htmlspecialchars($notice) ?></div>
<?php endif; ?>

<!-- ===== Параметры категории ===== -->
<div class="card">
    <h2>Категория: <?= htmlspecialchars($cat['label']) ?></h2>
    <form method="POST">
        <input type="hidden" name="action" value="update_category">
        <input type="hidden" name="brand_id" value="<?= htmlspecialchars($brandId) ?>">
        <input type="hidden" name="key" value="<?= htmlspecialchars($key) ?>">
        <div style="display:grid;grid-template-columns:1fr 2fr;gap:16px">
            <div class="form-group">
                <label>Ключ</label>
                <input type="text" value="<?= htmlspecialchars($key) ?>" disabled>
            </div>
            <div class="form-group">
                <label>Название</label>
                <input type="text" name="label" value="<?= htmlspecialchars($cat['label']) ?>" required>
            </div>
        </div>
        <div class="form-group">
            <label>href</label>
            <input type="text" name="href" value="<?= htmlspecialchars($cat['href'] ?: '') ?>">
        </div>
        <button type="submit" class="btn btn-primary">Сохранить параметры</button>
    </form>
</div>

<!-- ===== Управление изображениями ===== -->
<div class="card" id="category-gallery">
    <h2>Изображения категории</h2>
    <p class="hint" style="margin-bottom:16px">
        Папка: <code><?= htmlspecialchars($brandId) ?>/<?= htmlspecialchars($key) ?>/img/</code> —
        подтягивается в карусель мега-меню автоматически.<br>
        Допустимые форматы: <strong>webp, jpg, jpeg, png</strong>.
    </p>

    <!-- Загрузка -->
    <form method="POST" enctype="multipart/form-data" style="margin-bottom:20px">
        <input type="hidden" name="action" value="upload_images">
        <input type="hidden" name="brand_id" value="<?= htmlspecialchars($brandId) ?>">
        <input type="hidden" name="key" value="<?= htmlspecialchars($key) ?>">
        <div class="form-group">
            <label>Выберите файлы</label>
            <input type="file" name="images[]" multiple accept=".webp,.jpg,.jpeg,.png">
        </div>
        <button type="submit" class="btn btn-primary">Загрузить</button>
    </form>

    <!-- Сетка превью -->
    <?php if (empty($images)): ?>
        <p style="color:#888">Изображений пока нет.</p>
    <?php else: ?>
        <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(170px,1fr));gap:16px">
            <?php foreach ($images as $img):
                $rel = '../' . $brandId . '/' . $key . '/img/' . $img['name']; ?>
            <div style="border:1px solid #e5e5e5;border-radius:8px;overflow:hidden;background:#fafafa">
                <div style="height:130px;display:flex;align-items:center;justify-content:center;background:#fff;padding:8px">
                    <img src="<?= htmlspecialchars($rel) ?>" alt="<?= htmlspecialchars($img['name']) ?>"
                         style="max-width:100%;max-height:100%;object-fit:<?= htmlspecialchars($fit) ?>">
                </div>
                <div style="padding:10px">
                    <div style="font-size:12px;font-weight:600;word-break:break-all"><?= htmlspecialchars($img['name']) ?></div>
                    <div style="font-size:11px;color:#888;margin:4px 0 8px"><?= round($img['size'] / 1024, 1) ?> КБ</div>
                    <form method="POST" onsubmit="return confirm('Удалить изображение?')">
                        <input type="hidden" name="action" value="delete_image">
                        <input type="hidden" name="brand_id" value="<?= htmlspecialchars($brandId) ?>">
                        <input type="hidden" name="key" value="<?= htmlspecialchars($key) ?>">
                        <input type="hidden" name="file" value="<?= htmlspecialchars($img['name']) ?>">
                        <button type="submit" class="btn btn-danger" style="padding:6px 12px;font-size:12px">Удалить</button>
                    </form>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>

<!-- ===== Задел: единые параметры галереи ===== -->
<div class="card">
    <h3>Параметры отображения в карусели <span class="badge badge-warning">задел</span></h3>
    <p class="hint" style="margin-bottom:14px">
        Сохраняется в <code>config.json</code>. Реальный ресайз через GD подключим следующим шагом —
        сейчас только фиксация требований.
    </p>
    <form method="POST">
        <input type="hidden" name="action" value="save_gallery">
        <input type="hidden" name="brand_id" value="<?= htmlspecialchars($brandId) ?>">
        <input type="hidden" name="key" value="<?= htmlspecialchars($key) ?>">
        <div style="display:grid;grid-template-columns:repeat(3,1fr);gap:16px">
            <div class="form-group">
                <label>Ширина, px</label>
                <input type="number" name="width" min="0" value="<?= htmlspecialchars($gWidth) ?>">
            </div>
            <div class="form-group">
                <label>Высота, px</label>
                <input type="number" name="height" min="0" value="<?= htmlspecialchars($gHeight) ?>">
            </div>
            <div class="form-group">
                <label>Заполнение (fit)</label>
                <select name="fit">
                    <option value="contain" <?= $fit === 'contain' ? 'selected' : '' ?>>contain</option>
                    <option value="cover"   <?= $fit === 'cover'   ? 'selected' : '' ?>>cover</option>
                    <option value="fill"    <?= $fit === 'fill'    ? 'selected' : '' ?>>fill</option>
                </select>
            </div>
        </div>
        <button type="submit" class="btn btn-primary">Сохранить параметры</button>
    </form>
</div>

<?php endif; ?>
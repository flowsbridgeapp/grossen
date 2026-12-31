<?php
$seriesId = $_GET['id'] ?? '';
$series = $pm->getSeriesById($seriesId);
$apps = $pm->getApplications();
$types = $pm->getEquipmentTypes();
$brands = $dm->getBrands();
?>
<div class="breadcrumb">
    <a href="?action=products">← Продукция</a>
</div>

<?php if (!$series): ?>
<div class="card"><p>Серия не найдена</p></div>
<?php else: ?>
<div class="card">
<h2>Серия: <?= htmlspecialchars($series['code']) ?></h2>
<form method="POST">
<input type="hidden" name="action" value="update_series">
<input type="hidden" name="id" value="<?= htmlspecialchars($series['id']) ?>">

<div style="display:grid;grid-template-columns:1fr 1fr 1fr;gap:16px">
    <div class="form-group">
        <label>ID</label>
        <input type="text" value="<?= htmlspecialchars($series['id']) ?>" disabled>
    </div>
    <div class="form-group">
        <label>Код (артикул)</label>
        <input type="text" name="code" value="<?= htmlspecialchars($series['code']) ?>" required>
    </div>
    <div class="form-group">
        <label>Название</label>
        <input type="text" name="name" value="<?= htmlspecialchars($series['name']) ?>" required>
    </div>
</div>

<div style="display:grid;grid-template-columns:1fr 1fr 1fr;gap:16px">
    <div class="form-group">
        <label>Бренд</label>
        <select name="brand_id">
            <?php foreach ($brands as $b): ?>
            <option value="<?= htmlspecialchars($b['id']) ?>" <?= $b['id']===$series['brand_id']?'selected':'' ?>><?= htmlspecialchars($b['label']) ?></option>
            <?php endforeach; ?>
        </select>
    </div>
    <div class="form-group">
        <label>Категория (связь со страницей)</label>
        <select name="category_key">
            <option value="">— не привязана —</option>
            <?php foreach ($brands as $b): foreach ($b['categories'] ?? [] as $c): ?>
            <option value="<?= htmlspecialchars($c['key']) ?>" <?= $c['key']===$series['category_key']?'selected':'' ?>><?= htmlspecialchars($b['label']) ?> → <?= htmlspecialchars($c['label']) ?></option>
            <?php endforeach; endforeach; ?>
        </select>
        <div class="hint">Серия будет выводиться на странице этой категории</div>
    </div>
    <div class="form-group">
        <label>Тип оборудования</label>
        <select name="equipment_type">
            <?php foreach ($types as $t): ?>
            <option value="<?= htmlspecialchars($t['id']) ?>" <?= $t['id']===$series['equipment_type']?'selected':'' ?>><?= htmlspecialchars($t['label']) ?></option>
            <?php endforeach; ?>
        </select>
    </div>
</div>

<div class="form-group">
    <label>Применение (несколько)</label>
    <div style="display:grid;grid-template-columns:repeat(3,1fr);gap:8px;padding:10px;border:1px solid #e5e5e5;border-radius:4px;background:#fafafa">
        <?php foreach ($apps as $a): ?>
        <label style="font-weight:400;display:flex;align-items:center;gap:6px">
            <input type="checkbox" name="applications[]" value="<?= htmlspecialchars($a['id']) ?>" <?= in_array($a['id'], $series['applications'] ?? array()) ? 'checked' : '' ?>>
            <?= htmlspecialchars($a['label']) ?>
        </label>
        <?php endforeach; ?>
    </div>
</div>

<div style="display:grid;grid-template-columns:1fr 1fr 1fr 1fr;gap:16px">
    <div class="form-group">
        <label>Расход max, м³/ч</label>
        <input type="number" step="0.1" name="flow_max" value="<?= $series['flow_max'] !== null ? htmlspecialchars($series['flow_max']) : '' ?>">
    </div>
    <div class="form-group">
        <label>Расход (текст)</label>
        <input type="text" name="flow_label" value="<?= htmlspecialchars($series['flow_label']) ?>">
    </div>
    <div class="form-group">
        <label>Напор max, м</label>
        <input type="number" step="0.1" name="head_max" value="<?= $series['head_max'] !== null ? htmlspecialchars($series['head_max']) : '' ?>">
    </div>
    <div class="form-group">
        <label>Напор (текст)</label>
        <input type="text" name="head_label" value="<?= htmlspecialchars($series['head_label']) ?>">
    </div>
</div>

<div style="display:grid;grid-template-columns:1fr 1fr;gap:16px">
    <div class="form-group">
        <label>Аналог</label>
        <input type="text" name="analog" value="<?= htmlspecialchars($series['analog']) ?>">
    </div>
    <div class="form-group">
        <label>URL страницы</label>
        <input type="text" name="page_url" value="<?= htmlspecialchars($series['page_url']) ?>" placeholder="vandjord/nasosy-crv-crv-n/">
    </div>
</div>

<div class="form-group">
    <label><input type="checkbox" name="in_stock" <?= !empty($series['in_stock'])?'checked':'' ?>> На складе</label>
</div>

<button type="submit" class="btn btn-primary">Сохранить</button>
<a class="btn btn-secondary" href="?action=products">Отмена</a>
</form>
</div>
<?php endif; ?>
<?php if ($action === 'products'):
$series = $pm->getSeries();
$apps = $pm->getApplications();
$types = $pm->getEquipmentTypes();
$brands = $dm->getBrands();

// Фильтры
$filterType = $_GET['type'] ?? '';
$filterApp = $_GET['app'] ?? '';
$filterBrand = $_GET['brand'] ?? '';
$filterStock = isset($_GET['stock']) ? (bool)$_GET['stock'] : null;

$filtered = $pm->searchSeries(array(
    'equipment_type' => $filterType,
    'applications' => $filterApp ? array($filterApp) : array(),
    'brand_id' => $filterBrand,
    'in_stock' => $filterStock,
));
?>
<div class="card">
<h2>Продукция</h2>
<p class="hint" style="margin-bottom:20px">
Управление каталогом серий оборудования. Всего: <strong><?= count($series) ?></strong> серий, на складе: <strong><?= $pm->countInStock() ?></strong>.
</p>

<!-- Фильтры -->
<form method="GET" style="display:flex;gap:10px;flex-wrap:wrap;margin-bottom:20px">
<input type="hidden" name="action" value="products">
<select name="type" style="padding:8px;border:1px solid #ddd;border-radius:4px">
    <option value="">Все типы</option>
    <?php foreach ($types as $t): ?>
    <option value="<?= htmlspecialchars($t['id']) ?>" <?= $filterType===$t['id']?'selected':'' ?>><?= htmlspecialchars($t['label']) ?></option>
    <?php endforeach; ?>
</select>
<select name="app" style="padding:8px;border:1px solid #ddd;border-radius:4px">
    <option value="">Все применения</option>
    <?php foreach ($apps as $a): ?>
    <option value="<?= htmlspecialchars($a['id']) ?>" <?= $filterApp===$a['id']?'selected':'' ?>><?= htmlspecialchars($a['label']) ?></option>
    <?php endforeach; ?>
</select>
<select name="brand" style="padding:8px;border:1px solid #ddd;border-radius:4px">
    <option value="">Все бренды</option>
    <?php foreach ($brands as $b): ?>
    <option value="<?= htmlspecialchars($b['id']) ?>" <?= $filterBrand===$b['id']?'selected':'' ?>><?= htmlspecialchars($b['label']) ?></option>
    <?php endforeach; ?>
</select>
<select name="stock" style="padding:8px;border:1px solid #ddd;border-radius:4px">
    <option value="">Любой статус</option>
    <option value="1" <?= $filterStock===true?'selected':'' ?>>На складе</option>
    <option value="0" <?= $filterStock===false?'selected':'' ?>>Нет в наличии</option>
</select>
<button type="submit" class="btn btn-secondary">Фильтр</button>
<a href="?action=products" class="btn btn-secondary">Сброс</a>
</form>

<!-- Таблица серий -->
<table>
<thead>
<tr>
    <th>Код</th>
    <th>Название</th>
    <th>Бренд</th>
    <th>Тип</th>
    <th>Расход</th>
    <th>Напор</th>
    <th>Статус</th>
    <th style="text-align:right">Действия</th>
</tr>
</thead>
<tbody>
<?php if (empty($filtered)): ?>
<tr><td colspan="8">Серий не найдено</td></tr>
<?php else: foreach ($filtered as $s):
    $typeName = ''; foreach ($types as $t) { if ($t['id']===$s['equipment_type']) { $typeName=$t['label']; break; } }
    $brandName = ''; foreach ($brands as $b) { if ($b['id']===$s['brand_id']) { $brandName=$b['label']; break; } }
?>
<tr>
    <td><code><?= htmlspecialchars($s['code']) ?></code></td>
    <td><?= htmlspecialchars($s['name']) ?></td>
    <td><?= htmlspecialchars($brandName) ?></td>
    <td><span class="badge badge-muted" style="background:#eef2f6;color:#4a5560"><?= htmlspecialchars($typeName) ?></span></td>
    <td><?= htmlspecialchars($s['flow_label'] ?: '—') ?></td>
    <td><?= htmlspecialchars($s['head_label'] ?: '—') ?></td>
    <td><?php if(!empty($s['in_stock'])): ?><span class="badge badge-success">На складе</span><?php else: ?><span class="badge badge-warning">Нет</span><?php endif; ?></td>
    <td>
    <div class="actions-icons">
        <a class="icon-btn icon-btn--edit" title="Редактировать" href="?action=edit_series&id=<?= urlencode($s['id']) ?>">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 20h9"/><path d="M16.5 3.5a2.12 2.12 0 0 1 3 3L7 19l-4 1 1-4z"/></svg>
        </a>
        <form method="POST" onsubmit="return confirm('Удалить серию?')">
            <input type="hidden" name="action" value="delete_series">
            <input type="hidden" name="id" value="<?= htmlspecialchars($s['id']) ?>">
            <button type="submit" class="icon-btn icon-btn--del" title="Удалить">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 6h18"/><path d="M8 6V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/><path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"/></svg>
            </button>
        </form>
    </div>
    </td>
</tr>
<?php endforeach; endif; ?>
</tbody>
</table>
</div>

<!-- Быстрые действия -->
<div class="card">
<h3>Управление справочниками</h3>
<div style="display:flex;gap:10px;flex-wrap:wrap">
    <a class="btn btn-secondary" href="?action=edit_applications">Применение (<?= count($apps) ?>)</a>
    <a class="btn btn-secondary" href="?action=edit_equipment_types">Типы оборудования (<?= count($types) ?>)</a>
</div>
</div>

<!-- Добавление серии -->
<div class="card">
<h3>Добавить серию</h3>
<form method="POST">
<input type="hidden" name="action" value="add_series">
<div style="display:grid;grid-template-columns:1fr 1fr 1fr;gap:16px">
    <div class="form-group">
        <label>ID (латиница, дефис)</label>
        <input type="text" name="id" required placeholder="crv">
    </div>
    <div class="form-group">
        <label>Код (артикул)</label>
        <input type="text" name="code" required placeholder="CRV, CRV-N">
    </div>
    <div class="form-group">
        <label>Название</label>
        <input type="text" name="name" required placeholder="Вертикальные многоступенчатые насосы">
    </div>
</div>
<div style="display:grid;grid-template-columns:1fr 1fr 1fr;gap:16px">
    <div class="form-group">
        <label>Бренд</label>
        <select name="brand_id">
            <?php foreach ($brands as $b): ?>
            <option value="<?= htmlspecialchars($b['id']) ?>"><?= htmlspecialchars($b['label']) ?></option>
            <?php endforeach; ?>
        </select>
    </div>
    <div class="form-group">
        <label>Категория (ключ)</label>
        <select name="category_key">
            <option value="">—</option>
            <?php foreach ($brands as $b): foreach ($b['categories'] ?? [] as $c): ?>
            <option value="<?= htmlspecialchars($c['key']) ?>"><?= htmlspecialchars($b['label']) ?> → <?= htmlspecialchars($c['label']) ?></option>
            <?php endforeach; endforeach; ?>
        </select>
    </div>
    <div class="form-group">
        <label>Тип оборудования</label>
        <select name="equipment_type">
            <?php foreach ($types as $t): ?>
            <option value="<?= htmlspecialchars($t['id']) ?>"><?= htmlspecialchars($t['label']) ?></option>
            <?php endforeach; ?>
        </select>
    </div>
</div>
<div style="display:grid;grid-template-columns:1fr 1fr 1fr 1fr;gap:16px">
    <div class="form-group">
        <label>Расход max (м³/ч)</label>
        <input type="number" step="0.1" name="flow_max" placeholder="360">
    </div>
    <div class="form-group">
        <label>Расход (текст)</label>
        <input type="text" name="flow_label" placeholder="до 360 м³/ч">
    </div>
    <div class="form-group">
        <label>Напор max (м)</label>
        <input type="number" step="0.1" name="head_max" placeholder="330">
    </div>
    <div class="form-group">
        <label>Напор (текст)</label>
        <input type="text" name="head_label" placeholder="до 330 м">
    </div>
</div>
<div class="form-group">
    <label>Аналог</label>
    <input type="text" name="analog" placeholder="Аналог Grundfos CR">
</div>
<div class="form-group">
    <label>URL страницы</label>
    <input type="text" name="page_url" placeholder="vandjord/nasosy-crv-crv-n/">
</div>
<div class="form-group">
    <label><input type="checkbox" name="in_stock"> На складе</label>
</div>
<button type="submit" class="btn btn-primary">Добавить серию</button>
</form>
</div>
<?php endif; ?>
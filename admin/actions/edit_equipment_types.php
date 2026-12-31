<?php if ($action === 'edit_equipment_types'):
$types = $pm->getEquipmentTypes();
$series = $pm->getSeries();
$usage = array();
foreach ($series as $s) {
    $tid = $s['equipment_type'] ?? '';
    if ($tid !== '') $usage[$tid] = ($usage[$tid] ?? 0) + 1;
}
?>
<div class="breadcrumb">
    <a href="?action=products">← Продукция</a>
</div>

<div class="card">
<h2>Справочник «Типы оборудования»</h2>
<p class="hint" style="margin-bottom:20px">
Категории оборудования (центробежные, дренаж и т.д.). Используется для фильтрации и группировки в каталоге.
</p>

<table>
<thead><tr><th>ID</th><th>Название</th><th>Использований</th><th style="text-align:right">Действия</th></tr></thead>
<tbody>
<?php if (empty($types)): ?>
<tr><td colspan="4">Пусто</td></tr>
<?php else: foreach ($types as $t): ?>
<tr>
    <td><code><?= htmlspecialchars($t['id']) ?></code></td>
    <td><?= htmlspecialchars($t['label']) ?></td>
    <td><span class="badge badge-muted" style="background:#eef2f6;color:#4a5560"><?= $usage[$t['id']] ?? 0 ?></span></td>
    <td>
    <div class="actions-icons">
        <button class="icon-btn icon-btn--edit" title="Переименовать" onclick="editType('<?= htmlspecialchars($t['id'], ENT_QUOTES) ?>','<?= htmlspecialchars($t['label'], ENT_QUOTES) ?>')">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 20h9"/><path d="M16.5 3.5a2.12 2.12 0 0 1 3 3L7 19l-4 1 1-4z"/></svg>
        </button>
        <form method="POST" style="display:inline" onsubmit="return confirm('Удалить тип?')">
            <input type="hidden" name="action" value="delete_equipment_type">
            <input type="hidden" name="id" value="<?= htmlspecialchars($t['id']) ?>">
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

<div class="card">
<h3>Добавить тип</h3>
<form method="POST" style="display:flex;gap:10px;align-items:flex-end;flex-wrap:wrap">
    <input type="hidden" name="action" value="add_equipment_type">
    <div class="form-group" style="flex:1;min-width:160px;margin:0">
        <label>ID (латиница, дефис)</label>
        <input type="text" name="id" required placeholder="centrifugal">
    </div>
    <div class="form-group" style="flex:2;min-width:220px;margin:0">
        <label>Название</label>
        <input type="text" name="label" required placeholder="Центробежные насосы">
    </div>
    <button type="submit" class="btn btn-primary">Добавить</button>
</form>
</div>

<div id="editTypeModal" style="display:none;position:fixed;inset:0;background:rgba(0,0,0,.5);z-index:50;align-items:center;justify-content:center">
    <div style="background:#fff;border-radius:8px;padding:24px;width:90%;max-width:420px">
        <h3 style="margin-bottom:16px">Переименовать тип</h3>
        <form method="POST">
            <input type="hidden" name="action" value="update_equipment_type">
            <input type="hidden" name="id" id="type_id">
            <div class="form-group"><label>Название</label><input type="text" name="label" id="type_label" required></div>
            <div style="display:flex;gap:8px">
                <button type="submit" class="btn btn-primary" style="flex:1">Сохранить</button>
                <button type="button" class="btn btn-secondary" style="flex:1" onclick="closeTypeModal()">Отмена</button>
            </div>
        </form>
    </div>
</div>
<script>
function editType(id, label) {
    document.getElementById('type_id').value = id;
    document.getElementById('type_label').value = label;
    document.getElementById('editTypeModal').style.display = 'flex';
}
function closeTypeModal() { document.getElementById('editTypeModal').style.display = 'none'; }
</script>
<?php endif; ?>
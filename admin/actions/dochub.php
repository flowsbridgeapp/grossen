<?php if ($action === 'dochub'):
$cats = $dochub->getCategories();
?>
<div class="card">
<h2>Документы /doc-hub/</h2>
<p class="hint" style="margin-bottom:20px">
Управление разделами и файлами страницы «База документов». Файлы хранятся в <code>doc-hub/docs/</code>.
Допустимые форматы: pdf, doc, docx, xls, xlsx, jpg, jpeg, webp.
</p>

<?php if (empty($cats)): ?>
<p style="color:#888">Разделов нет. Добавьте первый ниже.</p>
<?php endif; ?>

<?php foreach ($cats as $i => $cat): ?>
<div style="border:1px solid #e5e5e5;border-radius:8px;padding:18px;margin-bottom:18px;background:#fafbfc">
    <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:14px">
        <div>
            <strong style="font-size:16px"><?= htmlspecialchars($cat['title']) ?></strong>
            <code style="margin-left:8px;color:#888"><?= htmlspecialchars($cat['id']) ?></code>
            <span class="badge badge-muted" style="background:#eef2f6;color:#4a5560;margin-left:8px"><?= count($cat['docs']) ?> док.</span>
        </div>
        <div class="actions-icons">
            <form method="POST" style="display:inline">
                <input type="hidden" name="action" value="move_dochub_cat">
                <input type="hidden" name="id" value="<?= htmlspecialchars($cat['id']) ?>">
                <input type="hidden" name="dir" value="-1">
                <button type="submit" class="icon-btn icon-btn--edit" title="Вверх" <?= $i===0?'disabled style="opacity:.35"':'' ?>>
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M18 15l-6-6-6 6"/></svg>
                </button>
            </form>
            <form method="POST" style="display:inline">
                <input type="hidden" name="action" value="move_dochub_cat">
                <input type="hidden" name="id" value="<?= htmlspecialchars($cat['id']) ?>">
                <input type="hidden" name="dir" value="1">
                <button type="submit" class="icon-btn icon-btn--edit" title="Вниз" <?= $i===count($cats)-1?'disabled style="opacity:.35"':'' ?>>
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M6 9l6 6 6-6"/></svg>
                </button>
            </form>
            <button class="icon-btn icon-btn--edit" title="Переименовать" onclick="editDocCat('<?= htmlspecialchars($cat['id'], ENT_QUOTES) ?>','<?= htmlspecialchars($cat['title'], ENT_QUOTES) ?>')">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 20h9"/><path d="M16.5 3.5a2.12 2.12 0 0 1 3 3L7 19l-4 1 1-4z"/></svg>
            </button>
            <form method="POST" style="display:inline" onsubmit="return confirm('Удалить раздел? Файлы на диске останутся.')">
                <input type="hidden" name="action" value="delete_dochub_cat">
                <input type="hidden" name="id" value="<?= htmlspecialchars($cat['id']) ?>">
                <button type="submit" class="icon-btn icon-btn--del" title="Удалить раздел">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 6h18"/><path d="M8 6V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/><path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"/></svg>
                </button>
            </form>
        </div>
    </div>

    <!-- Документы раздела -->
    <?php if (empty($cat['docs'])): ?>
        <p style="color:#aaa;font-size:13px;margin-bottom:12px">Документов нет.</p>
    <?php else: ?>
        <table style="margin-bottom:14px">
            <thead><tr><th>Название</th><th>Файл</th><th>Тип</th><th>Размер</th><th style="text-align:right">Действия</th></tr></thead>
            <tbody>
            <?php foreach ($cat['docs'] as $d):
                $exists = $dochub->docExists($d['file']);
                $size = $exists ? DocHub::humanSize($dochub->docSize($d['file'])) : 'нет файла';
            ?>
            <tr>
                <td><?= htmlspecialchars($d['name']) ?></td>
                <td><code style="font-size:12px"><?= htmlspecialchars($d['file']) ?></code></td>
                <td><span class="badge badge-success" style="background:#e6f0fb;color:#004F9E"><?= strtoupper($d['type']) ?></span></td>
                <td style="color:<?= $exists?'#555':'#c00' ?>"><?= $size ?></td>
                <td style="text-align:right">
                    <form method="POST" style="display:inline" onsubmit="return confirm('Удалить документ и файл с диска?')">
                        <input type="hidden" name="action" value="delete_doc">
                        <input type="hidden" name="cat_id" value="<?= htmlspecialchars($cat['id']) ?>">
                        <input type="hidden" name="file" value="<?= htmlspecialchars($d['file']) ?>">
                        <button type="submit" class="icon-btn icon-btn--del" title="Удалить документ">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 6h18"/><path d="M8 6V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/><path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"/></svg>
                        </button>
                    </form>
                </td>
            </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>

    <!-- Форма добавления документа -->
    <form method="POST" enctype="multipart/form-data" style="display:flex;gap:10px;align-items:flex-end;flex-wrap:wrap">
        <input type="hidden" name="action" value="upload_doc">
        <input type="hidden" name="cat_id" value="<?= htmlspecialchars($cat['id']) ?>">
        <div class="form-group" style="flex:1;min-width:200px;margin:0">
            <label>Название документа</label>
            <input type="text" name="name" required placeholder="Напр. Сертификат VANDJORD 2026">
        </div>
        <div class="form-group" style="flex:1;min-width:200px;margin:0">
            <label>Файл</label>
            <input type="file" name="doc" required accept=".pdf,.doc,.docx,.xls,.xlsx,.jpg,.jpeg,.webp">
        </div>
        <button type="submit" class="btn btn-primary">Загрузить</button>
    </form>
</div>
<?php endforeach; ?>

<!-- Добавить раздел -->
<div class="card">
<h3>Добавить раздел</h3>
<form method="POST" style="display:flex;gap:10px;align-items:flex-end;flex-wrap:wrap">
    <input type="hidden" name="action" value="add_dochub_cat">
    <div class="form-group" style="flex:1;min-width:160px;margin:0">
        <label>ID (латиница, дефис)</label>
        <input type="text" name="id" required placeholder="warranty">
    </div>
    <div class="form-group" style="flex:2;min-width:220px;margin:0">
        <label>Название раздела</label>
        <input type="text" name="title" required placeholder="Гарантийные талоны">
    </div>
    <button type="submit" class="btn btn-primary">Добавить</button>
</form>
</div>
</div>

<!-- Модалка переименования раздела -->
<div id="editDocCatModal" class="hidden" style="display:none;position:fixed;inset:0;background:rgba(0,0,0,.5);z-index:50;align-items:center;justify-content:center">
    <div style="background:#fff;border-radius:8px;padding:24px;width:90%;max-width:420px">
        <h3 style="margin-bottom:16px">Переименовать раздел</h3>
        <form method="POST">
            <input type="hidden" name="action" value="update_dochub_cat">
            <input type="hidden" name="id" id="doccat_id">
            <div class="form-group"><label>Название</label><input type="text" name="title" id="doccat_title" required></div>
            <div style="display:flex;gap:8px">
                <button type="submit" class="btn btn-primary" style="flex:1">Сохранить</button>
                <button type="button" class="btn btn-secondary" style="flex:1" onclick="closeDocCatModal()">Отмена</button>
            </div>
        </form>
    </div>
</div>
<script>
function editDocCat(id, title) {
    document.getElementById('doccat_id').value = id;
    document.getElementById('doccat_title').value = title;
    document.getElementById('editDocCatModal').style.display = 'flex';
}
function closeDocCatModal() { document.getElementById('editDocCatModal').style.display = 'none'; }
</script>
<?php endif; ?>
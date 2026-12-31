<?php if ($action === 'settings'):
$settings = $dm->getSettings();
?>
<div class="card">
<h2>Настройки сайта</h2>
<p class="hint" style="margin-bottom:20px">
Эти данные подставляются в header.php и footer.php. Изменения применяются мгновенно после сохранения.
</p>
<form method="POST">
<input type="hidden" name="action" value="update_settings">

<h3 style="margin:24px 0 12px;color:#004F9E">Общие</h3>
<div style="display:grid;grid-template-columns:1fr 1fr;gap:16px">
<div class="form-group"><label>Название сайта</label><input type="text" name="site_name" value="<?= htmlspecialchars($settings['site_name'] ?? '') ?>"></div>
<div class="form-group"><label>Слоган (в топбаре и футере)</label><input type="text" name="site_tagline" value="<?= htmlspecialchars($settings['site_tagline'] ?? '') ?>"></div>
</div>

<h3 style="margin:24px 0 12px;color:#004F9E">SEO по умолчанию</h3>
<div class="form-group"><label>default_title</label><input type="text" name="default_title" value="<?= htmlspecialchars($settings['default_title'] ?? '') ?>"></div>
<div class="form-group"><label>default_description</label><input type="text" name="default_description" value="<?= htmlspecialchars($settings['default_description'] ?? '') ?>"></div>

<h3 style="margin:24px 0 12px;color:#004F9E">Телефоны</h3>
<div style="display:grid;grid-template-columns:1fr 1fr 1fr;gap:16px">
<div class="form-group"><label>Основной (Москва)</label><input type="text" name="phone_main" value="<?= htmlspecialchars($settings['phone_main'] ?? '') ?>"></div>
<div class="form-group"><label>Сервис (Пермь)</label><input type="text" name="phone_service" value="<?= htmlspecialchars($settings['phone_service'] ?? '') ?>"></div>
<div class="form-group"><label>Мобильный</label><input type="text" name="phone_mobile" value="<?= htmlspecialchars($settings['phone_mobile'] ?? '') ?>"></div>
</div>

<h3 style="margin:24px 0 12px;color:#004F9E">Email</h3>
<div style="display:grid;grid-template-columns:1fr 1fr;gap:16px">
<div class="form-group"><label>Основной</label><input type="text" name="email_main" value="<?= htmlspecialchars($settings['email_main'] ?? '') ?>"></div>
<div class="form-group"><label>Москва</label><input type="text" name="email_moscow" value="<?= htmlspecialchars($settings['email_moscow'] ?? '') ?>"></div>
<div class="form-group"><label>Сервис</label><input type="text" name="email_service" value="<?= htmlspecialchars($settings['email_service'] ?? '') ?>"></div>
<div class="form-group"><label>Логистика</label><input type="text" name="email_logistics" value="<?= htmlspecialchars($settings['email_logistics'] ?? '') ?>"></div>
<div class="form-group"><label>Сервисный центр</label><input type="text" name="email_service_center" value="<?= htmlspecialchars($settings['email_service_center'] ?? '') ?>"></div>
</div>

<h3 style="margin:24px 0 12px;color:#004F9E">Адреса и график</h3>
<div style="display:grid;grid-template-columns:1fr 1fr;gap:16px">
<div class="form-group"><label>Адрес Москва</label><input type="text" name="address_moscow" value="<?= htmlspecialchars($settings['address_moscow'] ?? '') ?>"></div>
<div class="form-group"><label>Адрес Пермь</label><input type="text" name="address_perm" value="<?= htmlspecialchars($settings['address_perm'] ?? '') ?>"></div>
<div class="form-group"><label>График работы</label><input type="text" name="work_hours" value="<?= htmlspecialchars($settings['work_hours'] ?? '') ?>"></div>
<div class="form-group"><label>Telegram</label><input type="text" name="telegram" value="<?= htmlspecialchars($settings['telegram'] ?? '') ?>"></div>
</div>

<h3 style="margin:24px 0 12px;color:#004F9E">Каталог PDF</h3>
<div class="form-group"><label>Ссылка на PDF-каталог (для кнопки в мега-меню)</label><input type="text" name="catalog_pdf_url" value="<?= htmlspecialchars($settings['catalog_pdf_url'] ?? '') ?>" placeholder="/doc-hub/catalog.pdf"></div>

<button type="submit" class="btn btn-primary" style="margin-top:16px">Сохранить настройки</button>
</form>
</div>
<?php endif; ?>
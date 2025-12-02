<h2>Добавление дисциплины</h2>

<?php if (!empty($message)): ?>
<div style="padding: 15px; margin-bottom: 20px; background: #f8d7da; border-left: 4px solid #dc3545; color: #721c24;">
    <pre style="margin: 0;"><?= $message ?></pre>
</div>
<?php endif; ?>

<form method="post" style="max-width: 600px;">
    <input name="csrf_token" type="hidden" value="<?= app()->auth::generateCSRF() ?>"/>
    
    <div style="margin-bottom: 15px;">
        <label style="display: block; margin-bottom: 5px; font-weight: bold;">Название дисциплины:</label>
        <input type="text" name="name" required style="width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 4px;">
    </div>
    
    <button type="submit" style="padding: 10px 20px; background: #007bff; color: white; border: none; border-radius: 4px; cursor: pointer; font-size: 16px;">Добавить дисциплину</button>
</form>

<div style="margin-top: 20px;">
    <a href="<?= app()->route->getUrl('/decanat/disciplines') ?>" style="padding: 8px 15px; background: #6c757d; color: white; text-decoration: none; border-radius: 4px;">Назад к списку дисциплин</a>
</div>


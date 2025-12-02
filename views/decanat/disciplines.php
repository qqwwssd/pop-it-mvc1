<h2>Список дисциплин</h2>

<div style="margin-bottom: 20px;">
    <a href="<?= app()->route->getUrl('/decanat/add_discipline') ?>" style="margin-right: 10px; padding: 8px 15px; background: #007bff; color: white; text-decoration: none; border-radius: 4px;">Добавить дисциплину</a>
    <a href="<?= app()->route->getUrl('/decanat/students') ?>" style="margin-right: 10px; padding: 8px 15px; background: #28a745; color: white; text-decoration: none; border-radius: 4px;">Студенты</a>
    <a href="<?= app()->route->getUrl('/decanat/groups') ?>" style="padding: 8px 15px; background: #17a2b8; color: white; text-decoration: none; border-radius: 4px;">Группы</a>
</div>

<table border="1" cellpadding="10" style="border-collapse: collapse; width: 100%; margin-top: 20px; font-size: 14px;">
    <thead>
        <tr style="background: #f8f9fa;">
            <th>ID</th>
            <th>Название дисциплины</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($disciplines as $discipline): ?>
        <tr>
            <td><?= $discipline->id ?></td>
            <td><?= htmlspecialchars($discipline->name) ?></td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>


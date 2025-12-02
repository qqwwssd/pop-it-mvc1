<h2>Список групп</h2>

<div style="margin-bottom: 20px;">
    <a href="<?= app()->route->getUrl('/decanat/add_group') ?>" style="margin-right: 10px; padding: 8px 15px; background: #007bff; color: white; text-decoration: none; border-radius: 4px;">Добавить группу</a>
    <a href="<?= app()->route->getUrl('/decanat/attach_discipline') ?>" style="margin-right: 10px; padding: 8px 15px; background: #28a745; color: white; text-decoration: none; border-radius: 4px;">Прикрепить дисциплину</a>
    <a href="<?= app()->route->getUrl('/decanat/students') ?>" style="margin-right: 10px; padding: 8px 15px; background: #17a2b8; color: white; text-decoration: none; border-radius: 4px;">Студенты</a>
    <a href="<?= app()->route->getUrl('/decanat/disciplines') ?>" style="padding: 8px 15px; background: #ffc107; color: black; text-decoration: none; border-radius: 4px;">Дисциплины</a>
</div>

<table border="1" cellpadding="10" style="border-collapse: collapse; width: 100%; margin-top: 20px; font-size: 14px;">
    <thead>
        <tr style="background: #f8f9fa;">
            <th>ID</th>
            <th>Название группы</th>
            <th>Количество студентов</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($groups as $group): ?>
        <tr>
            <td><?= $group->id ?></td>
            <td><?= htmlspecialchars($group->name) ?></td>
            <td><?= $group->students->count() ?></td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>


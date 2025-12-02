<h2>Список студентов</h2>

<div style="margin-bottom: 20px;">
    <a href="<?= app()->route->getUrl('/decanat/add_student') ?>" style="margin-right: 10px; padding: 8px 15px; background: #007bff; color: white; text-decoration: none; border-radius: 4px;">Добавить студента</a>
    <a href="<?= app()->route->getUrl('/decanat/groups') ?>" style="margin-right: 10px; padding: 8px 15px; background: #28a745; color: white; text-decoration: none; border-radius: 4px;">Группы</a>
    <a href="<?= app()->route->getUrl('/decanat/disciplines') ?>" style="margin-right: 10px; padding: 8px 15px; background: #17a2b8; color: white; text-decoration: none; border-radius: 4px;">Дисциплины</a>
    <a href="<?= app()->route->getUrl('/decanat/performance') ?>" style="padding: 8px 15px; background: #ffc107; color: black; text-decoration: none; border-radius: 4px;">Успеваемость</a>
</div>

<table border="1" cellpadding="10" style="border-collapse: collapse; width: 100%; margin-top: 20px; font-size: 14px;">
    <thead>
        <tr style="background: #f8f9fa;">
            <th>ID</th>
            <th>ФИО</th>
            <th>Пол</th>
            <th>Дата рождения</th>
            <th>Адрес</th>
            <th>Группа</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($students as $student): ?>
        <tr>
            <td><?= $student->id ?></td>
            <td><?= htmlspecialchars($student->surname . ' ' . $student->name . ' ' . $student->patronymic) ?></td>
            <td><?= htmlspecialchars($student->gender) ?></td>
            <td><?= htmlspecialchars($student->birthdate) ?></td>
            <td><?= htmlspecialchars($student->address) ?></td>
            <td><?= htmlspecialchars($student->group->name ?? 'Не указана') ?></td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>


<h2>Успеваемость студентов</h2>

<div style="margin-bottom: 20px;">
    <a href="<?= app()->route->getUrl('/decanat/add_performance') ?>" style="margin-right: 10px; padding: 8px 15px; background: #007bff; color: white; text-decoration: none; border-radius: 4px;">Добавить успеваемость</a>
    <a href="<?= app()->route->getUrl('/decanat/student_performance') ?>" style="margin-right: 10px; padding: 8px 15px; background: #28a745; color: white; text-decoration: none; border-radius: 4px;">Успеваемость студента</a>
    <a href="<?= app()->route->getUrl('/decanat/group_performance') ?>" style="margin-right: 10px; padding: 8px 15px; background: #17a2b8; color: white; text-decoration: none; border-radius: 4px;">Успеваемость по группам</a>
    <a href="<?= app()->route->getUrl('/decanat/group_disciplines') ?>" style="padding: 8px 15px; background: #ffc107; color: black; text-decoration: none; border-radius: 4px;">Дисциплины группы</a>
</div>

<?php if ($performance->count() > 0): ?>
<table border="1" cellpadding="10" style="border-collapse: collapse; width: 100%; margin-top: 20px; font-size: 14px;">
    <thead>
        <tr style="background: #f8f9fa;">
            <th>ID</th>
            <th>Студент</th>
            <th>Дисциплина</th>
            <th>Часы</th>
            <th>Вид контроля</th>
            <th>Оценка</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($performance as $perf): ?>
        <tr>
            <td><?= $perf->id ?></td>
            <td><?= htmlspecialchars($perf->student->surname . ' ' . $perf->student->name . ' ' . $perf->student->patronymic) ?></td>
            <td><?= htmlspecialchars($perf->discipline->name) ?></td>
            <td><?= $perf->hours ?? '-' ?></td>
            <td><?= htmlspecialchars($perf->control_type ?? '-') ?></td>
            <td><?= htmlspecialchars($perf->grade ?? '-') ?></td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>
<?php else: ?>
    <p style="margin-top: 20px; padding: 15px; background: #f8f9fa; border-left: 4px solid #007bff;">Нет записей об успеваемости.</p>
<?php endif; ?>


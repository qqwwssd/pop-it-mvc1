<h2>Успеваемость студентов по группам и дисциплинам</h2>

<form method="get" style="margin-bottom: 20px; padding: 20px; background: #f8f9fa; border-radius: 4px;">
    <div style="margin-bottom: 15px;">
        <label style="display: block; margin-bottom: 5px; font-weight: bold;">Группа:</label>
        <select name="group_id" onchange="this.form.submit()" style="width: 100%; max-width: 300px; padding: 8px; border: 1px solid #ddd; border-radius: 4px;">
            <option value="">Выберите группу</option>
            <?php foreach ($groups as $group): ?>
                <option value="<?= $group->id ?>" <?= $selectedGroupId == $group->id ? 'selected' : '' ?>>
                    <?= htmlspecialchars($group->name) ?>
                </option>
            <?php endforeach; ?>
        </select>
    </div>
    
    <?php if ($selectedGroupId): ?>
    <div style="margin-bottom: 15px;">
        <label style="display: block; margin-bottom: 5px; font-weight: bold;">Дисциплина:</label>
        <select name="discipline_id" onchange="this.form.submit()" style="width: 100%; max-width: 300px; padding: 8px; border: 1px solid #ddd; border-radius: 4px;">
            <option value="">Выберите дисциплину</option>
            <?php foreach ($disciplines as $discipline): ?>
                <option value="<?= $discipline->id ?>" <?= $selectedDisciplineId == $discipline->id ? 'selected' : '' ?>>
                    <?= htmlspecialchars($discipline->name) ?>
                </option>
            <?php endforeach; ?>
        </select>
    </div>
    <?php endif; ?>
</form>

<?php if ($performance !== null && $performance->count() > 0): ?>
    <table border="1" cellpadding="10" style="border-collapse: collapse; width: 100%; margin-top: 20px; font-size: 14px;">
        <thead>
            <tr style="background: #f8f9fa;">
                <th>Студент</th>
                <th>Дисциплина</th>
                <th>Количество часов</th>
                <th>Вид контроля</th>
                <th>Оценка</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($performance as $perf): ?>
            <tr>
                <td><?= htmlspecialchars($perf->student->surname . ' ' . $perf->student->name . ' ' . $perf->student->patronymic) ?></td>
                <td><?= htmlspecialchars($perf->discipline->name) ?></td>
                <td><?= $perf->hours ?? '-' ?></td>
                <td><?= htmlspecialchars($perf->control_type ?? '-') ?></td>
                <td><?= htmlspecialchars($perf->grade ?? '-') ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
<?php elseif ($performance !== null): ?>
    <p style="padding: 15px; background: #f8f9fa; border-left: 4px solid #17a2b8; margin-top: 20px;">Нет данных об успеваемости для выбранных группы и дисциплины.</p>
<?php endif; ?>

<div style="margin-top: 20px;">
    <a href="<?= app()->route->getUrl('/decanat/performance') ?>" style="padding: 8px 15px; background: #6c757d; color: white; text-decoration: none; border-radius: 4px;">Назад к успеваемости</a>
</div>


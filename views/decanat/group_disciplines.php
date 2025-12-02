<h2>Дисциплины группы по курсу/семестру</h2>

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
    <div style="margin-bottom: 15px; display: inline-block; margin-right: 20px;">
        <label style="display: block; margin-bottom: 5px; font-weight: bold;">Курс:</label>
        <input type="number" name="course" min="1" max="6" value="<?= $selectedCourse ?? '' ?>" onchange="this.form.submit()" style="width: 100px; padding: 8px; border: 1px solid #ddd; border-radius: 4px;">
    </div>
    
    <div style="margin-bottom: 15px; display: inline-block;">
        <label style="display: block; margin-bottom: 5px; font-weight: bold;">Семестр:</label>
        <input type="number" name="semester" min="1" max="12" value="<?= $selectedSemester ?? '' ?>" onchange="this.form.submit()" style="width: 100px; padding: 8px; border: 1px solid #ddd; border-radius: 4px;">
    </div>
    <?php endif; ?>
</form>

<?php if ($disciplines !== null && $disciplines->count() > 0): ?>
    <table border="1" cellpadding="10" style="border-collapse: collapse; width: 100%; margin-top: 20px; font-size: 14px;">
        <thead>
            <tr style="background: #f8f9fa;">
                <th>Дисциплина</th>
                <th>Курс</th>
                <th>Семестр</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($disciplines as $gd): ?>
            <tr>
                <td><?= htmlspecialchars($gd->discipline->name) ?></td>
                <td><?= $gd->course ?? '-' ?></td>
                <td><?= $gd->semester ?? '-' ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
<?php elseif ($disciplines !== null): ?>
    <p style="padding: 15px; background: #f8f9fa; border-left: 4px solid #ffc107; margin-top: 20px;">Нет дисциплин для выбранных параметров.</p>
<?php endif; ?>

<div style="margin-top: 20px;">
    <a href="<?= app()->route->getUrl('/decanat/groups') ?>" style="padding: 8px 15px; background: #6c757d; color: white; text-decoration: none; border-radius: 4px;">Назад к группам</a>
</div>


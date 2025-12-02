<h2>Фиксация успеваемости студента</h2>

<?php if (!empty($message)): ?>
<div style="padding: 15px; margin-bottom: 20px; background: #f8d7da; border-left: 4px solid #dc3545; color: #721c24;">
    <pre style="margin: 0;"><?= $message ?></pre>
</div>
<?php endif; ?>

<form method="post" style="max-width: 600px;">
    <input name="csrf_token" type="hidden" value="<?= app()->auth::generateCSRF() ?>"/>
    
    <div style="margin-bottom: 15px;">
        <label style="display: block; margin-bottom: 5px; font-weight: bold;">Студент:</label>
        <select name="student_id" required style="width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 4px;">
            <option value="">Выберите студента</option>
            <?php foreach ($students as $student): ?>
                <option value="<?= $student->id ?>">
                    <?= htmlspecialchars($student->surname . ' ' . $student->name . ' ' . $student->patronymic) ?>
                    (<?= htmlspecialchars($student->group->name ?? '') ?>)
                </option>
            <?php endforeach; ?>
        </select>
    </div>
    
    <div style="margin-bottom: 15px;">
        <label style="display: block; margin-bottom: 5px; font-weight: bold;">Дисциплина:</label>
        <select name="discipline_id" required style="width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 4px;">
            <option value="">Выберите дисциплину</option>
            <?php foreach ($disciplines as $discipline): ?>
                <option value="<?= $discipline->id ?>"><?= htmlspecialchars($discipline->name) ?></option>
            <?php endforeach; ?>
        </select>
    </div>
    
    <div style="margin-bottom: 15px;">
        <label style="display: block; margin-bottom: 5px; font-weight: bold;">Количество часов:</label>
        <input type="number" name="hours" min="0" style="width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 4px;">
    </div>
    
    <div style="margin-bottom: 15px;">
        <label style="display: block; margin-bottom: 5px; font-weight: bold;">Вид контроля:</label>
        <select name="control_type" required style="width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 4px;">
            <option value="">Выберите вид контроля</option>
            <option value="Экзамен">Экзамен</option>
            <option value="Зачет">Зачет</option>
            <option value="Курсовая работа">Курсовая работа</option>
            <option value="Дипломная работа">Дипломная работа</option>
        </select>
    </div>
    
    <div style="margin-bottom: 15px;">
        <label style="display: block; margin-bottom: 5px; font-weight: bold;">Оценка:</label>
        <input type="text" name="grade" placeholder="5, 4, 3, Зачет и т.д." style="width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 4px;">
    </div>
    
    <button type="submit" style="padding: 10px 20px; background: #007bff; color: white; border: none; border-radius: 4px; cursor: pointer; font-size: 16px;">Зафиксировать успеваемость</button>
</form>

<div style="margin-top: 20px;">
    <a href="<?= app()->route->getUrl('/decanat/performance') ?>" style="padding: 8px 15px; background: #6c757d; color: white; text-decoration: none; border-radius: 4px;">Назад к успеваемости</a>
</div>


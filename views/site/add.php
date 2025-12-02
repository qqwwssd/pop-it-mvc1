<h2 style="text-align: center; margin-bottom: 30px;">Добавление данных</h2>

<div class="add_buttons">
    <button><a href="<?= app()->route->getUrl('/add_employee') ?>">Добавить сотрудника</a></button>
    <button><a href="<?= app()->route->getUrl('/add_department') ?>">Добавить отдел</a></button>
    <button><a href="<?= app()->route->getUrl('/add_structure') ?>">Добавить структуру</a></button>
    <button><a href="<?= app()->route->getUrl('/add_post') ?>">Добавить должность</a></button>
    <?php if (app()->auth::user()->isAdmin()): ?>
    <button><a href="<?= app()->route->getUrl('/admin_add_employee') ?>">Добавить пользователя</a></button>
    <?php endif; ?>
</div>
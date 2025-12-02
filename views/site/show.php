<h2 style="text-align: center; margin-bottom: 30px;">Просмотр данных</h2>

<div class="show_buttons">
    <button><a href="<?= app()->route->getUrl('/employee_show') ?>">Просмотр списка сотрудников по отделам</a></button>
    <button><a href="<?= app()->route->getUrl('/employee_structure') ?>">Просмотр списка сотрудников по составу</a></button>
</div>
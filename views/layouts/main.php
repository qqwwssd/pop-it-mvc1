<!doctype html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta name="viewport"
         content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
   <meta http-equiv="X-UA-Compatible" content="ie=edge">
   <title>Pop it MVC</title>
    <link rel="stylesheet" href="public/style/style.css">
</head>
<body>
<header>
   <nav class="navigation">
       <div class="nav-container">
           <a href="<?= app()->route->getUrl('/hello') ?>">Главная</a>
           <?php
           if (!app()->auth::check()):
               ?>
               <div class="nav-right">
                   <a href="<?= app()->route->getUrl('/login') ?>">Вход</a>
                   <a href="<?= app()->route->getUrl('/signup') ?>">Регистрация</a>
               </div>
           <?php
           else:
               ?>
               <a href="<?= app()->route->getUrl('/add') ?>">Добавление</a>
               <a href="<?= app()->route->getUrl('/show') ?>">Просмотр</a>
               <a href="<?= app()->route->getUrl('/decanat/students') ?>">Деканат</a>
               <?php if (app()->auth::user()->isAdmin()): ?>
               <a href="<?= app()->route->getUrl('/admin_add_employee') ?>">Добавить сотрудника</a>
               <?php endif; ?>
               <div class="nav-right">
                   <a href="<?= app()->route->getUrl('/logout') ?>">Выход (<?= app()->auth::user()->name ?>)</a>
               </div>
           <?php
           endif;
           ?>
       </div>
   </nav>
</header>
<main style="padding: 20px; min-height: calc(100vh - 100px);">
   <?= $content ?? '' ?>
</main>

</body>
</html>

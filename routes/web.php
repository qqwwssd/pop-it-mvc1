<?php

use Src\Route;

// Корневой маршрут - редирект на страницу логина
Route::add('GET', '/', [Controller\Site::class, 'index']);

Route::add('GET', '/hello', [Controller\Site::class, 'hello'])
    ->middleware('auth');
Route::add(['GET', 'POST'], '/signup', [Controller\Site::class, 'signup']);
Route::add(['GET', 'POST'], '/login', [Controller\Site::class, 'login']);
Route::add('GET', '/logout', [Controller\Site::class, 'logout']);
Route::add(['GET', 'POST'], '/add_employee', [Controller\Site::class, 'add_employee']);
Route::add(['GET', 'POST'], '/add_department', [Controller\Site::class, 'add_department']);
Route::add(['GET', 'POST'], '/add_post', [Controller\Site::class, 'add_post']);
Route::add(['GET', 'POST'], '/add_structure', [Controller\Site::class, 'add_structure']);
Route::add(['GET'], '/add', [Controller\Site::class, 'add']);
Route::add(['GET'], '/show', [Controller\Site::class, 'show']);
Route::add(['GET','POST'], '/employee_show', [Controller\Site::class, 'employee_show']);
Route::add(['GET','POST'], '/employee_structure', [Controller\Site::class, 'employee_structure']);
Route::add(['GET','POST'], '/admin_add_employee', [Controller\Site::class, 'admin_add_employee'])
    ->middleware('auth','admin');

// Маршруты для деканата (только для авторизованных пользователей)
Route::add('GET', '/decanat/students', [Controller\DecanatController::class, 'students'])
    ->middleware('auth');
Route::add(['GET', 'POST'], '/decanat/add_student', [Controller\DecanatController::class, 'add_student'])
    ->middleware('auth');
Route::add('GET', '/decanat/groups', [Controller\DecanatController::class, 'groups'])
    ->middleware('auth');
Route::add(['GET', 'POST'], '/decanat/add_group', [Controller\DecanatController::class, 'add_group'])
    ->middleware('auth');
Route::add('GET', '/decanat/disciplines', [Controller\DecanatController::class, 'disciplines'])
    ->middleware('auth');
Route::add(['GET', 'POST'], '/decanat/add_discipline', [Controller\DecanatController::class, 'add_discipline'])
    ->middleware('auth');
Route::add(['GET', 'POST'], '/decanat/attach_discipline', [Controller\DecanatController::class, 'attach_discipline'])
    ->middleware('auth');
Route::add(['GET', 'POST'], '/decanat/add_performance', [Controller\DecanatController::class, 'add_performance'])
    ->middleware('auth');
Route::add('GET', '/decanat/performance', [Controller\DecanatController::class, 'performance'])
    ->middleware('auth');
Route::add(['GET', 'POST'], '/decanat/student_performance', [Controller\DecanatController::class, 'student_performance'])
    ->middleware('auth');
Route::add(['GET', 'POST'], '/decanat/group_performance', [Controller\DecanatController::class, 'group_performance'])
    ->middleware('auth');
Route::add(['GET', 'POST'], '/decanat/group_disciplines', [Controller\DecanatController::class, 'group_disciplines'])
    ->middleware('auth');
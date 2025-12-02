<?php
/**
 * АЛЬТЕРНАТИВНЫЕ ВАРИАНТЫ КОНФИГУРАЦИИ БД
 * 
 * Если основная конфигурация не работает, попробуйте один из этих вариантов.
 * Скопируйте нужный вариант в config/db.php
 */

// ============================================
// ВАРИАНТ 1: Без порта (автоматический)
// ============================================
return [
   'driver' => 'mysql',
   'host' => '127.0.0.1',
   'database' => 'mvc',
   'username' => 'root',
   'password' => '',
   'charset' => 'utf8mb4',
   'collation' => 'utf8mb4_unicode_ci',
   'prefix' => '',
   'options' => [
       PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
       PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
       PDO::ATTR_EMULATE_PREPARES => false,
       PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES utf8mb4 COLLATE utf8mb4_unicode_ci"
   ],
];

// ============================================
// ВАРИАНТ 2: С localhost вместо 127.0.0.1
// ============================================
/*
return [
   'driver' => 'mysql',
   'host' => 'localhost',
   'port' => '3306',
   'database' => 'mvc',
   'username' => 'root',
   'password' => '',
   'charset' => 'utf8mb4',
   'collation' => 'utf8mb4_unicode_ci',
   'prefix' => '',
   'options' => [
       PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
       PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
       PDO::ATTR_EMULATE_PREPARES => false,
       PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES utf8mb4 COLLATE utf8mb4_unicode_ci"
   ],
];
*/

// ============================================
// ВАРИАНТ 3: Минимальная конфигурация
// ============================================
/*
return [
   'driver' => 'mysql',
   'host' => '127.0.0.1',
   'database' => 'mvc',
   'username' => 'root',
   'password' => '',
   'charset' => 'utf8mb4',
   'collation' => 'utf8mb4_unicode_ci',
];
*/

// ============================================
// ВАРИАНТ 4: С другим портом (если MySQL на другом порту)
// ============================================
/*
return [
   'driver' => 'mysql',
   'host' => '127.0.0.1',
   'port' => '3307', // ИЗМЕНИТЕ НА ВАШ ПОРТ
   'database' => 'mvc',
   'username' => 'root',
   'password' => '',
   'charset' => 'utf8mb4',
   'collation' => 'utf8mb4_unicode_ci',
   'prefix' => '',
   'options' => [
       PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
       PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
       PDO::ATTR_EMULATE_PREPARES => false,
       PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES utf8mb4 COLLATE utf8mb4_unicode_ci"
   ],
];
*/


<?php

/** @var \PHPFramework\Application $app */

use App\Controllers\UserController;
use App\Controllers\PostController;
use App\Controllers\UserPostController;
use App\Controllers\CategoryController;
use App\Controllers\AdminController;
use App\Controllers\HomeController;

const MIDDLEWARE = [
    'auth' => \PHPFramework\Middleware\Auth::class,
    'guest' => \PHPFramework\Middleware\Guest::class,
    'admin' => \PHPFramework\Middleware\Admin::class,
];

// ПОЛЬЗОВАТЕЛЬ
$app->router->get('/register', [UserController::class, 'register'])->middleware(['guest']);
$app->router->post('/register', [UserController::class, 'store'])->middleware(['guest']);
$app->router->get('/login', [UserController::class, 'login']);
$app->router->post('/login', [UserController::class, 'auth']);
$app->router->get('/logout', [UserController::class, 'logout']);

$app->router->get('/home', [HomeController::class, 'index']);
$app->router->get('/post', [HomeController::class, 'single']);
$app->router->get('/category', [HomeController::class, 'category']);
$app->router->post('/search', [HomeController::class, 'search']);


// ПОЛЬЗОВАТЕЛЬ. посты 
$app->router->get('posts', [UserPostController::class, 'index']);

$app->router->get('posts/create', [UserPostController::class, 'create']);
$app->router->post('posts/create', [UserPostController::class, 'store']);


$app->router->get('posts/update', [UserPostController::class, 'edit']);
$app->router->post('posts/update', [UserPostController::class, 'update']);

$app->router->get('posts/delete', [UserPostController::class, 'destroy']);

// АДМИНКА. пользователи. только просмотр или создание и изменение тоже?
$app->router->get('admin/users', [AdminController::class, 'index']);
// $app->router->get('admin/user', [UserController::class, 'show']);
$app->router->get('admin/users/update', [UserController::class, 'edit']);
$app->router->post('admin/users/update', [UserController::class, 'update']);
$app->router->get('admin/users/delete', [UserController::class, 'destroy']);
// удаление - put?

// АДМИНКА. посты 
$app->router->get('admin/posts', [PostController::class, 'index']);

$app->router->get('admin/posts/create', [PostController::class, 'create']);
$app->router->post('admin/posts/create', [PostController::class, 'store']);


$app->router->get('admin/posts/update', [PostController::class, 'edit']);
$app->router->post('admin/posts/update', [PostController::class, 'update']);

$app->router->get('admin/posts/delete', [PostController::class, 'destroy']);


// АДМИНКА. категории
$app->router->get('admin/categories', [CategoryController::class, 'index']);

$app->router->get('admin/categories/create', [CategoryController::class, 'create']);
$app->router->post('admin/categories/create', [CategoryController::class, 'store']);


$app->router->get('admin/categories/update', [CategoryController::class, 'edit']);
$app->router->post('admin/categories/update', [CategoryController::class, 'update']);

$app->router->get('admin/categories/delete', [CategoryController::class, 'destroy']);
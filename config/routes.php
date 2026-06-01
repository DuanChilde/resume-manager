<?php

declare(strict_types=1);
/**
 * This file is part of Hyperf.
 *
 * @link     https://www.hyperf.io
 * @document https://hyperf.wiki
 * @contact  group@hyperf.io
 * @license  https://github.com/hyperf/hyperf/blob/master/LICENSE
 */
use Hyperf\HttpServer\Router\Router;

Router::addRoute(['GET', 'POST', 'HEAD'], '/', 'App\Controller\IndexController@index');

Router::get('/favicon.ico', function () {
    return '';
});

// backend路由
Router::post('/backend/admin/login', [\App\Controller\Backend\AdminController::class, 'login']);
Router::get('/backend/template/view-tpl', [\App\Controller\Backend\TemplateController::class, 'viewTpl']);
Router::get('/backend/template/view-data', [\App\Controller\Backend\TemplateController::class, 'viewData']);

Router::addGroup(
    '/backend', function () {
        // 管理员
        Router::get('/admin/index', [\App\Controller\Backend\AdminController::class, 'index']);
        Router::post('/admin/logout', [\App\Controller\Backend\AdminController::class, 'logout']);
        Router::get('/admin/view', [\App\Controller\Backend\AdminController::class, 'view']);
        Router::post('/admin/add', [\App\Controller\Backend\AdminController::class, 'add']);
        // 模板
        Router::get('/template/index', [\App\Controller\Backend\TemplateController::class, 'index']);
        Router::post('/template/add', [\App\Controller\Backend\TemplateController::class, 'add']);
        Router::post('/template/publish', [\App\Controller\Backend\TemplateController::class, 'publish']);
        // 任务
        Router::get('/task/index', [\App\Controller\Backend\TaskController::class, 'index']);
        Router::post('/task/pass', [\App\Controller\Backend\TaskController::class, 'pass']);
        Router::post('/task/refuse', [\App\Controller\Backend\TaskController::class, 'refuse']);
    },
    ['middleware' => [\App\Middleware\AdminAuthMiddleware::class]]
);


// front路由

Router::post('/front/user/login', [\App\Controller\Front\UserController::class, 'login']);

Router::addGroup(
    '/front', function () {
    // 模板
    Router::get('/template/index', [\App\Controller\Front\TemplateController::class, 'index']);
},
    ['middleware' => [\App\Middleware\UserAuthMiddleware::class]]
);

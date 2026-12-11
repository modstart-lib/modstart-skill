<?php

// @DEMO 主题模块|Routes|定义管理后台路由

/* @var \Illuminate\Routing\Router $router */

Route::match(['get', 'post'], 'blog_theme_demo/config', 'ConfigController@index');




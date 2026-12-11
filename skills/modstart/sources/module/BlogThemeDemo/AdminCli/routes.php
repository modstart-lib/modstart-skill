<?php

/* @var \Illuminate\Routing\Router $router */

$router->match(['post'], 'blog_theme_demo/config', 'ConfigCliController@index');

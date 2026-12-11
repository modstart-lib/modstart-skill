<?php

/* @var \Illuminate\Routing\Router $router */

$router->match(['post'], 'demo/grid_tree/index', 'GridTreeCliController@index');
$router->match(['post'], 'demo/grid_tree/add', 'GridTreeCliController@add');
$router->match(['post'], 'demo/grid_tree/edit', 'GridTreeCliController@edit');
$router->match(['post'], 'demo/grid_tree/delete', 'GridTreeCliController@delete');
$router->match(['post'], 'demo/grid_tree/sort', 'GridTreeCliController@sort');

$router->match(['post'], 'demo/grid/index', 'GridCliController@index');
$router->match(['post'], 'demo/grid/add', 'GridCliController@add');
$router->match(['post'], 'demo/grid/edit', 'GridCliController@edit');
$router->match(['post'], 'demo/grid/delete', 'GridCliController@delete');

$router->match(['post'], 'demo/grid_operate/index', 'GridOperateCliController@index');
$router->match(['post'], 'demo/grid_operate/add', 'GridOperateCliController@add');
$router->match(['post'], 'demo/grid_operate/edit', 'GridOperateCliController@edit');
$router->match(['post'], 'demo/grid_operate/delete', 'GridOperateCliController@delete');

$router->match(['post'], 'demo/grid_raw/index', 'GridRawCliController@index');
$router->match(['post'], 'demo/grid_raw/add', 'GridRawCliController@add');
$router->match(['post'], 'demo/grid_raw/edit', 'GridRawCliController@edit');
$router->match(['post'], 'demo/grid_raw/delete', 'GridRawCliController@delete');

$router->match(['post'], 'demo/grid_multi/index', 'GridMultiCliController@index');

$router->match(['post'], 'demo/grid_custom_item/index', 'GridCustomItemCliController@index');

$router->match(['post'], 'demo/form_field/index', 'FormFieldCliController@index');

$router->match(['post'], 'demo/app_test_job/index', 'AppTestJobCliController@index');

$router->match(['post'], 'demo/app_test_other/index', 'AppTestOtherCliController@index');

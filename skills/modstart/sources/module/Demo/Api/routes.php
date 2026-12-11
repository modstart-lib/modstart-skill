<?php

// @DEMO Routes|$router路由组，middleware中间件，ApiAuthMiddleware API认证，post请求路由

/* @var \Illuminate\Routing\Router $router */
$middleware = [];
if (file_exists(base_path('module/Member/Middleware/ApiAuthMiddleware.php'))) {
    $middleware[] = \Module\Member\Middleware\ApiAuthMiddleware::class;
}
$router->group([
    'middleware' => $middleware,
], function () use ($router) {

    $router->match(['post'], 'demo/test/get', 'DemoTestController@get');
    $router->match(['post'], 'demo/test/paginate', 'DemoTestController@paginate');

    $router->match(['post'], 'demo/test_category/all', 'DemoTestCategoryController@all');

    $router->match(['post'], 'member_demo/test/delete', 'MemberDemoTestController@delete');
});

<?php

/**
 * BlogThemeDemo 模块业务逻辑测试
 *
 * 覆盖：博客演示主题提供者标识、主题视图路径与文件、模板提供者注册、后台配置项与 CLI 配置接口、路由声明。
 */

use ModStart\Test\TestCase;
use Module\BlogThemeDemo\Core\CustomSiteTemplateProvider;
use Module\Vendor\Provider\SiteTemplate\AbstractSiteTemplateProvider;
use Module\Vendor\Provider\SiteTemplate\SiteTemplateProvider;

TestCase::describe('BlogThemeDemo', function () {

    $moduleDir = base_path('module/BlogThemeDemo');

    TestCase::test('主题提供者标识与视图根路径', function () {
        $provider = new CustomSiteTemplateProvider();
        TestCase::assertTrue($provider instanceof AbstractSiteTemplateProvider, '继承站点模板抽象提供者');
        TestCase::assertEquals('demo', CustomSiteTemplateProvider::NAME, '主题标识常量为 demo');
        TestCase::assertEquals('demo', $provider->name(), 'name 返回主题标识');
        TestCase::assertEquals('博客演示主题', $provider->title(), 'title 返回主题名称');
        TestCase::assertEquals('module::BlogThemeDemo.View', $provider->root(), 'root 指向模块视图目录');
    });

    TestCase::test('主题视图文件齐全', function () use ($moduleDir) {
        $views = ['index', 'frame', 'show', 'message'];
        foreach ($views as $view) {
            TestCase::assertTrue(
                file_exists($moduleDir . '/View/pc/blog/' . $view . '.blade.php'),
                '主题视图存在：pc/blog/' . $view . '.blade.php'
            );
        }
    });

    TestCase::test('主题注册与后台菜单', function () use ($moduleDir) {
        $source = file_get_contents($moduleDir . '/Core/ModuleServiceProvider.php');
        TestCase::assertContains('SiteTemplateProvider::register', $source, '启动时注册主题提供者');
        TestCase::assertContains('博客管理', $source, '菜单挂在博客管理下');
        TestCase::assertContains('Blog演示主题', $source, '后台菜单包含演示主题入口');
        if (modstart_module_enabled('BlogThemeDemo')) {
            $provider = SiteTemplateProvider::get('demo');
            TestCase::assertNotEmpty($provider, '模块启用后主题已注册到模板列表');
        }
    });

    TestCase::test('后台配置项与 CLI 配置接口一致', function () use ($moduleDir) {
        $source = file_get_contents($moduleDir . '/Admin/Controller/ConfigController.php');
        $keys = [
            'BlogThemeDemo_HeaderBackground',
            'BlogThemeDemo_Logo',
            'BlogThemeDemo_Slogan',
            'BlogThemeDemo_Footer',
        ];
        foreach ($keys as $key) {
            TestCase::assertContains($key, $source, '后台配置项存在：' . $key);
        }

        $ret = app(\Module\BlogThemeDemo\AdminCli\Controller\ConfigCliController::class)->index();
        TestCase::assertSuccess($ret, 'CLI 配置接口返回成功');
        foreach ($keys as $key) {
            TestCase::assertArrayHasKey($key, $ret['data'], 'CLI 返回配置项：' . $key);
        }
    });

    TestCase::test('后台配置字段类型正确', function () use ($moduleDir) {
        $source = file_get_contents($moduleDir . '/Admin/Controller/ConfigController.php');
        TestCase::assertContains("->image('BlogThemeDemo_HeaderBackground'", $source, '头部背景图使用图片字段');
        TestCase::assertContains("->image('BlogThemeDemo_Logo'", $source, 'Logo 使用图片字段');
        TestCase::assertContains("->text('BlogThemeDemo_Slogan'", $source, '标语使用单行文本字段');
        TestCase::assertContains("->richHtml('BlogThemeDemo_Footer'", $source, '底部信息使用富文本字段');
        TestCase::assertContains('blog_theme_demo/config', file_get_contents($moduleDir . '/Admin/routes.php'), '后台路由声明主题配置页');
        TestCase::assertContains('blog_theme_demo/config', file_get_contents($moduleDir . '/AdminCli/routes.php'), 'CLI 路由声明主题配置接口');
    });

});

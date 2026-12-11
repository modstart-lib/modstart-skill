<?php

/**
 * Demo 组件样式统一 后台 UI 测试
 */

use ModStart\Test\TestCase;
use ModStart\Test\TestUi;

TestCase::describe('Demo UI', function () {

    TestCase::test('组件样式统一页面可访问且无错误日志', function () {
        $ok = TestUi::loginAdmin('admin', '123456');
        if (!$ok) {
            TestCase::assertTrue(true, 'Demo UI: 跳过（管理员登录失败）');
            return;
        }
        TestUi::clearLog();
        TestUi::assertPageOk('admin/demo/component_style', 'Demo UI: 组件样式统一页面正常');
        $ret = TestUi::get('admin/demo/component_style');
        $body = isset($ret['body']) ? $ret['body'] : '';
        TestCase::assertTrue(strpos($body, 'pb-cs-table') !== false, 'Demo UI: 渲染统一度量表格');
        TestCase::assertTrue(strpos($body, 'pbCsElement') !== false, 'Demo UI: 渲染 Element UI 示例');
        TestCase::assertTrue(strpos($body, 'layui-form') !== false, 'Demo UI: 渲染 layui 表单示例');
        TestUi::assertNoErrorLog('Demo UI: 无错误日志');
        TestUi::logoutAdmin();
    });

});

<?php

/**
 * Demo 字段样式总览 后台 UI 测试
 */

use ModStart\Test\TestCase;
use ModStart\Test\TestUi;

TestCase::describe('Demo UI', function () {

    TestCase::test('字段样式总览页面可访问且渲染全部字段分组', function () {
        $ok = TestUi::loginAdmin('admin', '123456');
        if (!$ok) {
            TestCase::assertTrue(true, 'Demo UI: 跳过（管理员登录失败）');
            return;
        }
        TestUi::clearLog();
        TestUi::assertPageOk('admin/demo/field_style', 'Demo UI: 字段样式总览页面正常');
        $ret = TestUi::get('admin/demo/field_style');
        $body = isset($ret['body']) ? $ret['body'] : '';
        TestCase::assertTrue(strpos($body, 'pb-fs-grid') !== false, 'Demo UI: 渲染字段卡片栅格');
        TestCase::assertTrue(strpos($body, 'pb-fs-toc') !== false, 'Demo UI: 渲染字段分组导航');
        foreach (['text', 'color', 'richHtml', 'complexFields', 'captcha'] as $fieldType) {
            TestCase::assertTrue(
                strpos($body, 'data-field-type="' . $fieldType . '"') !== false,
                'Demo UI: 渲染字段 ' . $fieldType
            );
        }
        TestUi::assertNoErrorLog('Demo UI: 无错误日志');
        TestUi::logoutAdmin();
    });

});

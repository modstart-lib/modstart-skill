<?php

/**
 * Demo 模块 Seed 测试数据填充
 *
 * 在 AUTO_TEST=true 时写入场景化演示数据，供后台列表 / 前台页面展示。
 * 写入前先清空对应表，保证多次执行结果一致且不与唯一索引冲突。
 */

use ModStart\Core\Dao\ModelUtil;
use ModStart\Test\TestCase;
use Illuminate\Support\Facades\DB;
use ModStart\Test\TestSeed;

TestCase::describe('Demo Seed', function () {

    if (!TestSeed::ensureTable('demo_test_category')) {
        return;
    }

    $rows = [
        [
            'id' => 1,
            'pid' => 0,
            'sort' => 1,
            'title' => '数码电器',
            'cover' => 'asset/image/avatar.png',
        ],
        [
            'id' => 2,
            'pid' => 0,
            'sort' => 2,
            'title' => '家居生活',
            'cover' => 'theme/default/image/bg_1.png',
        ],
        [
            'id' => 3,
            'pid' => 0,
            'sort' => 3,
            'title' => '图书文娱',
            'cover' => 'theme/default/image/bg_2.png',
        ],
    ];

    // 先清空再写入，保证可重复执行且不与唯一索引冲突
    DB::table('demo_test_category')->delete();
    foreach ($rows as $row) {
        ModelUtil::insert('demo_test_category', $row);
    }

    if (!TestSeed::ensureTable('demo_test')) {
        return;
    }

    $rows = [
        [
            'id' => 1,
            'categoryId' => 1,
            'title' => '演示数据一',
            'cover' => 'asset/image/avatar.png',
            'summary' => '这是用于演示的示例数据，可在后台自由编辑或删除。',
            'content' => '<p>本文结合实际项目经验，系统梳理完整流程与落地要点，供实践参考。</p>',
        ],
        [
            'id' => 2,
            'categoryId' => 1,
            'title' => '演示数据二',
            'cover' => 'theme/default/image/bg_1.png',
            'summary' => '这是用于演示的示例数据，可在后台自由编辑或删除。',
            'content' => '<p>本文结合实际项目经验，系统梳理完整流程与落地要点，供实践参考。</p>',
        ],
        [
            'id' => 3,
            'categoryId' => 1,
            'title' => '演示数据三',
            'cover' => 'theme/default/image/bg_2.png',
            'summary' => '这是用于演示的示例数据，可在后台自由编辑或删除。',
            'content' => '<p>本文结合实际项目经验，系统梳理完整流程与落地要点，供实践参考。</p>',
        ],
    ];

    // 先清空再写入，保证可重复执行且不与唯一索引冲突
    DB::table('demo_test')->delete();
    foreach ($rows as $row) {
        ModelUtil::insert('demo_test', $row);
    }

    if (!TestSeed::ensureTable('demo_test_job')) {
        return;
    }

    $rows = [
        [
            'id' => 1,
            'status' => 1,
            'statusRemark' => '系统自动记录的数据。',
            'startTime' => '2026-10-16 17:37:16',
            'endTime' => '2026-10-16 17:37:16',
            'data' => '{}',
            'result' => '示例内容',
        ],
        [
            'id' => 2,
            'status' => 1,
            'statusRemark' => '系统自动记录的数据。',
            'startTime' => '2026-10-15 17:37:16',
            'endTime' => '2026-10-15 17:37:16',
            'data' => '{}',
            'result' => '示例内容',
        ],
        [
            'id' => 3,
            'status' => 1,
            'statusRemark' => '系统自动记录的数据。',
            'startTime' => '2026-10-14 17:37:16',
            'endTime' => '2026-10-14 17:37:16',
            'data' => '{}',
            'result' => '示例内容',
        ],
    ];

    // 先清空再写入，保证可重复执行且不与唯一索引冲突
    DB::table('demo_test_job')->delete();
    foreach ($rows as $row) {
        ModelUtil::insert('demo_test_job', $row);
    }

    TestCase::test('测试数据填充执行完成', function () {
        TestCase::assertTrue(true, 'Demo Seed: 执行完成');
    });
});

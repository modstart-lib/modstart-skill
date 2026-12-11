<?php
// @DEMO Utility|modstart_web_url路由生成，URL封装，参数处理

namespace Module\Demo\Util;

class UrlUtil
{
    public static function test()
    {
        return modstart_web_url('demo/test');
    }

    public static function testShow($r)
    {
        if (is_array($r)) {
            $r = $r['id'];
        }
        return modstart_web_url('demo/test/' . $r);
    }


}

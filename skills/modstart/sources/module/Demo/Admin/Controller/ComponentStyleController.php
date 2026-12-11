<?php

// @DEMO Admin Controller|System styles, Element UI and layui unified metrics preview

namespace Module\Demo\Admin\Controller;

use Illuminate\Routing\Controller;
use ModStart\Admin\Layout\AdminPage;
use ModStart\Core\Util\RenderUtil;
use ModStart\ModStart;

class ComponentStyleController extends Controller
{
    public function index(AdminPage $page)
    {
        // Element UI is only loaded on pages that need it, layui is loaded by
        // the admin layout on every page (see views/layout/frame.blade.php).
        ModStart::css('asset/vendor/element-ui/index.css');
        ModStart::js([
            'asset/vendor/vue.js',
            'asset/vendor/element-ui/index.js',
            'asset/entry/basic.js',
        ]);

        $html = RenderUtil::view('module::Demo.View.admin.component.style');

        return $page
            ->pageTitle('组件样式统一')
            ->append($html);
    }
}

<?php

// @DEMO 主题模块|Core|继承AbstractSiteTemplateProvider，定义模板标识和视图路径

namespace Module\BlogThemeDemo\Core;

use Module\Vendor\Provider\SiteTemplate\AbstractSiteTemplateProvider;

class CustomSiteTemplateProvider extends AbstractSiteTemplateProvider
{
    const NAME = 'demo';

    public function name()
    {
        return self::NAME;
    }

    public function title()
    {
        return '博客演示主题';
    }

    public function root()
    {
        return 'module::BlogThemeDemo.View';
    }

}

<?php
// @DEMO Provider|网站模板提供者实现，视图路径配置

namespace Module\CmsThemeDemo\Core;

use Module\Vendor\Provider\SiteTemplate\AbstractSiteTemplateProvider;

class CustomSiteTemplateProvider extends AbstractSiteTemplateProvider
{
    const NAME = 'CmsThemeDemo';

    public function name()
    {
        return self::NAME;
    }

    public function title()
    {
        return '主题Demo';
    }

    public function root()
    {
        return 'module::CmsThemeDemo.View';
    }

}

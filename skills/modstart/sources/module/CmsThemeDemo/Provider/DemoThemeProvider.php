<?php
// @DEMO Provider|主题提供者实现

namespace Module\CmsThemeDemo\Provider;

use Module\Cms\Provider\Theme\AbstractThemeProvider;

class DemoThemeProvider extends AbstractThemeProvider
{
    public function name()
    {
        return 'CmsThemeDemo';
    }
}
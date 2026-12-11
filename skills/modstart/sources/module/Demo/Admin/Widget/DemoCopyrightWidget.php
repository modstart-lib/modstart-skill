<?php
// @DEMO Admin Widget|AbstractWidget静态组件，view视图路径，Blade模板渲染

namespace Module\Demo\Admin\Widget;

use ModStart\Widget\AbstractWidget;

class DemoCopyrightWidget extends AbstractWidget
{
    protected $view = 'module::Demo.View.admin.widget.copyright';
}

<?php
// @DEMO Admin Widget|AbstractRawWidget原始组件，HasVueFileTrait单文件组件，HasRequestTrait请求处理，permit权限验证

namespace Module\Demo\Admin\Widget;

use ModStart\Admin\Auth\AdminPermission;
use ModStart\Core\Input\InputPackage;
use ModStart\Core\Input\Response;
use ModStart\ModStart;
use ModStart\Widget\AbstractRawWidget;
use ModStart\Widget\Traits\HasRequestTrait;
use ModStart\Widget\Traits\HasVueFileTrait;

class DevicesWidget extends AbstractRawWidget
{
    use HasVueFileTrait;
    use HasRequestTrait;

    /**
     * Deterministic demo value, keeps the chart stable within the same day
     * and range instead of reshuffling on every refresh.
     * @param string $seed
     * @param int $min
     * @param int $max
     * @return int
     */
    private function demoValue($seed, $min, $max)
    {
        return $min + (hexdec(substr(md5($seed), 0, 8)) % ($max - $min + 1));
    }

    public function contentRenderBefore()
    {
        ModStart::js('asset/vendor/echarts/echarts.all.js');
    }

    public function initParam()
    {
        return Response::tryGetData($this->request());
    }

    public function request()
    {
        $input = InputPackage::buildFromInput();
        $time = $input->getTrimString('time');
        $records = [];
        switch ($time) {
            case '30':
            case '7':
            default:
                foreach ([
                             'Android', 'iOS', 'Windows', 'macOS', 'Linux'
                         ] as $os) {
                    $records[] = [
                        'value' => $this->demoValue(date('Ymd') . '_devices_' . $time . '_' . $os, 10, 1000),
                        'name' => $os
                    ];
                }
                break;
        }
        return Response::generateSuccessData([
            'records' => $records,
            'time' => $time,
        ]);
    }

    public function permit()
    {
        return AdminPermission::permit('\Module\Demo\Admin\Controller\WidgetController@index');
    }


}

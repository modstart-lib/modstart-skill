<?php
// @DEMO Admin Widget|AbstractRawWidget原始组件，HasVueFileTrait单文件组件，HasRequestTrait请求处理，TimeUtil时间工具

namespace Module\Demo\Admin\Widget;

use ModStart\Admin\Auth\AdminPermission;
use ModStart\Core\Input\InputPackage;
use ModStart\Core\Input\Response;
use ModStart\Core\Util\TimeUtil;
use ModStart\ModStart;
use ModStart\Widget\AbstractRawWidget;
use ModStart\Widget\Traits\HasRequestTrait;
use ModStart\Widget\Traits\HasVueFileTrait;

class UsersWidget extends AbstractRawWidget
{
    use HasVueFileTrait;
    use HasRequestTrait;

    /**
     * Deterministic demo value: same day + same range always yields the same
     * series, so refreshing the dashboard does not reshuffle the chart.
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
        $endTs = strtotime(TimeUtil::todayStart());
        switch ($time) {
            case '365':
                $startTs = $endTs - 365 * 24 * 3600;
                break;
            case '30':
                $startTs = $endTs - 30 * 24 * 3600;
                break;
            case '7':
            default:
                $startTs = $endTs - 7 * 24 * 3600;
                break;
        }
        $seedPrefix = date('Ymd') . '_users_' . $time;
        $total = 0;
        for ($ts = $startTs; $ts <= $endTs; $ts += 24 * 3600) {
            $count = $this->demoValue($seedPrefix . '_day_' . $ts, 10, 300);
            $total += $count;
            $records[] = [
                'time' => date('Y-m-d', $ts),
                'value' => $count,
            ];
        }
        // Previous period total, used for the period-over-period delta.
        // Same number of buckets as the current period keeps the ratio fair.
        $prevTotal = 0;
        for ($ts = $startTs; $ts <= $endTs; $ts += 24 * 3600) {
            $prevTotal += $this->demoValue($seedPrefix . '_prev_' . $ts, 10, 300);
        }
        $delta = $prevTotal > 0 ? round(($total - $prevTotal) / $prevTotal * 100, 1) : 0;
        return Response::generateSuccessData([
            'records' => $records,
            'time' => $time,
            'total' => $total,
            'delta' => $delta,
        ]);
    }

    public function permit()
    {
        return AdminPermission::permit('\Module\Demo\Admin\Controller\WidgetController@index');
    }


}

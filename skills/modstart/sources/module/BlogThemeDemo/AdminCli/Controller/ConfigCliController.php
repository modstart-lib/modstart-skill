<?php

namespace Module\BlogThemeDemo\AdminCli\Controller;

use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Input;
use ModStart\Core\Input\Response;

class ConfigCliController extends Controller
{

    /**
     * @Api Blog演示主题 配置
     * @ApiDesc 不传参数时返回当前配置；传参时更新配置
     * @ApiMethod post
     * @ApiBodyParam BlogThemeDemo_HeaderBackground string BlogThemeDemo_HeaderBackground
     * @ApiBodyParam BlogThemeDemo_Logo string BlogThemeDemo_Logo
     * @ApiBodyParam BlogThemeDemo_Slogan string BlogThemeDemo_Slogan
     * @ApiBodyParam BlogThemeDemo_Footer string BlogThemeDemo_Footer
     */
    public function index()
    {
        $keys = ['BlogThemeDemo_HeaderBackground', 'BlogThemeDemo_Logo', 'BlogThemeDemo_Slogan', 'BlogThemeDemo_Footer'];
        $data = [];
        foreach ($keys as $key) {
            if (Input::has($key)) modstart_config()->set($key, Input::get($key));
            $data[$key] = modstart_config($key, '');
        }
        return Response::generateSuccessData($data);
    }
}
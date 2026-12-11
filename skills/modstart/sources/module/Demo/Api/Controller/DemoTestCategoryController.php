<?php

// @DEMO API Controller|树形数据接口，Util缓存调用，Response数据封装

namespace Module\Demo\Api\Controller;


use Illuminate\Routing\Controller;
use ModStart\Core\Input\Response;
use Module\Demo\Util\DemoTestCategoryUtil;

/**
 * Class TestCategoryController
 * @package Module\Demo\Api\Controller
 *
 * @Api 测试分类
 */
class DemoTestCategoryController extends Controller
{
    /**
     * @Api 获取所有测试分类
     * @ApiDesc 获取所有测试分类的列表及树形结构数据
     * @ApiMethod post
     * @ApiResponseData {
     *   "records":[
     *       {"id":1,"title":"分类1"},
     *       {"id":2,"title":"分类2"}
     *    ],
     *   "tree":[
     *       {
     *          "id":1,"title":"分类1",
     *          "_child":[
     *            {"id":3,"title":"分类1-1"}
     *          ]
     *       },
     *       {"id":2,"title":"分类2"}
     *    ]
     * }
     */
    public function all()
    {
        $data = [];
        $data['records'] = DemoTestCategoryUtil::all();
        $data['tree'] = DemoTestCategoryUtil::tree();
        return Response::generateSuccessData($data);
    }
}

<?php
// @DEMO API Controller|MemberLoginCheck认证接口，MemberUser::id会员ID，ModelUtil::get查询，Response::redirect重定向

namespace Module\Demo\Api\Controller;

use Illuminate\Routing\Controller;
use ModStart\Core\Dao\ModelUtil;
use ModStart\Core\Exception\BizException;
use ModStart\Core\Input\Response;
use ModStart\Core\Util\CRUDUtil;
use Module\Demo\Model\DemoTest;
use Module\Member\Auth\MemberUser;
use Module\Member\Support\MemberLoginCheck;

/**
 * @Api 开发示例程序
 */
class MemberDemoTestController extends Controller implements MemberLoginCheck
{
    /**
     * @Api 删除测试
     * @ApiDesc 删除当前登录会员自己的测试记录
     * @ApiMethod post
     * @ApiBodyParam id int required 测试ID
     * @ApiResponseData {
     *   "msg": "操作成功"
     * }
     */
    public function delete()
    {
        $record = ModelUtil::get(DemoTest::class, [
            'memberUserId' => MemberUser::id(),
            'id' => CRUDUtil::id(),
        ]);
        BizException::throwsIfEmpty('记录不存在', $record);
        // Demo test delete logic here
        // ModelUtil::delete(DemoTest::class, $record['id']);
        return Response::redirect(CRUDUtil::jsGridRefresh());
    }
}

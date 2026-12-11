<?php

namespace Module\Demo\AdminCli\Controller;

use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Input;
use ModStart\Core\Dao\ModelUtil;
use ModStart\Core\Exception\BizException;
use ModStart\Core\Input\Response;
use Module\AdminCli\AdminCli\CliCrud;

class GridTreeCliController extends Controller
{
    use CliCrud;

    /**
     * @Api 开发示例程序 列表
     * @ApiMethod post
     * @ApiBodyParam page int 页码
     * @ApiBodyParam pageSize int 每页数量
     * @ApiBodyParam keyword string 关键词
     */
    public function index()
    {
        return $this->paginateModel(\Module\Demo\Model\DemoTestCategory::class, 'title');
    }

    /**
     * @Api 开发示例程序 新增
     * @ApiMethod post
     * @ApiBodyParam pid string pid
     * @ApiBodyParam sort string sort
     * @ApiBodyParam title string title
     * @ApiBodyParam cover string cover
     */
    public function add()
    {
        $data = $this->modelInput(\Module\Demo\Model\DemoTestCategory::class);
        BizException::throwsIfEmpty('没有可写入的字段', $data);
        $id = ModelUtil::insert(\Module\Demo\Model\DemoTestCategory::class, $this->withRequiredDefaults(\Module\Demo\Model\DemoTestCategory::class, $data));
        $id = is_array($id) ? intval($id['id']) : intval($id);
        return Response::generateSuccessData(['id' => $id]);
    }

    /**
     * @Api 开发示例程序 编辑
     * @ApiMethod post
     * @ApiBodyParam id int required 记录ID
     * @ApiBodyParam pid string pid
     * @ApiBodyParam sort string sort
     * @ApiBodyParam title string title
     * @ApiBodyParam cover string cover
     */
    public function edit()
    {
        $id = intval(Input::get('id', 0));
        BizException::throwsIfEmpty('id不能为空', $id);
        BizException::throwsIfEmpty('记录不存在', ModelUtil::get(\Module\Demo\Model\DemoTestCategory::class, $id));
        $data = $this->modelInput(\Module\Demo\Model\DemoTestCategory::class);
        BizException::throwsIfEmpty('没有可更新的字段', $data);
        ModelUtil::update(\Module\Demo\Model\DemoTestCategory::class, $id, $data);
        return Response::generateSuccess();
    }

    /**
     * @Api 开发示例程序 删除
     * @ApiMethod post
     * @ApiBodyParam ids string required 记录ID，多个用逗号分隔
     */
    public function delete()
    {
        $ids = $this->parseIds();
        BizException::throwsIfEmpty('ids不能为空', $ids);
        ModelUtil::deleteIn(\Module\Demo\Model\DemoTestCategory::class, $ids);
        return Response::generateSuccess();
    }

    /**
     * @Api 开发示例程序 排序
     * @ApiMethod post
     * @ApiBodyParam ids string required 记录ID，按目标顺序用逗号分隔
     */
    public function sort()
    {
        $ids = $this->parseIds();
        BizException::throwsIfEmpty('ids不能为空', $ids);
        foreach ($ids as $index => $id) {
            ModelUtil::update(\Module\Demo\Model\DemoTestCategory::class, $id, ['sort' => $index + 1]);
        }
        return Response::generateSuccess();
    }
}

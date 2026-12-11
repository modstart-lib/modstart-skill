<?php

// @DEMO Admin Controller|字段样式总览，FieldManager 内置的表单字段逐组渲染，用于对照控件度量与状态

namespace Module\Demo\Admin\Controller;

use Illuminate\Routing\Controller;
use ModStart\Admin\Layout\AdminPage;
use ModStart\Core\Util\RenderUtil;
use ModStart\Core\Util\TreeUtil;
use ModStart\Field\AbstractField;
use ModStart\Field\Json;
use ModStart\Form\Form;
use Module\Demo\Model\DemoTestCategory;
use Module\Demo\Type\DemoType;

class FieldStyleController extends Controller
{
    public function index(AdminPage $page)
    {
        $form = Form::make('');

        $groups = $this->groups($form);
        $total = 0;
        foreach ($groups as $group) {
            $total += count($group['items']);
        }

        $html = RenderUtil::view('module::Demo.View.admin.component.fieldStyle', [
            'groups' => $groups,
            'total' => $total,
        ]);

        return $page
            ->pageTitle('字段样式总览')
            ->append($html);
    }

    /**
     * 渲染单个字段为卡片数据
     * @param AbstractField $field
     * @param string $key 字段类型标识（FieldManager 注册名）
     * @param string $note 用途说明
     * @param int $span 栅格占用列数：1 普通卡片，2 半行，3 整行
     * @param string $emptyHint 不渲染控件的字段（如隐藏域）的占位说明
     * @return array
     */
    private function item(AbstractField $field, $key, $note, $span = 1, $emptyHint = '')
    {
        $class = explode('\\', get_class($field));
        return [
            'key' => $key,
            'class' => end($class),
            'note' => $note,
            'span' => in_array($span, [1, 2, 3]) ? $span : 1,
            'emptyHint' => $emptyHint,
            'html' => $field->render(),
        ];
    }

    private function groups(Form $form)
    {
        return [
            [
                'title' => '文本与数字',
                'desc' => '单行文本、多行文本、密码与数值类控件，重点对照控件高度（2rem）、圆角（8px）与数值单位标签的对齐方式。',
                'items' => [
                    $this->item($form->text('text', '单行文本')->placeholder('请输入内容')->value('ModStart'), 'text', '单行文本，宽度撑满容器'),
                    $this->item($form->textarea('textarea', '多行文本')->placeholder('请输入多行内容')->value("第一行内容\n第二行内容"), 'textarea', '多行文本，高度随内容增长'),
                    $this->item($form->password('password', '密码')->placeholder('请输入密码')->value(''), 'password', '密码输入，内容以圆点显示'),
                    $this->item($form->number('number', '单行数字')->unit('件')->value(128), 'number', '数字输入，右侧单位与控件等高'),
                    $this->item($form->decimal('decimal', '单行小数')->value(12.5), 'decimal', '小数输入，保留小数位'),
                    $this->item($form->currency('currency', '单行货币')->value(1288), 'currency', '货币输入，按货币规则校验小数位'),
                    $this->item($form->percent('percent', '单行百分比')->value(65), 'percent', '百分比输入，带百分号'),
                    $this->item($form->numberRange('numberRange', '数字范围')->value(['min' => 20, 'max' => 80]), 'numberRange', '数字范围，两个控件与分隔符对齐'),
                    $this->item($form->period('period', '时间长度')->value('01:30:00'), 'period', '时分秒，单位文字居中于控件'),
                    $this->item($form->link('link', '链接')->value('https://modstart.com'), 'link', '链接选择，输入框 + 选择按钮'),
                    $this->item($form->tags('tags', '标签')->tags(['design' => '设计', 'frontend' => '前端'])->value(['design', 'frontend']), 'tags', '标签输入，标签块与控件同高'),
                    $this->item($form->text('textLongLabel', '较长的字段标签（超过一行时会换行）')->value(''), 'text', '标签换行后首行与控件保持水平对齐'),
                ],
            ],
            [
                'title' => '日期与时间',
                'desc' => '日期类控件使用 layui 日期选择器，统一后与其它控件同高、同圆角、同描边。',
                'items' => [
                    $this->item($form->date('date', '日期')->value('2026-11-19'), 'date', '日期选择，点击弹出日期面板'),
                    $this->item($form->datetime('datetime', '日期时间')->value('2026-11-19 10:30:00'), 'datetime', '日期时间选择，面板带时间列'),
                    $this->item($form->time('time', '时间')->value('10:30'), 'time', '时间选择，只选时分'),
                ],
            ],
            [
                'title' => '选择与开关',
                'desc' => '单选、复选、下拉、多选、树、级联、穿梭框等选择类控件，重点对照下拉面板与选项的高度、选中态描边。',
                'items' => [
                    $this->item($form->switch('switch', '开关')->value(true), 'switch', '开关，选中态使用主色'),
                    $this->item($form->radio('radio', '单选')->optionType(DemoType::class)->value(DemoType::VALUE_A), 'radio', '单选按钮组'),
                    $this->item($form->checkbox('checkbox', '复选')->optionType(DemoType::class)->value([DemoType::VALUE_A]), 'checkbox', '复选框组'),
                    $this->item($form->select('select', '下拉')->optionType(DemoType::class)->value(DemoType::VALUE_A), 'select', '下拉选择，面板与控件同宽'),
                    $this->item($form->select('selectSearch', '下拉搜索')->optionType(DemoType::class)->selectSearch(true), 'select', '下拉选择 + 搜索输入'),
                    $this->item($form->multiSelect('multiSelect', '多选下拉')->optionType(DemoType::class)->value([DemoType::VALUE_A, DemoType::VALUE_B]), 'multiSelect', '多选下拉，选中项以标签展示'),
                    $this->item($form->type('type', '类型')->type(DemoType::class)->value(DemoType::VALUE_A), 'type', '类型选择，按类型枚举渲染'),
                    $this->item($form->tree('tree', '树')->tree(TreeUtil::modelToTree(DemoTestCategory::class, ['title' => 'title'])), 'tree', '树形选择，可展开收起', 2),
                    $this->item($form->cascader('cascader', '级联选择')->nodes([
                        ['id' => 1, 'pid' => 0, 'sort' => 1, 'title' => '数码电器'],
                        ['id' => 2, 'pid' => 1, 'sort' => 1, 'title' => '手机通讯'],
                        ['id' => 3, 'pid' => 1, 'sort' => 2, 'title' => '电脑办公'],
                        ['id' => 4, 'pid' => 0, 'sort' => 2, 'title' => '家居生活'],
                    ]), 'cascader', '级联选择，逐级展开'),
                    $this->item($form->transfer('transfer', '穿梭框')->optionType(DemoType::class), 'transfer', '穿梭框，左右两栏等宽', 2),
                    $this->item($form->selectRemote('selectRemote', '远程下拉')->server(modstart_admin_url('demo/form_field/server/selectRemote')), 'selectRemote', '远程下拉，输入关键词后请求接口'),
                    $this->item($form->areaChina('areaChina', '中国地区'), 'areaChina', '省市区级联选择（需安装 Area 模块）'),
                ],
            ],
            [
                'title' => '颜色与图标',
                'desc' => '颜色选择、图标选择与评分，控件与普通输入框共用同一套高度与圆角。',
                'items' => [
                    $this->item($form->color('color', '网站主色调')->value('#FC5009'), 'color', '输入框直接显示色号与颜色，右侧白色按钮打开取色面板'),
                    $this->item($form->icon('icon', '图标')->value('iconfont icon-home'), 'icon', '图标选择，输入框 + 选择按钮'),
                    $this->item($form->rate('rate', '评分')->value(4), 'rate', '评分，默认 10 星，可用 maxValue 调整'),
                ],
            ],
            [
                'title' => '文件与媒体',
                'desc' => '上传类控件，重点对照上传按钮、已有文件预览块与空态的尺寸一致性。',
                'items' => [
                    $this->item($form->image('image', '单图')->value('/asset/image/avatar.png'), 'image', '单图上传，已选状态显示封面'),
                    $this->item($form->files('files', '多文件')->value(['/asset/image/qrcode-demo.png']), 'files', '多文件上传，文件以列表展示', 2),
                    $this->item($form->file('file', '单文件')->value('/asset/image/qrcode-demo.png'), 'file', '单文件上传，已选状态显示文件名'),
                    $this->item($form->images('images', '多图')->value(['/asset/image/avatar.png', '/asset/image/qrcode-demo.png']), 'images', '多图上传，网格展示'),
                    $this->item($form->fileTemp('fileTemp', '临时文件'), 'fileTemp', '临时文件上传，不写入文件库'),
                    $this->item($form->imagesTemp('imagesTemp', '临时多图'), 'imagesTemp', '临时多图上传，不写入文件库'),
                    $this->item($form->audio('audio', '单音频'), 'audio', '音频上传与试听'),
                    $this->item($form->video('video', '单视频'), 'video', '视频上传与预览'),
                ],
            ],
            [
                'title' => '内容编辑',
                'desc' => '富文本、Markdown、代码与 JSON 类编辑器，工具栏与编辑区应同宽、同圆角，并与上下字段保持一致的横向留白。',
                'items' => [
                    $this->item($form->richHtml('richHtml', '富文本')->value('<p>富文本内容，支持图文混排。</p>'), 'richHtml', '富文本编辑器（UEditor，工具条为组件原生样式）', 3),
                    $this->item($form->markdown('markdown', 'Markdown')->value("# 标题\n\n正文内容，支持 Markdown 语法。"), 'markdown', 'Markdown 编辑器', 3),
                    $this->item($form->code('code', '代码')->language('php')->value("<?php\n\necho 'Hello ModStart';"), 'code', '代码编辑器，带语法高亮', 3),
                    $this->item($form->json('json', 'JSON')->value(['name' => 'ModStart', 'version' => '6.1.0']), 'json', 'JSON 编辑与校验', 3),
                    $this->item($form->json('jsonApi', '接口请求')->jsonMode(Json::MODE_API), 'json', '接口请求配置（Json::MODE_API）', 3),
                    $this->item($form->jsonIdItems('jsonIdItems', 'ID 列表')
                        ->selectUrl(modstart_admin_url('demo/form_field/server/jsonIdItemsSelect'))
                        ->previewUrl(modstart_admin_url('demo/form_field/server/jsonIdItemsPreview')), 'jsonIdItems', 'ID 列表，按 ID 拉取预览数据', 3),
                    $this->item($form->keyValueList('keyValueList', '键值对')->value([['k' => 'color', 'v' => '#FC5009']]), 'keyValueList', '键值对列表，可增删排序', 3),
                    $this->item($form->values('values', '值列表')->value(['第一项', '第二项']), 'values', '有序值列表，可增删排序', 3),
                ],
            ],
            [
                'title' => '复合与结构',
                'desc' => '由多个子字段组成的复合字段，子字段沿用同一套控件样式，重点对照子表头与子控件的对齐。',
                'items' => [
                    $this->item($form->complexFields('complexFields', '复杂字段组')->fields([
                        ['name' => 'enable', 'title' => '开关', 'type' => 'switch', 'defaultValue' => false, 'tip' => ''],
                        ['name' => 'title', 'title' => '文本', 'type' => 'text', 'defaultValue' => '示例文本', 'tip' => ''],
                        ['name' => 'number', 'title' => '数字', 'type' => 'number', 'defaultValue' => 10, 'tip' => ''],
                        ['name' => 'slider', 'title' => '滑块', 'type' => 'slider', 'defaultValue' => 1, 'min' => 1, 'max' => 5, 'step' => 1, 'tip' => ''],
                    ]), 'complexFields', '复杂字段组，子字段固定组合', 3),
                    $this->item($form->complexFieldsList('complexFieldsList', '字段组列表')->fields([
                        ['name' => 'title', 'title' => '文本', 'type' => 'text', 'defaultValue' => '', 'tip' => ''],
                        ['name' => 'number', 'title' => '数字', 'type' => 'number', 'defaultValue' => 0, 'tip' => ''],
                        ['name' => 'link', 'title' => '链接', 'type' => 'link', 'defaultValue' => '', 'tip' => ''],
                    ])->defaultValue([
                        ['title' => '示例条目', 'number' => 2, 'link' => 'https://modstart.com'],
                    ]), 'complexFieldsList', '可增删的复合字段组', 3),
                    $this->item($form->dynamicFields('dynamicFields', '动态字段'), 'dynamicFields', '运行时定义字段名称与类型（初始为空）', 3),
                    $this->item($form->manyRelation('manyRelation', '多选关联')->groupTags([
                        ['title' => '数码电器', '_child' => [['id' => 1, 'title' => '手机通讯'], ['id' => 2, 'title' => '电脑办公']]],
                        ['title' => '家居生活', '_child' => [['id' => 3, 'title' => '家具'], ['id' => 4, 'title' => '家纺']]],
                    ])->value([1, 3]), 'manyRelation', '分组多选，按分组勾选关联项', 3),
                ],
            ],
            [
                'title' => '展示与辅助',
                'desc' => '只读展示、原生 HTML 与辅助控件。这类字段没有输入态，但同样需要与表单其它行保持相同的行高与标签对齐。',
                'items' => [
                    $this->item($form->display('display', '只读展示')->content('<span class="ub-tag">展示内容</span>'), 'display', '只读展示，不参与提交'),
                    $this->item($form->html('html', 'HTML')->html('<div class="ub-alert">原生 HTML 片段，由字段直接输出</div>'), 'html', '原生 HTML 输出'),
                    $this->item($form->raw('raw', '原始内容')->value('<span class="ub-tag success">原始 HTML</span>'), 'raw', '原样输出，不做转义'),
                    $this->item($form->button('button', '按钮')->onClickJsFunction('function(){MS.dialog.tipSuccess("按钮点击")}'), 'button', '表单内按钮，可绑定点击脚本'),
                    $this->item($form->captcha('captcha', '验证码')->url(modstart_admin_url('login/captcha'))->placeholder('请输入验证码'), 'captcha', '图形验证码，输入框 + 图片'),
                    $this->item($form->hidden('hidden', '隐藏域')->value('hidden-value'), 'hidden', '隐藏域，不显示控件', 1, '该字段只输出隐藏的表单项，页面上不渲染任何控件'),
                    $this->item($form->id('id', 'ID')->value(1001), 'id', 'ID 字段，只读文本'),
                    $this->item($form->custom('custom', '自定义字段')->value(['key' => 'value']), 'custom', '自定义渲染，默认以 JSON 编辑', 3),
                    $this->item($form->customField('customField', '自定义类型'), 'customField', '运行时选择子类型（文本/单选/文件）', 3),
                ],
            ],
        ];
    }
}

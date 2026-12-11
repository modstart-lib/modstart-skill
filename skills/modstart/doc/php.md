# PHP开发规范

## 基本语法标准
- 当前环境：PHP 5.6，禁止使用 PHP 7+ 语法特性。
- **禁止使用**：`??`、类型提示（如 `function foo(): string`）、标量提示、箭头函数（`fn()`）、空安全运算符（`?->`）、
  `str_starts_with()` / `str_contains()` / `str_ends_with()` / `array_is_list()`（兼容写法见根目录 `AGENTS.md`「PHP 版本兼容」）。
- 使用 `isset()`、`switch/if-elseif` 等传统方式进行处理。

## PHP 5.6 高频坑（必读）
- ⚠️ **`array_column()` 不支持对象数组**：对 `array` of objects 调用会返回空数组或报错，改用 `array_map(function ($o) { return $o->Field; }, $rows)`。
- ⚠️ **PHP 保留字不能作方法名 / 常量名 / 类名**（`default`、`list`、`class`、`new`、`print` 等），否则报 `PHP Parse error`；改用 `value()` / `getDefault()` 之类的名字。
- ⚠️ **`@php ... @endphp` 在 Blade 中不可用**（Laravel 5.1），模板内嵌 PHP 一律用 `<?php ... ?>`。
- ⚠️ **配置读写统一用 `modstart_config()`**：读数组型配置必须传第二个参数 `[]`（`modstart_config('Xxx_Features', [])`），否则拿到的是 JSON 字符串、`foreach` 直接报错；默认值集中放模块的 `Core/CustomThemeConfig.php` 并在 `boot()` 里 `ensure()` 补种（`->defaultValue()` 只填表单、不写库）。

- **类引用**：始终在文件顶部用 `use` 导入类，禁止在代码中使用完整命名空间路径（如 `\ModStart\Core\Util\StrUtil::mbLimit()`），仅在命名冲突时例外。
- 配置键必须以 `ModuleName_` 为前缀（PascalCase 模块名 + 下划线），如 `PayUnifiedClient_Enable`、`PayUnifiedClient_ServerUrl`。
- **禁止**使用小驼峰拼接方式（如 `payUnifiedClientEnable`）。

## Provider NAME 命名规范
- `AbstractXxxProvider` 子类的 `const NAME` 必须使用 **PascalCase**（大写驼峰），如 `PayUnifiedClient`、`AlipayQr`。
- **禁止**使用 snake_case（如 `pay_unified_client`）或 camelCase（如 `alipayQr`）。

## 控制器 (Controller) 开发
- **方法命名**：小写字母开头的驼峰命名法（如 `index()`，`gridList()`）。
- **API 封装复用**：Web 控制器方法逻辑**必须**封装到对应的 API 控制器中，Web 方法仅调用并渲染视图以保证接口复用。
- CRUD 开发通常使用 Grid/Form 控制器。
- 模块配置使用 AdminConfigBuilder 或 FormConfigBuilder。

### 后台字段渲染（Grid / Form / Detail）

- 渲染模式常量只有 `GRID` / `FORM` / `DETAIL`（`ModStart\Field\Type\FieldRenderMode`）；查看页为 `DETAIL`，**没有 `SHOW`**，用前先打开该类核对，禁止按名字猜。
- `hookRendering` 回调返回 `AutoRenderedFieldValue::make($html)` 表示「自定义这个字段的值」，框架仍会套用字段模板（详情页保留标签与值区）；**直接返回字符串会整行替换掉模板**，详情页只剩一个没有标签的值。
- 正确写法（照抄现有实现，如 `module/ModStart/Admin/Controller/ModuleWishController.php`）：

```php
$builder->text('appId', '应用')
    ->hookRendering(function (AbstractField $field, $item, $index) {
        switch ($field->renderMode()) {
            case FieldRenderMode::GRID:
            case FieldRenderMode::DETAIL:
                return AutoRenderedFieldValue::make(htmlspecialchars($title) . ' <span class="ub-text-muted">(#' . $item['appId'] . ')</span>');
        }
    });
```

- 错误写法：`return $html;`（裸字符串）、`FieldRenderMode::SHOW`（不存在的常量，PHP 8 直接抛 `FieldRenderError`）。
- ⚠️ **渲染异常必须抛 5xx，禁止静默兜底**：字段 / Grid / Detail / Widget 渲染失败会抛异常（`AbstractField::renderView` 不再把错误文本当内容返回），请求变成 5xx 后进入异常日志与 `ERROR_REPORT_URL` 报警；**不要**在业务代码里 `try/catch` 包住字段渲染再返回错误文本，那会让坏数据永远藏在 200 页面里。

## API 控制器开发规范
- **输入获取**：所有 API 控制器必须使用 `InputPackage::buildFromInput()` 获取输入，禁止直接使用 `app(\Illuminate\Http\Request::class)->input()` 或 `request()->input()`。
- **响应方法**：成功返回数据使用 `Response::generateSuccessData($data)`，成功无数据使用 `Response::generateSuccess()`，失败使用 `Response::generate(-1, '错误信息')`。禁止直接使用 `Response::json()`。
- **字段命名**：请求参数和响应字段统一使用小驼峰（如 `apiKey`、`apiToken`），禁止使用蛇形（如 `api_key`、`api_token`）。

## 接口文档注解
- 使用注解可在模块打包时生成接口文档（解析器见 `module/ModuleDeveloper/Util/ModuleApiDocUtil.php`）。
- **禁止**在接口方法注释中编写 `@return`、`@throws`、`@param` 等 phpdoc 注解，仅使用以下 `@Api*` 接口文档注解。
- 控制器类上加 `@Api 模块名`（分组名），方法上加 `@Api 接口名`。
- 接口说明使用 `@ApiDesc 接口说明`。
- HTTP 方法使用 `@ApiMethod post|get`（默认 `post`），禁止使用 `@POST`/`@GET` 替代。
- 请求参数注解（均可重复使用）：
  - `@ApiBodyParam 参数名 类型 参数说明`：请求体参数（JSON/formData 均可用）
  - `@ApiQueryParam 参数名 类型 参数说明`：URL Query 参数
  - `@ApiHeadParam 参数名 类型 参数说明`：请求头参数
  - 必填参数在说明前加 `required` 标记（如 `@ApiBodyParam id int required 用户ID`）
- 响应数据使用 `@ApiResponseData { ... }` 包裹 JSON 示例（字段名必须加双引号）。
- 业务错误码使用 `@ApiResponseCode 错误码 错误说明`。
- 类注释统一格式（可选 `@package`）：
```php
/**
 * Class NewsController
 * @package Module\News\Api\Controller
 * @Api 新闻
 */
```
- 方法注释统一格式：
```php
/**
 * @Api 新闻分页
 * @ApiMethod post
 * @ApiBodyParam search.categoryId int required 新闻分类ID
 * @ApiBodyParam keywords string 关键词
 * @ApiResponseData {
 *   "total": 1,
 *   "page": 1,
 *   "pageSize": 10,
 *   "records": [
 *     {
 *       "id": 1,
 *       "title": "标题"
 *     }
 *   ]
 * }
 */
public function paginate() {}
```

## 工具类 (Util)
- **无状态的工具类/静态方法**统一放在 `app/Util/` 目录下（命名空间 `App\Util`），**禁止**在 `app/Web/Service/` 下创建 Service 类。Service 层仅用于有状态或需要依赖注入的业务逻辑。
- 数据库操作**必须**使用 `ModelUtil`。
- **禁止**传字符串表名（如 `ModelUtil::get('pay_order', ...)`），**必须**传入 Model 类引用（如 `ModelUtil::get(PayOrder::class, ['id'=>1])`），所有 `get`、`insert`、`update`、`delete`、`deleteIn`、`exists`、`model` 等方法均适用；封装了表名参数的辅助方法（`paginateModel`、`modelInput`、`withRequiredDefaults` 等）同样必须传 `Model::class`。
- 表没有对应 Model 时，**先在模块 `Model/` 下补一个最小模型**（`class Xxx extends Model { protected $table = 'xxx'; }`）再写业务，禁止为图省事直接拼字符串表名。
- 多利用系统内置的 CacheUtil，TreeUtil，等，优先复用 `ModStart\Core\Util\*` 中类库。
- **缓存**：统一使用 `Module\Vendor\Util\CacheUtil`（`remember($key, $seconds, $callback)`、`forget($key)` 等），**禁止**直接使用 Laravel 原生 `Illuminate\Support\Facades\Cache`。
- **业务异常**：统一使用 `BizException::throws()` / `BizException::throwsIf()` / `BizException::throwsIfEmpty()` / `BizException::throwsIfResponseError()`，严禁使用原生的 `try-catch` 做业务级错误拦截。
  - 当需要返回 404/403/500 等指定 HTTP 状态码时（常见于前台页面记录不存在），通过第三个参数传入 `['statusCode' => 404]`，异常处理器会自动渲染对应的错误页面（非 AJAX 请求）或返回 JSON 错误（AJAX 请求）：
  ```php
  // 记录不存在 → 返回 404 页面
  BizException::throwsIfEmpty('资源不存在', $record, ['statusCode' => 404]);
  // 条件触发 → 返回 404 页面
  BizException::throwsIf('页面不存在', !$accessible, ['statusCode' => 404]);
  // 直接抛出带状态码
  BizException::throws('参数错误', ['statusCode' => 404]);
  ```
  支持的状态码：`403`、`404`、`500`。
- **字符串截取**：插入数据库前若需限制字符串长度，**必须**使用 `StrUtil::mbLimit($value, $limit)` 进行截取，禁止直接使用 `mb_substr()`。
- **字符串长度校验**：需要"超长报错"而非截断时，直接内联 `BizException::throwsIf('错误信息', mb_strlen($value) > $limit)`，禁止封装多余的私有校验方法（避免过度封装）。

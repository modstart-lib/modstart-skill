# CLI 接口开发规范（AdminCli）

适用：模块通过 `/{adminPath}/cli/*` 暴露的后台管理接口（`module/<Module>/AdminCli` + `AdminCli` 框架）。

定位：CLI 凭证 = 「某个管理员 + 一组授权接口」的自动化钥匙。鉴权**不依赖后台角色/权限规则**，创建凭证时在树状接口列表中勾选可调用的接口，运行时按接口 key 精确匹配，默认拒绝（fail-closed）。

## 1. 三件套必须一一对应

```
module/<Module>/AdminCli/
├── Controller/XxxCliController.php   # 控制器（@Api 注解 + 真实逻辑）
├── routes.php                        # 路由（相对 {adminPath}/cli）
└── api.json                          # 接口 schema（供 CLI / AI 发现与授权树）
```

`routes.php` 的每条路由、控制器公开方法、`api.json` 条目必须一一对应：

- 路由未在 `api.json` 声明 `url` → 拒绝（`CLI 接口未登记，禁止访问`）
- 凭证未勾选该接口 → 拒绝（`CLI 凭证无权访问该接口`）
- `api.json` 的 `key` 必须全局唯一，作为凭证授权的唯一标识

新增或修改后台接口后，同步更新三件套，否则等于没有接口可用。

## 2. 控制器

```php
<?php
namespace Module\News\AdminCli\Controller;

use Illuminate\Routing\Controller;
use ModStart\Admin\Auth\Admin;
use ModStart\Admin\Auth\AdminPermission;
use ModStart\Core\Dao\ModelUtil;
use ModStart\Core\Input\Response;
use Module\AdminCli\AdminCli\CliCrud;
use Module\News\Model\News;

class NewsCliController extends Controller
{
    use CliCrud;

    public function add()
    {
        AdminPermission::demoCheck();          // 演示站禁止写操作
        $data = $this->modelInput(News::class, ['id', 'created_at', 'updated_at'], ['title', 'content']);
        $id = ModelUtil::insert(News::class, $this->withRequiredDefaults(News::class, $data));
        Admin::addInfoLog(Admin::id(), 'CLI 新增资讯', ['ID' => $id]);   // 审计
        return Response::generateSuccessData(['id' => $id]);
    }
}
```

规则：

- **不再使用 `permissionMap()` / `CliPermission`**：接口授权完全由凭证的 `apis` 决定，控制器只负责业务与审计。
- 写方法第一行 `AdminPermission::demoCheck();`；写操作必须 `Admin::addInfoLog(...)` 记审计。
- **传模型类，禁止字符串表名**：`ModelUtil::*`、`paginateModel()`、`modelInput()`、`withRequiredDefaults()` 一律传 `\Module\X\Model\Xxx::class`；模块没有对应 Model 时，先在 `Model/` 补最小模型（`class Xxx extends Model { protected $table = 'xxx'; }`）再写业务。
- 会员等已有业务 Util 的模型，走 `MemberUtil` 等现有实现（密码加密、唯一性校验），不要用 `modelInput` 直接拼字段。
- 敏感操作（如删除日志）如需限制为创始人，可在控制器内用 `AdminPermission::isFounder(Admin::id())` 判断；如需限制整个接口，用 `api.json` 的 `founderOnly`。

## 3. routes.php

- 相对 `{adminPath}/cli` 注册，如 `$router->match(['post'], 'news/index', 'NewsCliController@index');`
- 路由首段统一为模块 snake 名：`/cli/news/index`、`/cli/pay_center/pay_order/index`。
- 返回 HTML 页面的接口（`show` 详情、登录页、`dashboard`、`export` 等）不要暴露为 CLI 接口。

## 4. api.json

```json
{
  "module": "News",
  "title": "新闻资讯",
  "apis": [
    {
      "key": "news.index", "title": "新闻资讯 列表", "method": "post", "url": "news/index",
      "scope": "news.read",
      "params": [{ "name": "page", "type": "int", "required": false, "desc": "页码" }]
    }
  ]
}
```

- `key` 必须全局唯一，是凭证授权树上勾选的节点 ID。
- `scope` 仅作为接口分类元数据保留，不参与授权。
- `founderOnly: true`：后台没有可授权规则的接口（如 `MemberApiKey`、`PayUnifiedClient`）专用，中间件强制创始人校验，非创始人的授权树与 `api_list` 中都不展示。
- `params` 必须与控制器实际可写字段一致：被拒绝的字段不要写进 `params`，否则 CLI / AI 按文档传参会收到「以下参数不允许通过 CLI 写入」。
- 同一个 `url` 不要出现两条（授权按 url 命中第一条）。

## 5. 列表接口：必须脱敏

- 优先显式传字段白名单：`paginateModel($model, $keywordField, $where, $columns)`。
- 不传白名单时按列名默认剔除敏感列：`password` / `passwordSalt` / `passwd` / `secret` / `appSecret` / `apiKey` / `privateKey` / `sessionKey` / `accessToken` / `refreshToken` / `openid` / `unionid` / `idCard` / `bankCard` / `realname`（含 `No` / `Number` 变体）。
- 禁止直接返回模型全字段（会员、订单、支付、密钥类表尤其危险）。
- 裸 `key` / `token` 这类通用列名不在默认规则内，凡带凭证语义的列必须在模块侧白名单排除（参考 AIGCPanel 的 `LAUNCHER_KEY`）。

## 6. 写接口：白名单 + 显式报错

- `modelInput($model, $exclude, $allow)`：资金 / 订单类表（表名含 `money|order|pay|charge|cash|balance|wallet|finance|bill|refund|withdraw|credit|coin`）**必须传 `$allow`**。
- `password` / `passwordSalt` / `passwd` / `remember_token` 永远不允许通过通用输入写入（改密走专用接口并校验原密码）。
- 只有 `$allow` 声明的字段可写；客户端传了被拒字段时抛 `BizException`（「以下参数不允许通过 CLI 写入: xxx」），**禁止静默丢弃**。
- 金额 / 状态 / 统计类字段（`money|amount|price|fee|status|count|...`）默认只在后台页面维护；确需 CLI 写入时在 `$allow` 显式声明，并在 `@ApiDesc` 说明用途。
- 新增记录用 `withRequiredDefaults($model, $data)` 补齐 NOT NULL 且无默认值的字段，避免 MySQL 严格模式下 500。

## 7. 凭证与授权（框架侧，模块无需实现）

- 只接受 `admin-cli-key` 请求头，禁止 URL / 请求体传凭证（避免进访问日志与 Referer）。
- 服务端只保存 sha256，明文仅创建时展示一次；列表前缀由摘要派生。
- 创建凭证时以**树状结构**勾选接口：各模块 → 具体接口；必须显式勾选至少一个接口，**不允许 `*` / 「全部接口」授权**；保存为 `admin_cli_token.apis`（逗号分隔的接口 key）。仅创始人可创建凭证，避免普通管理员自助提权。
- 每次请求复验撤销 / 过期状态，并按 `apis` 精确校验当前接口；不再检查后台角色与 `*Manage` 规则。
- 后台面板 Cookie 不能单独访问 CLI 接口；CLI 请求使用 array session driver，不写会话文件、不下发 Cookie（完全无状态）。
- 凭证运行时严格按 `apis` 中的接口 key 匹配，`apis` 为空或接口未勾选一律拒绝；不提供 login / logout 服务端接口。
- 凭证由 CSPRNG 生成，默认 90 天有效，列表页自动清理过期 / 撤销超过 30 天的记录。

## 8. 测试

- 每个新增 CLI 接口至少一条正向用例（凭证已勾选该接口），断言 `code=0` 且返回字段符合白名单。
- 鉴权 / 安全类用例**允许并要求**负向：无凭证、凭证失效 / 撤销、未授权接口、`founderOnly` 拒绝。
- 改动 `api.json` / 授权逻辑后执行：`"$PHP_BIN" artisan modstart:seed-test --module=<Module> --phase=api`。

## 9. 提交前检查清单

- [ ] `routes.php` / 控制器方法 / `api.json` 三者一致，`key` 全局唯一
- [ ] 写方法有 `AdminPermission::demoCheck()` 与 `Admin::addInfoLog()`
- [ ] 列表接口显式白名单，或确认默认脱敏覆盖所需字段
- [ ] 写接口传 `$allow`，被拒字段显式报错
- [ ] `ModelUtil::*` / `paginateModel` / `modelInput` / `withRequiredDefaults` 全部传 `Model::class`，没有模型先补 Model
- [ ] `founderOnly` 只用于确实无规则的后台接口
- [ ] `params` 与实际可写字段一致
- [ ] 正向 + 未授权用例已补，`--phase=api` 通过

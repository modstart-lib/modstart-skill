# 模块开发规范

ModStart 模块核心理念：示例驱动开发、约定优于配置、简单优先。

## 项目结构
- `/README.md`：模块集成说明（必备，其他系统集成先读此文件；内容多时作索引）
- `/Docs/manual`：随包发布的集成手册（README 索引指向这里）
- `/Docs/doc`：模块市场文档（发布时上传市场，不进安装包）
- `/Docs/module`：模块市场介绍（`content.md`）与预览图清单（`preview.md` / `mobilePreview.md`）
- `/Admin`：后台管理控制器和路由
- `/Web`：前端控制器和路由
- `/Api`：API 控制器和路由（`Api/routes.php` 自动加载，`Api/Controller/` 存放控制器，命名空间 `\Module\{Name}\Api\Controller`）
- `/OpenApi`：OpenApi 控制器和路由（`OpenApi/routes.php` 自动加载，同理）
- `/AdminCli`：CLI 管理接口（`Controller/` + `routes.php` + `api.json`），委托后台 Admin Controller，统一挂载到 `/{adminPath}/cli/*`
- `/Core`：模块服务提供者（仅在需要注册菜单、事件等时创建，**路由无需在此注册**）
- `/Model`：数据库模型（只包含表属性）
- `/Migrate`：数据库迁移（`public function down()` 方法体必须留空，禁止放任何回滚逻辑，避免误操作导致数据丢失）；文件名使用 `{日期}_{序号}_{表名}_{操作}` 格式（如 `2025_05_18_000000_create_pay_unified_app.php`、`2025_05_18_000001_pay_unified_order_add_return_url.php`），类名为文件名去掉日期序号后的 PascalCase（如 `CreatePayUnifiedApp`、`PayUnifiedOrderAddReturnUrl`）；**禁止**使用匿名类（`return new class`）、**禁止**使用 `class_exists` 守卫包裹类定义（会导致 Laravel Migrator 无法解析类名）
  - **表前缀**：迁移里执行原生 SQL 时禁止硬编码裸表名，必须拼接 `ModStart\Core\Dao\ModelManageUtil::table('表名')`（返回「前缀 + 表名」）或改用 `Schema::` 门面（`Schema::hasTable` / `Schema::table` 自动加前缀，无需手工处理）；本地 `.env` 的 `DB_PREFIX` 常为空、裸表名在本地能跑通，线上配置了前缀会改错表或直接报错（示例见 `module/Corp/Migrate/2015_12_22_221028_create_corp.php`）。
    - 错误：``DB::statement('ALTER TABLE `news` MODIFY `content` MEDIUMTEXT NULL');``（裸表名，有前缀的环境会改错表或失败）
    - 正确：``DB::statement('ALTER TABLE `' . ModelManageUtil::table('news') . '` MODIFY `content` MEDIUMTEXT NULL');``
    - 正确：`Schema::hasTable('news')` / `Schema::table('news', function ($table) { ... })`（门面自动加前缀）
- `/View`：Blade 模板
- `/Util`：模块工具类

## 路由注册规范
- **`module/*/Api/routes.php`**：框架自动加载，前缀 `api`，中间件 `api.bootstrap + api.session`，控制器命名空间 `\Module\{Name}\Api\Controller`，路由内可通过短名称引用控制器（如 `ApiController@fetch`）。
  - 若接口需要**无状态**（外部服务器调用、无需 Session），在路由组内叠加 `StatelessRouteMiddleware`。
  - 若接口需要**会员认证**，在路由组内叠加 `ApiAuthMiddleware`。
- **`module/*/OpenApi/routes.php`**：框架自动加载，前缀 `open_api`，中间件 `openApi.bootstrap`。
- **`app/Module/routes.php`** / **`app/Api/routes.php`**：系统级路由，**不要**将模块路由放到这里。
- **`Core/ModuleServiceProvider.php`**：仅用于注册 AdminMenu、MemberMenu、事件监听等，**不要**在此注册路由。
- **路由目标自检**：新增 / 删除 / 改名控制器方法，或调整 `Admin/routes.php`、后台菜单 `url` 后，执行 `"$PHP_BIN" vendor/modstart/modstart/scripts/route-target-smoke.php`（校验路由与后台菜单指向的 `Class@method` 是否存在；默认只查本次改动涉及的模块，改动核心自动全量，`--all` 强制全量，`--module=Xxx` 指定模块；退出码 1 表示有失效入口）；`test/biz/RouteTarget.php` 会在 `seed-test` 中做全量校验。

## CLI 接口规范（AdminCli）

详细规范见 `cli.md`，以下为必须遵守的要点：

- 每个模块在 `module/<Module>/AdminCli/` 下提供 CLI 接口：
  - `Controller/XxxCliController.php`：`use \Module\AdminCli\AdminCli\CliCrud`，方法内使用 `@Api` 注解并直接实现业务逻辑（标准 CRUD 用 `paginateModel` / `modelInput` / `parseIds`）。
  - `routes.php`：路由相对 `{adminPath}/cli`，如 `$router->match(['post'], 'news/index', 'NewsCliController@index');`
  - `api.json`：接口 schema（`key/title/method/url/scope/permission/params/founderOnly`），供 modstart-cli、AI 发现与授权树使用。
- **三件套一一对应**：路由、控制器方法、`api.json` 缺任何一项都会被 fail-closed 拒绝（未在 `api.json` 声明 `url` 的直接拒绝，凭证未勾选的接口直接拒绝）。
- **授权不看后台角色**：创建凭证时以树状结构勾选接口（`admin_cli_token.apis`），运行时按接口 key 精确匹配；`founderOnly` 接口仅创始人可勾选与调用。
- `scope` 仅作为接口分类元数据保留，不参与授权；列表接口传字段白名单、写接口传 `$allow`，被拒字段显式报错，禁止返回或写入密码、密钥、token、openid、身份证 / 银行卡、真实姓名等敏感列。
- 写方法必须调用 `AdminPermission::demoCheck()` 与 `Admin::addInfoLog()` 审计；凭证只接受 `admin-cli-key` 请求头。
- CLI 控制器方法使用 `@Api` / `@ApiDesc` / `@ApiMethod` / `@ApiBodyParam` 注解描述接口与参数；`params` 必须与控制器实际可写字段一致。
- 返回 HTML 页面的接口（`show` 详情、`login`/`logout`、GET-only 的 `param`/`dashboard`/`export` 等）不要声明为 CLI 接口。
- 新增/修改后台接口后，同步更新对应模块的 `AdminCli`（控制器、路由、api.json）并补测试。

## 后台批量导入规范

后台列表的「批量导入」统一使用框架内置能力，禁止自造上传页或引入前端 Excel 解析库。

- **入口**：Grid 加 `->canImport(true)`（内置「导入」按钮，URL 为 `action(Class@import)`），并在 `Admin/routes.php` 声明 `$router->match(['get', 'post'], '<prefix>/import', 'XxxController@import');`。**两者必须同批落地**——`action()` 解析不到方法时整个列表页直接 500。
- **控制器**：方法签名为 `public function import(ImportHandle $handle)`，链式配置后调用 `performCommon()`（xlsx + csv）或 `performExcel()` / `performCsv()`：
  `withPageTitle()` / `withPageDescription()` / `withTemplateName()` / `withTemplateData()` / `withHeadTitles()` / `handleImport(function ($data, $param) { ... })`。
- **前端零改动**：复用 `module/Vendor/View/quickRun/import/common.blade.php` 与已编译的 `asset/entry/importExportWork.js`（`MS.importExportWork.ExcelReader` / `CSVParser` / `ListDispatcher` 在浏览器解析并逐行 POST 当前 URL 的 `data` JSON），不需要跑 gulp / webpack。
- **返回约定**：`Response::generateSuccessData()` / `Response::generate(0, …)` 计成功（新增或更新都算成功）、`Response::generate(1, '…')` 计「重复」、其他错误码计失败并在明细里展示提示；注意 `generateSuccess()` 只有消息、不接受数据。
- **行解析**：`ArrayPackage::build($data)->nextTrimString('')`（xlsx 空单元格是 `null` 而不是 `''`）；NOT NULL 列（如 `text` 类型 content）留空必须显式写 `''`，否则严格模式下直接 500。
- **校验前置**：字段必填、长度（`StrUtil::mbLengthGt`）与格式（`FormatUtil::isUrl`）在落库前校验并抛 `BizException`，禁止让 PDO 异常变成 5xx 报警。
- **业务复用**：去重、富文本转换等与模块既有逻辑保持一致（如复用模块 Util 的归一化方法、`HtmlUtil::text2htmlSimpleRich()`），不要在新导入里另立一套口径。
- **已知行为**：通用导入页没有关闭刷新钩子，导入完成后关闭弹框需手动刷新列表（全仓导入一致，不要为此改通用页）。
- **测试**：把单行解析 + 校验 + 落库抽成 `Util`（如 `XxxImportUtil::importRow()`）后写契约测试；写库用例必须包在事务内回滚，且 `Test/Seed.php` 无 `AUTO_TEST` 保护时**不要跑 `--phase=seed`**（会清空业务数据）。

## 数据导入与部署自动导入

随代码发布的初始化数据（JSON / CSV / 目录素材）统一走「模块 artisan 命令 + 部署脚本调用」，禁止把导入逻辑写进 `hook_deploy.php` 本身或依赖后台手工点击。

- **命令**：放模块 `Command/` 目录，继承 `Illuminate\Console\Command`，`$signature = '<模块名>:<动作>'`（如 `LatexEasy:sync`、`I18nDocument:sync`），在 `ModuleServiceProvider::register()` 里 `$this->commands([...])` 注册。
- **数据落位**：数据文件放 `public/theme/<模块名>/...`（随 git 发布），目录内保留 `README.md` 说明结构与字段（如 `public/theme/LatexEasy/formula/README.md`）。
- **幂等与安全**：按业务唯一键（如 `alias`）upsert；默认只新增、不覆盖后台手工改过的数据，`--force` 才覆盖；输出「新增 / 更新 / 跳过」统计与问题清单，命令以中文输出并返回 0。
- **部署脚本**：在线上 `public/hook_deploy.php` 末尾（`optimize` 之后）追加一段，按 `I18nDocument:sync` 的既有写法：
  ```php
  $ret = shell_exec("php ../artisan LatexEasy:sync 2>&1");
  echo "=== LatexEasy Sync ===\n" . $ret . "\n";
  ```
- **顺序**：调用必须放在 `migrate` 与 `module-install-all` 之后（表与模块先就位）；命令不存在时只输出错误、不影响其余步骤，因此新命令必须随代码先部署。
- **`hook_deploy.php` 不入库**：`public/hook_deploy.php` 由服务器本地维护，仓库不追踪（`.gitignore` 忽略 `public/hook_deploy.php`），改动只在目标服务器的该文件上进行；仓库里的同名文件保持原始内容，不要提交修改。
- **本地验证**：以部署相同的工作目录跑一遍：`cd public && "$PHP_BIN" ../artisan <模块名>:<动作>`，确认扫描文件数、导入统计，并再跑一次确认全部跳过（幂等）。
- **测试**：Biz 阶段断言命令已注册（`\Artisan::all()`）、数据文件数量与必填字段完整、唯一键无重复；导入用例保持幂等，不清理业务数据。

## 模块注册安装
1. 创建模块结构和 `config.json`
2. 创建 `README.md`（集成说明，见「模块文档规范」）
3. 创建迁移文件
4. 创建模型
5. 创建控制器并在 `Api/routes.php`（或 `OpenApi/routes.php`）注册路由
6. 如需后台菜单/事件监听，创建 `Core/ModuleServiceProvider.php`
7. 若模块提供后台管理接口，补充 `AdminCli`（控制器 + `routes.php` + `api.json`）
8. `"$PHP_BIN" artisan modstart:module-install YourModule`

## 版本与依赖升级

修改核心或被依赖模块时，按下表判定是否必须升级版本并同步依赖声明（版本号细则：新增功能升次版本、修复升修订版本、破坏性变更升主版本）：

| 改动来源 | 什么算破坏性 | 必须升级 | 必须同步 |
| --- | --- | --- | --- |
| `vendor/modstart/modstart` 核心 | 删改既有 API、改变既有行为语义，或新增模块 / 业务必须调用的 API（如新增字段方法） | `vendor/modstart/modstart/src/ModStart.php` 的 `ModStart::$version`（破坏性变更时版本号由用户确认） | 调用该能力的模块 `config.json` → `"modstartVersion": ">=新核心版本"` |
| `module/Foo` 模块 | 删改对外方法 / 字段 / 配置键、改变既有行为语义 | `module/Foo/config.json` 的 `"version"`（可以先不发布） | 调用方 `config.json` → `"require": ["Foo:>=新版本"]`（`requireOptional` 同理） |

操作要点：

1. **版本号确认范围（不要滥问）**：普通新增功能 / 缺陷修复按发布流程规则自动升版本（新增 → 次版本，仅修复 → 修订版本），不需要逐次询问用户；**只有破坏性变更**——即需要升级核心或模块、并同步修正调用方依赖的场景——才必须请用户确认版本号：给出大版本 / 小版本候选、推荐项、被影响的模块，用户选定后再写入 `ModStart::$version` / `config.json` 并同步依赖。
2. **先找出全部调用方**：`rg -n -- 'Foo::|Foo\\|modstartVersion|require' module/*/config.json`，逐个核对版本声明，不能只看当前改动的模块。
3. **版本字段含义**：`version` 是模块自身版本；`modstartVersion` 是核心版本下限（如 `>=6.1.0`）；`require` 是模块间依赖（如 `Res:>=1.3.0`）。
4. **校验机制**：`"$PHP_BIN" artisan modstart:module-install <Module>` 会按 `modstartVersion` 与 `require` 用 `VersionUtil::match` 严格校验，漏改会直接报「depends on … install fail」。
5. **非破坏性改动不硬升版本**：纯内部重构、向后兼容的新增可选参数 / 新方法（旧调用方无需改动）按「新增功能 / 缺陷修复」交给发布流程自动升版本即可。
6. **模块版本可先升不发布**：破坏性变更落地时就升 `config.json` 的 `version`，`Docs/release.md` 顶部继续用 `## [Unreleased]`，发布时由发布流程同步为正式版本段。

## 模块文档规范

### README.md（集成说明，必填）

- 每个模块必须有 `module/<模块>/README.md`，面向「其他系统 / 模块如何集成」：模块提供什么能力、何时需要、安装启用、对外能力入口、注册与调用示例、数据与配置、边界约束、检查清单。
- README 是索引：内容多时把详细手册放到 `module/<模块>/Docs/manual/<主题>.md`（随模块包发布），README 中登记索引；模块市场文档放 `Docs/doc/`（发布时上传市场，不进安装包）。
- 集成 / 调用任何模块前先读该模块 README 及索引手册，按约定实现，禁止臆测接口与字段。
- 模块级规范（支付、会员、通知、CLI、离线授权码等）只写在模块 README 里，`doc/*` 只保留跨模块通用规范。
- README 面向集成方，**禁止出现 `Temp/` 相关内容**（参考站归档、截图产物、临时素材、目录树里的 `Temp/` 行、打包排除清单等一律不写，打包规则只写在 `doc/` 与 `ModuleDeveloper` 代码里）；截图脚本只写「`Test/ScreenShot.php` 怎么运行」，不写产物路径。

### 预览图清单

- `Docs/module/preview.md`（PC 预览）与 `Docs/module/mobilePreview.md`（手机预览）为模块预览图清单，**每行一个图片地址**，禁止使用 Markdown 图片语法（如 `![](xxx)`）、标题或其它说明文字。
- 本地静态图写**相对模块根目录**的路径，且文件名必须带设备前缀 `<mode>.<页面>.png`，`<mode>` 仅限 `pc` / `pcFull` / `m` / `mFull`：如 `Temp/ScreenShotImage/pc.config.png`、`Temp/ScreenShotImage/m.home.png`。
- 后台页面截图固定 `pc.` 前缀；同一页面同时有前台与后台截图时，后台页面名加 `_admin` 后缀（如 `pc.order.png` 与 `pc.order_admin.png`）。
- 本地动图写 `Temp/ScreenShotView/pc.<页面>.webp`（主题预览清单引用动图）。
- 远程图片写完整地址：`https://example.com/path/to/image.png`。

## 自动化测试规范
- 测试用例**只保留正向逻辑**（验证功能正常运行），禁止测试错误参数、错误签名等负向逻辑；鉴权/安全类用例（无凭证、未授权接口、越权、`founderOnly`、字段脱敏）例外，应覆盖负向断言。
- Seed 文件负责填充测试所需数据，API/Biz 测试文件直接使用 Seed 数据进行正向验证。
- 若依赖数据不存在（如 Seed 未运行），用 `TestCase::assertTrue(true, '跳过...')` 跳过并 `return`。

## Schedule（定时任务）开发规范

- 在模块 `Core/` 下继承 `AbstractScheduleBiz`，实现 `const NAME`（全局唯一）、`cron()`、`title()`、`run()`，在 `ModuleServiceProvider::boot()` 中调用 `ScheduleBiz::register(XxxScheduleBiz::class)` 注册。
- 本地测试：`"$PHP_BIN" artisan modstart:schedule-runner` 列出所有可用任务，`"$PHP_BIN" artisan modstart:schedule-runner <NAME>` 直接执行指定任务。

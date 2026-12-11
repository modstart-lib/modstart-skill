# 基础规范

跨语言、跨框架的基本开发原则与最佳实践。

- **极简原则**：代码简单明了，避免过度设计与抽象堆砌；优先使用原生内置功能。
- **延迟抽象**：避免提早封装，仅在逻辑第二次复用时提取。
- **默认中文**：界面设计默认使用汉字硬编码，除非明确要求处理多语言。多语言使用 `L()` 或 `LM('ModuleName', 'Key')`。
- **规范命名**：`name` 作英文唯一标识，`title` 作中文显示标题。
- **强制验证**：修改后必须通过 build 或基本代码语法检测（如 `"$PHP_BIN" -l`）。
- **禁止冗余**：不写无用单行注释；不生成多余的 Markdown 文件（如框架说明、变更记录等）。
- **模型类引用**：后台 CRUD / ModelUtil 操作一律使用 Model 类（如 `ModelUtil::get(XxxModel::class, ...)`、`optionModel(XxxModel::class, 'id', 'title')`），禁止使用字符串表名（如 `ModelUtil::get('xxx_table', ...)`），避免表名拼写错误与类型不匹配，示例见 `module/CmsWriter/Core/CmsWriterAigcContentBiz.php`。

## 自动化测试规范

测试统一使用 `modstart:seed-test` 运行，分四个阶段（均先系统后模块）：`Seed`（`test/seed/*.php` / `module/*/Test/Seed.php` 单文件）、`API`（`test/api/*.php` / `module/*/Test/Api/*.php`）、`Biz`（`test/biz/*.php` / `module/*/Test/Biz/*.php`）、`UI`（`test/ui/*.php` / `module/*/Test/UI/*.php`）。

### 测试文件结构（describe 模式）

- **文件命名**：测试文件（含 `Test/Support/` 辅助类）统一使用**大写驼峰（PascalCase）**命名，如 `module/Ad/Test/Api/Ad.php`、`module/AppManager/Test/Seed.php`、`module/Member/Test/Support/TestMember.php`；禁止小写命名（`ad.php`）、下划线命名（`record_result.php`）或首字母小写驼峰（`faPluginAdmin.php`）。

新测试统一使用 `TestCase::describe()` 分组结构（`vendor/modstart/modstart/src/Test/TestCase.php` 已封装），**写法以 `module/AiAutoArticle/Test` 为示例**（Api / Biz / UI 均同构）：

```php
<?php
use ModStart\Test\TestCase;

TestCase::describe('模块名 Api', function () {
    TestCase::beforeEach(function () {
        // 每个 test 前执行（如清理测试数据）
    });
    TestCase::test('测试功能1', function () {
        TestCase::assertTrue($condition, '断言说明');
    });
    TestCase::test('测试功能2', function () {
        // ...
    });
});
```

- `describe($name, $callback)`：定义测试组，组内 test 按顺序立即执行
- `beforeEach($callback)`：组内每个 test 执行前运行
- `test($name, $callback)`：定义单个测试用例，异常会被捕获并记录为失败
- 断言方法：`assertTrue/assertFalse/assertEquals/assertSame/assertNotEmpty/assertEmpty/assertSuccess/assertError/assertArrayHasKey/assertContains/assertHttpOk`

写法要点（示例：`module/AiAutoArticle/Test/Api/AiAutoArticle.php`、`module/AiAutoArticle/Test/Biz/AiAutoArticle.php`）：

- **只测正向逻辑**：每个 `test` 只验证功能正常运行的路径（创建成功、查询成功、投递成功等），禁止测试错误参数、错误签名、权限失败等负向分支；**例外**：鉴权/安全类用例（无凭证、凭证失效、`scope` 不足、越权、`founderOnly`、字段脱敏）允许并应覆盖负向断言。
- **组外准备共享数据**：`describe` 回调体内先准备组内共用的测试数据（如测试会员用户、配置项），通过 `use ($var)` 传入各 `test`。
- **条件跳过**：依赖的模块/表不存在时，在 `test` 内 `TestCase::assertTrue(true, '跳过（原因）'); return;` 跳过，不报失败。
- **测试内自清理**：每个 `test` 创建的数据（记录、配置）在用例末尾自行删除/还原，保证可重复运行；复杂流程用 `try { ... } finally { ... }` 保证清理执行。
- **数据唯一性**：创建唯一约束字段（如 `name`）前先删除可能残留的旧数据，或用时间戳/随机后缀生成唯一值。

#### 旧结构 → describe 结构转换规则（历史文件重构）

历史测试文件为顶层平铺断言（含顶层 `if (!Schema::hasTable(...)) { ...; return; }` 跳过逻辑），统一按以下规则重构为 describe 结构（**所有** `Test/Api|Biz|Seed|UI` 下的测试文件必须使用 describe 结构）：

- **顶层跳过判断**：在 describe 回调体内开头计算 `$hasTable = \Illuminate\Support\Facades\Schema::hasTable('xx');`，各 `test` 内用 `if (!$hasTable) { TestCase::assertTrue(true, '跳过（xx 表未迁移）'); return; }` 跳过（`use ($hasTable)` 传入）；判断依赖多个表/模块时同理计算布尔值传入。
- **平铺断言**：按语义块拆分为多个 `test`，test 名用简短中文描述该块功能（如 `'公开接口可访问'`、`'头像 SSRF 防护'`）；断言语句（方法名、参数、描述字符串）一律原样保留，不做增删改。
- **公共准备**（如 `TestHttp::useToken($token)`、测试用户登录）：放 `describe` 回调体内或 `TestCase::beforeEach` 中，共享变量通过 `use ($var)` 传入各 `test`。
- **Seed 文件**：`TestSeed::upsert(...)` 等数据填充语句放 `describe` 回调体内顺序执行，表存在性检查用 `if (!TestSeed::ensureTable('xx')) { return; }`，验证断言放 `test` 内。
- **UI 文件**：`beforeEach` 中 `TestUi::clearLog()` 清理日志，各页面断言独立 `test`（参考 `module/AiAutoArticle/Test/UI/AiAutoArticle.php`）。
- 转换后必须 `"$PHP_BIN" -l <文件>` 检查语法。

#### Test/Support 测试辅助类

- `module/<模块名>/Test/Support/` 目录存放通用测试辅助类（如 `module/Member/Test/Support/TestMember.php`），seed-test 的 Seed 阶段只执行单文件 `Test/Seed.php`（`Test/Seed/` 目录不再扫描）；Api / Biz / UI 阶段执行 `Test/Api|Biz|UI` 目录下的 `*.php`，**Support 目录不会被自动执行**，仅作为类库被其他测试文件引用。
- 其他模块通过 `use Module\Member\Test\Support\TestMember;` 或完整类名 `\Module\Member\Test\Support\TestMember::` 调用。
- 通用辅助类示例：`TestMember`（登录模拟，`loginAsTest()` / `loginHttp($id)` / `loginAsTestHttp()` / `getTestUserId()` / `setTestUserId()` / `logout()`）。
- 当多个模块需要共用同一辅助逻辑时，优先在 `Test/Support/` 下封装（或复用 Member 模块已封装的 `TestMember`），避免各模块重复实现。

### UI 测试（Test/UI）

UI 测试用于验证后台界面无 500 错误、无错误日志。**使用真实浏览器（Chrome headless）自动测试**：Node + playwright-core 驱动系统 Chrome，真实打开界面、登录、填表、提交。

前置条件：
- `.env` 设置 `MS_AUTO_TEST=1` 开启自动测试模式（忽略后台登录验证码，通过 `config('env.MS_AUTO_TEST')` 读取，仅本地测试，生产请勿开启）
- `.env` 设置 `SHOW_BROWSER=1` 时显示浏览器界面（headed，调试用），默认 headless 不显示（通过 `config('env.SHOW_BROWSER')` 读取）
- 安装浏览器驱动依赖：`npm install playwright-core --no-save`（复用系统 Chrome，无需下载浏览器）
- 系统安装 Chrome/Chromium

```php
<?php
use ModStart\Test\TestCase;
use ModStart\Test\TestServer;
use ModStart\Test\TestUi;

TestCase::describe('模块名 UI', function () {
    TestCase::beforeEach(function () {
        TestUi::clearLog(); // 清理日志，只统计本次产生的错误
    });
    TestCase::test('后台管理员登录成功', function () {
        TestCase::assertTrue(TestUi::browserLogin('admin', '123456'), '登录成功');
    });
    TestCase::test('XX页面无 500', function () {
        TestUi::assertPageOkBrowser('/admin/xxx', 'XX页面');
        TestUi::assertNoErrorLog('XX页面无错误日志');
    });
});
```

- server 与浏览器生命周期由 seed-test 的 UI 阶段统一管理（`TestServer::start` + `TestBrowser::start`），测试文件无需手动启动/关闭
- `TestUi::browserLogin($username, $password)`：真实浏览器打开登录页填表提交
- `TestUi::assertPageOkBrowser($path, $name)`：浏览器访问页面并断言 HTTP 2xx/3xx 且无 Laravel 错误页
- `TestUi::browserFill($selector, $value)` / `TestUi::browserClick($selector)`：浏览器填表 / 点击
- `TestUi::browserEval($script)`：浏览器执行 JS（ModStart `data-ajax-form` 表单用 `jQuery('form[data-ajax-form]').submit()` 提交）
- `TestUi::browserScreenshot($path)`：浏览器截图
- `TestUi::assertNoErrorLog($name)`：断言 storage/logs 无 ERROR/Exception/Fatal 日志
- `TestUi::get/post`：内部 HTTP Kernel 请求（降级方案，浏览器不可用时回退）
- 登录后台前需存在 `admin/123456` 账号（seed-test 会自动初始化）

### 新增功能的 GUI 完整验证（必做）

`assertPageOkBrowser` 只能证明页面能打开。新增 / 修改交互功能（弹窗、表单、导入导出、上传、按钮流程）后，必须把交互走完再算验收：

1. 打开列表页 → 点击入口按钮 → 断言弹窗 / 目标页面出现（DOM 断言 + 截图）
2. 填写或选择数据：表单用 `browserFill`；文件用 `browserEval` 构造 `File` 并 `dispatchEvent(new Event('change'))` 到 `input[type=file]`（失败时回退调用组件实例方法）
3. 断言结果提示与数据变化（成功 / 失败计数、明细行、列表刷新），截图留证
4. **每一步截图留痕**：按 `01-xxx.png`、`02-xxx.png` … 顺序命名，覆盖「入口 → 弹窗 → 填写 / 选文件 → 提交 → 结果提示 → 明细 → 列表变化 → 详情校验」全链路；截图放 `_temp/<功能名>/`（临时验证产物，不按模块预览图命名规则入库）
5. **汇总评审**：跑完后逐张核对并汇总成评审页（步骤说明 + 截图 + 结论）交给用户评审，通过后才进入提交环节
6. 用例可回归：写成 `module/<模块>/Test/UI/<名称>.php`，测试数据用唯一标识并在用例结束时清理

浏览器登录后台依赖 `.env` 的 `MS_AUTO_TEST=1`（关闭登录验证码）。不能改 `.env` 时用「注入管理员 session」：先 `TestUi::loginAdmin()` 写入 session，再取 `app('session')->getId()` 用 `Crypt::encrypt($id)` 加密，在浏览器里 `document.cookie = config('session.cookie') + '=' + encodeURIComponent(值) + '; path=/'` 后重新打开后台页面。

### 测试运行机制

- `modstart:seed-test` 的 UI 阶段自动启动 `"$PHP_BIN" artisan serve` 与真实浏览器（Chrome headless），测试结束自动关闭，避免内存泄露
- 浏览器不可用（无 Node / 无 playwright-core / 无 Chrome）时自动降级为内部 HTTP Kernel
- 新增/修改 API 接口必须同步新增/修改对应接口测试
- 新增/修改 `.vue` 文件必须同步调整 `testSetAction`/`testUnsetAction` 与 `*.test.ts`
- 所有 PHP 改动必须做语法检查：个别文件 `"$PHP_BIN" -l <文件>`，多个 PHP / Blade 文件用 `"$PHP_BIN" vendor/modstart/modstart/scripts/file-syntax-smoke.php` 批量检测；新增代码需用 `test/biz/php_version_compat.php`（若存在）确认 PHP 5.6/7.0 兼容

## 检查脚本约定（scripts/）

冒烟 / 自检类脚本（路由目标、菜单地址、Blade 编译、页面渲染等）统一按以下约定落地，新增检查照此实现：

- **目录归属**：跨项目通用检查放核心 `vendor/modstart/modstart/scripts/<name>-smoke.php`（随核心同步，所有项目可直接用）；只对本项目有意义的放项目 `scripts/`；项目脚本被第二个项目复用后再挪进核心，避免多项目各存一份实现。
- **不注册命令**：纯 CLI 脚本，`"$PHP_BIN" <脚本>` 直接执行；不新增 artisan 命令、不改 `ServiceProvider`，避免侵入业务启动流程。
- **项目根定位**：从当前目录向上查找 `bootstrap/app.php` + `vendor/autoload.php` 定位项目根，支持 `--root=路径`，保证在任意子目录下都能执行。
- **退出码**：`0` 正常、`1` 发现问题、`2` 环境不满足（找不到项目目录 / 核心版本过低），失败说明写 stderr。
- **参数**：支持 `-h` / `--help` / `help` 打印用法并退出 0；扫描类脚本支持 `--module=Xxx` 只检查单个模块。
- **共用逻辑**：多处复用的扫描逻辑放核心 `ModStart\Test\TestXxx`（如 `TestRouteTarget`），脚本与 `test/biz/*` 测试共用同一份实现，禁止在脚本里另写一套。
- **PHP 版本**：命令示例统一写 `"$PHP_BIN"`，执行前按项目版本设定 `PHP_BIN`（Laravel 13 → `php85`、Laravel 9 → `php81`、Laravel 5.1 → `php56`）；脚本内部调 PHP 用 `PHP_BINARY`，不写死解释器名。
- **检查范围**：扫描类脚本默认只查本次改动涉及的范围（按 `git status` 推导模块，改动核心则自动全量），并支持 `--all` 显式全量，避免把其它模块的遗留问题一起报出来。
- **登记**：新增检查后在 `AGENTS.md`「页面渲染验证」清单登记一行（脚本路径 + 检查什么 + 什么时候必须跑）。

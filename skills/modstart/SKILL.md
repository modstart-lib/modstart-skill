---
name: modstart
description: 'ModStart 模块与业务开发技能。包含 ModStart 通用开发规范与开发流程，PHP / Blade / Vue 编码约定，TailwindCSS + Blade 落地页 / 静态页面生成与样式注入（Vendor:BladeTailwindInject），模块注册、README 与集成规范，自动化测试（seed / api / biz / ui）与真实浏览器验证，截图与临时目录规范，前端资源与 uniapp 编译，HTML 图标规范，版本升级与数据导入部署约定，并附 Demo / CmsThemeDemo / BlogThemeDemo 示例模块源码。当用户进行 ModStart 模块开发、写控制器 / 模型 / 视图 / 字段 / 接口、设计前端落地页 / 静态页、配置或注册模块、编写测试、编译前端资源、发布模块或排查线上问题时使用。'
compatibility: Requires a ModStart project (PHP 5.6+ with Laravel 5.1 / 9 / 13) and Node 14+ to build module assets; examples live in sources/module.
metadata:
  author: mzkeep
---

# ModStart 模块与业务开发（modstart）

技能结构：`SKILL.md`（通用规范，本文件）、`doc/*.md`（分类细则）、`sources/module/*`（示例模块源码）。若本目录下另有 `internal/rules.md`，那是**本机私有映射**（通用说法 → 本机真实命令 / 技能，如提交、部署、changelog），不随公开技能仓库发布。

## 系统介绍与开发规范

在进行 ModStart 模块与业务开发时，必须始终遵循以下规范：

- ⚠️ **私有映射优先（若存在）**: 本技能目录下若存在 `internal/rules.md`，**必须先读它**；它只做「本机真实命令 / 技能」的映射（提交、部署、changelog、私有工具），映射到的本机实现优先于本文件的通用写法；规范本体的写法与流程仍以本文件与 `doc/` 为准。文件不存在时，全部按本文件的通用写法执行。

- ⚠️ **语言与沟通**: 始终使用 **简体中文** 与用户交流，指令不清晰时必须**反问澄清**，严禁幻觉。
- ⚠️ **跨项目操作**: 跨项目操作时（当前项目需要修改其他项目），必须先读取目标项目根目录的 `AGENTS.md` 规则文件，并尽可能使用**子会话或者子代理**去执行目标项目的修改，让各项目的 AGENTS.md 规则相互隔离，避免当前项目的规则污染目标项目。例如：当前是前端项目，需要修改后端项目时，应让子会话去执行后端项目的修改。
- ⚠️ **Worktree 运行**: 除非用户在本次对话中**明确要求**使用 worktree，否则**默认不开启 worktree 运行**（不新建独立 worktree），**也不要就 worktree 询问用户**，一律直接在当前仓库（当前分支）上修改。
- ⚠️ **示例驱动开发**: 代码优先在现有实现中找示例（模块下现有的逻辑），不发明新模式，如果无示例必须找用户确认。
- ⚠️ **只依赖 Laravel**: `vendor/modstart/modstart` 与 `module/` 代码只能依赖 Laravel，第三方能力一律调用内置实现（`src/Misc/*`、`Module\Vendor\QuickRun\*`），禁止新增第三方库引用。
- ⚠️ **内置优先**: 内置实现与宿主第三方包同名并存时以内置实现为准（`src/Misc/Bootstrap.php` 仅作兜底自动加载），第三方包只是过渡兼容层、后续版本会整体移除。
- ⚠️ **发现即迁移**: 改动涉及仍在调用第三方库的旧代码时，必须在当次改动中迁移到内置实现，不允许遗留（清单见 `doc/dependency.md`）。
- ⚠️ **禁止自动提交/推送**: 除非用户在**当次对话中明确要求**提交或推送，否则禁止执行 `git commit` / `git push`；改动完成后只汇报改动内容，提交命令只**输出**给用户自行执行（更新 changelog 的流程同样只输出不执行）。
- ⚠️ **只提交本次改动的文件**: 用户要求提交时逐个列出本次涉及的路径（`git add <路径...> && git commit -m "<提交信息>" && git push`），工作区还有未完成改动时**禁止** `git add .` / `git add -A` 全量提交。
- ⚠️ **提交信息格式**: 统一 conventional commits（`feat:` / `bugfix:` / `optimize:` + 中文描述），描述面向使用者，不含代码实现细节。
- ⚠️ **命令执行**: 执行命令并查看结果时，使用"执行+过滤"方式（如 `cmd 2>&1 | tail -50` 或 `cmd 2>&1 | grep -E "error|warning|done"`），禁止轮询方式反复查看完整日志，避免 Token 消耗过大。禁止后台运行命令再通过 `sleep` 等待轮询（如 `sleep 120 && echo "再次检查..."`），必须同步执行命令等待结果。
- ⚠️ **命令不可交互（防分页器卡死）**: 在脚本、远程会话（`ssh -tt` 会分配真实 TTY）或任何非交互环境里，裸 `git log` / `git diff` / `git show` 会启动 `less` 等按键，命令永不返回且因 `| tail` 缓冲看不到任何输出（只能等到超时），因此 git 查询一律加 `--no-pager` 或前置 `export GIT_PAGER=cat PAGER=cat GIT_TERMINAL_PROMPT=0 GIT_EDITOR=true`，禁止 `git commit` 不带 `-m` 与 `less` / `man` / `vi` 等交互程序；超时无输出时先按「分页器在等输入」排查，再查远程 `.git/index.lock` 与残留进程，禁止盲目重跑。
- ⚠️ **长时间命令日志（强制重定向后分析）**: 运行任何可能执行时间较长的命令（测试 `"$PHP_BIN" artisan modstart:seed-test`、语法检查 `"$PHP_BIN" -l`、资源编译 `gulp` / `webpack`、迁移、打包等）时，必须先将**完整输出重定向**到带时间戳的日志文件 `_temp/<type>-$(date +%Y%m%d-%H%M%S).log`（格式 `"$PHP_BIN" artisan modstart:seed-test > "_temp/test-$(date +%Y%m%d-%H%M%S).log" 2>&1`；时间戳避免并行执行时日志互相覆盖），**禁止用 `| tail` / `| head` 截断命令输出**——截断后一旦出错将看不到错误信息，只能被迫反复重跑。执行完毕后一律先取最新日志文件再分析：`LOG=$(ls -t _temp/*.log | head -1)`，再用 `grep -E "Error|failed|FAILED|Exception|Fatal" "$LOG" | head -40` 或 `tail -50 "$LOG"` 定位错误（`app/Exceptions/`、`*Exception*.php` 等文件名/类名会误命中，判断失败前用 `grep -v` 排除），禁止直接打印完整日志。
- ⚠️ **临时脚本**：执行 shell 命令超过 1 行时，禁止用 `bash -c` 内联执行，必须先用 tools 工具写入 `_temp/` 下的临时脚本文件（如 `_temp/xxx.sh`），再用 `bash _temp/xxx.sh` 执行，执行后删除临时文件。所有临时文件统一创建到 `_temp/` 目录。
- ⚠️ **进程收尾**：禁止 `pkill -f <关键字>`（会匹配到发起命令的 shell 自身），先 `pgrep -af` 取 PID 再 `kill <pid>`。
- ⚠️ **并行调用**：同一批并行工具调用中若后者依赖前者的产物（配置→生成、生成→导入、资源→发布），必须串行。
- ⚠️ **输出脱敏**：工具输出里的 `[REDACTED:...]` 是平台脱敏占位符（文件内容不受影响），核实真实文件名/字段名用 `od -c` 或从既有文件复制，禁止按占位符推断命名。
- ⚠️ **zsh 引号**：在 zsh 中，双引号内的 `!` 字符会触发历史展开，导致命令报错或行为异常。含有 `!` 的字符串一律改用**单引号**包裹（如 `echo 'Hello!'`）；若必须使用双引号，需对 `!` 转义为 `\!`。
- ⚠️ **zsh 通配符**：命令里的通配符参数一律加引号（`--include='*.php'`、`ls -t _temp/'*.log'`），否则 zsh 无匹配时报 `no matches found` 直接失败。
- ⚠️ **zsh 语法**：项目使用的 shell 环境为 **zsh**，所有 shell 命令必须使用 zsh 兼容语法，避免使用仅在 bash 中有效的语法。
- ⚠️ **内容搜索**：`rg` 与 `grep` 均已安装可用，统一写 `rg -n --glob '!node_modules' --glob '!_aienv' -- '<pattern>' .`（**`--glob` 必须写在 `--` 之前**，否则被当成路径报 `--glob: No such file or directory`）；默认排除 `_aienv`、`node_modules`、`.git`、`module/*/Asset/`、`public/vendor/`、`*.map`，只找位置先 `rg -l`，再用文件名/类名收敛，避免压缩产物刷屏被截断。
- ⚠️ **数据库探测**：连通性、建库、查库一律优先用 PHP（PDO / `"$PHP_BIN" artisan`），`mysql` CLI 仅作兜底，避免依赖本机是否安装客户端。
- ⚠️ **PHP 版本兼容**：项目运行环境为 **PHP 5.6 / 7.0**（Laravel 5.1），禁止使用 PHP 8 及以上版本才提供的函数或语法（如 `str_starts_with()`、`str_contains()`、`str_ends_with()`、`array_is_list()`、构造器属性提升、`enum`、match 表达式等），必须使用兼容写法（如 `strpos($str, $needle) === 0` 替代 `str_starts_with()`）；同时避免使用 PHP 7.0+ 专属语法（如 `??` 空合并运算符，应使用 `isset($v) ? $v : $default` 替代）。新增代码需做语法检查（见文末「PHP 语法检查」约定）；项目存在 `test/biz/php_version_compat.php` 时一并运行，不存在则人工核查上述兼容语法（不要凭空创建该文件）。
- ⚠️ **Blade 禁用 @php**：Laravel 5.1 仅不支持 `@php`/`@endphp`（编译后原样输出导致变量未定义），模板内嵌 PHP 一律使用 `<?php ... ?>`；`@if`/`@foreach` 等其他 Blade 指令正常使用。
- ⚠️ **Blade @endsection 前须留空格**：单行 `@section('x')...@endsection` 的内容若以英文/数字（单词字符，如 `CLI`）结尾，`@endsection` 会因正则 `\B` 不匹配而不被编译、导致内容原样输出到页首，须在 `@endsection` 前加一个空格或改用多行写法。
- ⚠️ **接口测试**：新增/修改 API 接口，必须同时新增/修改对应的接口测试脚本。
- ⚠️ **CLI 接口**：模块 CLI 接口统一放 `module/<Module>/AdminCli`（Controller + routes.php + api.json），控制器用 `@Api` 注解实现真实逻辑，地址为 `/{adminPath}/cli/<module_snake>/*`，详细规范见 `doc/cli.md`。
- ⚠️ **CLI 三件套同步**：`routes.php` 路由、控制器方法、`api.json` 必须一一对应，缺任何一项都会被 fail-closed 拒绝（`api.json` 未声明 `url` 拒绝、凭证未勾选该接口拒绝）。
- ⚠️ **CLI 权限**：创建凭证时以树状结构勾选可调用的接口（保存到 `admin_cli_token.apis`），必须显式勾选、**不允许 `*` / 全部接口**；运行时不走后台角色/权限规则，按接口 key 精确授权；后台无可授权规则的接口在 `api.json` 标 `founderOnly`（强制创始人）。
- ⚠️ **CLI 字段安全**：列表接口传字段白名单、写接口传 `$allow` 且被拒参数必须显式报错，禁止返回或写入密码、密钥、token、openid、身份证/银行卡、真实姓名等敏感列。
- ⚠️ **CLI 凭证**：只接受 `admin-cli-key` 请求头，服务端只存摘要，每次请求复验撤销/过期与授权接口白名单；CLI 完全无状态（不读写 Session/Cookie），管理员身份取凭证绑定的 `adminUserId`。
- ⚠️ **模型类优先**：所有 `ModelUtil::*`、`paginateModel`、`modelInput`、`withRequiredDefaults` 一律传 `Model::class`（禁止字符串表名），表没有模型时先在 `Model/` 补最小 Model 再写业务。
- ⚠️ **后台批量导入统一用 ImportHandle**：后台列表的批量导入一律用 `Module\Vendor\QuickRun\Export\ImportHandle` + 通用导入页（`canImport(true)` 入口、`performCommon()` 支持 xlsx/csv 与模板下载、`code=1` 表示重复），复用已编译的 `asset/entry/importExportWork.js` 在浏览器解析，禁止自造上传页或引入前端 Excel 库；`<prefix>/import` 路由必须与 `canImport(true)` 同批落地（否则整页 `action()` 解析失败直接 500）。
- ⚠️ **Vue 文件变更**：任何对 `.vue` 文件的新增/修改/删除，必须检查 `testSetAction`/`testUnsetAction` 注册是否需要同步调整，并同步新增/修改/删除对应的 `*.test.ts` 测试用例文件。
- ⚠️ **测试范围判定（默认只测受影响模块）**：修改完成后只运行受影响功能模块的针对性测试（如 `"$PHP_BIN" artisan modstart:seed-test --module=Question --phase=biz,ui`，可加 `--file=` / `--test=` 进一步缩小范围），禁止默认执行全量测试；仅当用户明确要求「全量测试」时才执行全量测试；定向测试默认不重建数据库，需要重建时显式加 `--reset`。
- ⚠️ **测试 0/0 与「全是跳过」都视为异常**：`通过 + 失败 = 0`，或结果里全是「跳过（无测试用户 / 表未迁移）」这类用例内 early-return，都说明用例没真正执行（过滤条件没命中、库未初始化或前置数据缺失），必须先补前置数据（如测试用户）再换 `--module` / `--file` / `--phase` 重跑，禁止当成「全部通过」。
- ⚠️ **大模型测试**：测试涉及大模型时按「大模型测试（最小用量）」执行（见「自动化测试规范」），用真实模型配置跑通真实链路，但只发最少请求。
- ⚠️ **线上报错排查**：收到 `URL` / `METHOD` / `FILE:LINE` / `MESSAGE`、堆栈或日志片段时，先核实报错与当前仓库同源（用消息里的稳定片段 `rg` 比对行号，确认是同一份代码），再定位调用方修复，禁止直接改抛错那一行。
- ⚠️ **落地页优先 Tailwind 模板**：做前端落地页、产品页、专题页、活动页、独立应用页等整页静态界面时，**优先**按 `doc/blade_tailwind.md` 的 TailwindCSS + Blade 模板流程实现（`#pageContainer` 作用域 + `Vendor:BladeTailwindInject` 注入独立 CSS + 移动优先响应式 + 内联 SVG 图标），禁止用 SUI 组件堆砌或内联样式硬拼；后台页面与模块常规视图仍按 `doc/blade.md`。
- ⚠️ **Blade 样式注入**：修改包含 `<link id="pageStyle"` 的 Blade 页面后，`<link>` 内联的是编译产物，手改不会生效，必须用 `php artisan Vendor:BladeTailwindInject <blade路径>`（或 `--path` 批量 / `--watch` 开发）重新编译注入；找不到该流程时先问用户，禁止直接手改内联 CSS（细节见 `doc/blade_tailwind.md`）。
- ⚠️ **界面设计参考**：涉及任何前端界面设计与样式改动（PC 主题、后台框架、业务模块的 Blade / Vue / HTML / Less）时，必须先阅读并遵循 `DESIGN.md`（SUI / Brick UI 设计系统）中的设计令牌与视觉规范，禁止硬编码颜色等违规写法。
- ⚠️ **手机模块识别**：判断一个模块是否为手机模块，统一使用 `module/*/resources/mobile/`（uni-app 2）或 `module/*/resources/uniapp3/`（uni-app 3）目录是否存在作为标准，禁止按模块名称后缀（如 `*Mobile`）或硬编码列表判断，避免遗漏 MCms、MTiku、MiniPage 等无 Mobile 后缀的手机模块。
- ⚠️ **改动必须同步 changelog**：改动代码后同步受影响模块的 `module/*/Docs/release.md`，在顶部 `## [Unreleased]` 段落追加条目，禁止用手写条目替代项目既有的 changelog 流程（**只同步 changelog，不代为提交/推送**）。条目面向**使用者**：只写用户能感知的变化，按 `新增` / `修复` / `优化` 归类，不写代码实现细节（技术细节留在暂存区文档）。
- ⚠️ **`BizException::throwsIfEmpty` 的参数顺序是 `($msg, $object)`**：全仓已有 45 处被写成 `throwsIfEmpty($object, $msg)`——第二个参数是字符串，永不为 `empty`，校验**静默失效**。新增调用必须按 `($msg, $object)` 写；看到旧写法就地改正并在提交信息里点明。
- ⚠️ **页面渲染验证（改 Blade / Widget / 路由 / 菜单后必做）**：仅靠 `seed-test` 与 `"$PHP_BIN" -l` 证明不了页面能打开，必须按「会挂在哪一步」跑对应检查（命令统一写 `"$PHP_BIN"`，执行前按项目版本设定：Laravel 13 → `php85`、Laravel 9 → `php81`、Laravel 5.1 → `php56`）——`"$PHP_BIN" vendor/modstart/modstart/scripts/file-syntax-smoke.php`（改动多个 PHP / Blade 文件时的全量语法检查）、`"$PHP_BIN" vendor/modstart/modstart/scripts/route-target-smoke.php`（核心自带：校验路由与后台菜单指向的 `Class@method` 是否存在，默认只查本次改动涉及的模块，改动核心或加 `--all` 才全量；POST 路由跑不到、又不能真发，只能静态核对）、`"$PHP_BIN" artisan modstart:seed-test --module=<模块> --phase=ui`（真实浏览器渲染后台页面），以及项目 `scripts/` 下自带的检查脚本（`*-smoke.php`，存在则一并运行）。报告看 200 / 业务提示 / 错误页 三档：「业务提示」是 ModStart 的失败跳转页（数据不存在等业务拒绝），「错误页 / 异常」才是要修的崩溃。检查脚本的目录归属与编写约定（核心 `vendor/modstart/modstart/scripts/` 通用、项目 `scripts/` 专属、不注册命令、统一退出码）见 `doc/basic.md`「检查脚本约定」；各项目只跑自身 `scripts/` 中实际存在的脚本。
- ⚠️ **渲染异常必须变成 5xx（禁止静默兜底）**：字段 / Grid / Detail / Widget 渲染失败一律向上抛异常（请求 5xx），经 `Handler::report()` 触发 `ERROR_REPORT_URL` 报警；禁止 `try/catch` 后把错误文本当页面内容返回。
- ⚠️ **新功能必须真实浏览器 GUI 完整验证**：新增 / 修改任何后台或前台交互功能（弹窗、表单、导入导出、上传、按钮流程）时，必须启动真实服务 + 真实浏览器把交互完整走一遍——点开入口 → 填写 / 选文件 → 提交 → 核对结果提示与列表变化；**每一步都要截图留痕**（按序号命名，最后汇总成评审页给用户评审），只凭内部 HTTP 200、接口断言或冒烟脚本**不算验收**。验证过程尽量沉淀为可回归的 `module/*/Test/UI/*.php` 用例（写法见 `doc/basic.md`「新增功能的 GUI 完整验证」）。
- ⚠️ **改 Blade 必须过三版本**：同一份模板要跑 Laravel 5.1 / 9 / 13，三个版本的 Blade 指令集不同（5.1 没有 `@php` `@csrf` `@auth` `@vite`，13 才有 `@fonts`），且**不认识的指令不报错**、会原样输出成字面量；三个版本都要各自编译一遍并检查编译产物语法。模板内联表达式里**禁止写 PHP 7+ 语法**（`??`、`?->`、`fn() =>`、数组解包 `[$a,$b] =`）——Laravel 5.1 跑在 PHP 5.6 上，`{{ $x ?? 0 }}` 编译成 `e($x ?? 0)` 直接是语法错误，只在 PHP 8 上编译永远发现不了。
- ⚠️ **敏感信息（.env）**：开发过程中涉及到的 key、密钥、Token、密码、盐值等敏感信息，统一写入项目根目录 `.env` 文件，通过环境变量读取（`env('XXX')` / `getenv()`），**禁止硬编码**在代码、配置或脚本中；`.env` 不入版本库，以 `.env.example` 作为字段模板。
- 每条规则保持一句话，避免带示例的长篇大论

## 环境与数据库配置

- ⚠️ **5xx 报警**：生产 `.env` 配置 `ERROR_REPORT_URL`（异常时 GET 上报，`data` 为 JSON：DOMAIN / URL / METHOD / FILE / MESSAGE），未配置时 500 只进本地日志、不会报警。
- ⚠️ **数据库连接**：若缺失 `.env` 文件，默认使用example文件创建，然后数据库使用 `DB_HOST=127.0.0.1`、`DB_PORT=3306`、`DB_DATABASE=database`、`DB_USERNAME=root`、`DB_PASSWORD=123456`。
- ⚠️ **缓存与 Redis**：生成 `.env` 时禁止配置 Redis（不写 `REDIS_HOST`、`REDIS_PORT`、`REDIS_PASSWORD`），并设置 `CACHE_DRIVER=file`，本地缓存驱动一律使用 file。
- ⚠️ **清理 Laravel 缓存目录必须保留 `.gitignore`**：清理 `storage/framework/cache|sessions|views`、`bootstrap/cache` 时禁止用 `find <dir> -mindepth 1 -delete` 或 `rm -rf <dir>/*`（会删掉目录自身的 `.gitignore`，导致缓存文件被提交/发布），只能删子目录或排除 `.gitignore`（如 `find <dir> -mindepth 1 -type f ! -name '.gitignore' -delete`、`find <dir> -mindepth 1 -type d -exec rm -rf {} +`）；提交前用 `git status` 确认缓存目录只剩 `.gitignore`。
- ⚠️ **固定环境变量**：生成 `.env` 时必须包含 `MS_MODULES=ModuleStore,ModuleDeveloper`，该变量为固定值且不能缺失（用于将 ModuleStore、ModuleDeveloper 模块强制标记为系统模块并启用），缺失会导致该模块资源无法发布。
- ⚠️ **数据库迁移**：添加/修改数据库字段时，禁止直接修改历史迁移文件（会导致线上迁移记录与文件不一致、字段不生效），必须新建独立迁移文件（文件名含当前日期，如 `database/migrations/2026_08_06_000000_xxx_add_code.php`）；同一迁移文件中修改已提交/已发布的迁移也禁止。迁移执行用 `"$PHP_BIN" artisan migrate --force`（需 `DB_HOST=127.0.0.1`）。
- ⚠️ **SQL 禁止硬编码表名**：迁移与业务代码的 SQL 字符串里禁止直接写表名，必须用 `ModStart\Core\Dao\ModelManageUtil::table('表名')` 拼接或使用 `Schema::` 门面（自动加前缀）——本地 `.env` 的 `DB_PREFIX` 常为空测不出问题，线上配置了前缀会改错表或直接报错。
- ⚠️ **迁移文件命名**：新建迁移文件名必须为 `{日期}_{序号}_{表名}_{操作}.php` 格式（表名含模块前缀，如 `2026_08_14_000000_member_tick_hub_add_logs.php`），禁止省略表名或在表名与操作间夹冗余词（如 `xxx_table_add_logs`）。
- ⚠️ **迁移文件合并**：同一批未提交/未合并的迁移，多个针对同一表的字段变更必须合并为单个迁移文件，禁止创建多个重复迁移（如 `xxx_add_code`、`xxx_add_gitee_token` 应合并为一个）；合并时同步更新 `migrations` 表中对应记录，保持数据库与文件一致，避免产生大量细碎迁移文件。
- ⚠️ **迁移类名必须与文件名一致**：迁移文件类名必须等于文件名（去掉日期序号前缀后）的 StudlyCase 形式（如 `2026_08_14_000000_member_tick_hub_add_logs.php` → `MemberTickHubAddLogs`），因 Laravel `Migrator::resolve()` 按文件名推导类名，不一致会报 `Class not found`；seed-test 已内置该校验（仅检查 git 修改/新增的迁移文件）。
- ⚠️ **迁移 down 必须为空**：所有新建迁移文件的 `down()` 方法体内必须为空（如 `public function down() {}`），禁止编写回滚逻辑，避免误操作 `migrate:rollback` 引发数据丢失；历史迁移文件保持原样，禁止修改。
- ⚠️ **字段默认 nullable**：新建或修改表时所有字段一律 `->nullable()`，确需默认值再显式加 `->default()`；**禁止**「NOT NULL 且无默认值」的列——后台表单 / 数据导入留空会直接抛 `Column 'xxx' cannot be null`。
- ⚠️ **表单默认值与列一致**：后台表单字段用 `->defaultValue()` 给出与列相同的默认值，避免「留空提交为 NULL」；业务字段（如排序、状态）在读取时也要容忍 NULL。

## 开发流程

1. 开发功能（接口、模型、业务逻辑）
2. 语法检查：`"$PHP_BIN" -l <文件路径>`（改动多个 PHP / Blade 文件时用文末的 `file-syntax-smoke.php`）
3. 运行测试：`"$PHP_BIN" artisan modstart:seed-test --module=<受影响模块> --phase=seed,api,biz,ui`（只测受影响模块，禁用全量测试；可加 `--file=` / `--test=` 进一步缩小范围；定向测试默认不重建数据库，需重建时加 `--reset`）

## 自动化测试规范

- ✅ **测试执行时间优化**：测试过程中，必须记录每条测试用例的执行时间；测试完成后，自动识别执行速度慢的测试用例并进行优化，确保整体测试效率。
- ⚠️ **大模型测试（真实调用，最小用量）**：功能涉及大模型（AI 对话 / 生成 / 嵌入 / 翻译 / 内容审核等）时，测试必须用真实模型跑通对应链路，禁止只靠 fake / mock 下结论；配置统一取环境变量 `SETTING_MODEL_PROVIDER_DEFAULT_*`（NAME / PROVIDER / FORMAT / API_BASE / API_KEY / MODEL），在测试进程内映射为 `env('...')` 可读的环境变量或临时 `.env`（放 `_temp/`），禁止把密钥写进仓库、`config/`、`.env.example` 与日志。
  - 用量压到最低：能用本地固定响应 / mock / dry-run 覆盖的断言不调真实模型；必须验证真实链路的用例只发 1 次短请求（固定短提示词、`temperature=0`、`max_tokens` 取够断言的最小值），结果在用例内复用，禁止批量压测、遍历模型、长文生成。
  - 断言只看链路可用（请求成功、返回结构 / 字段完整、非空、错误码正确），不做主观质量评审；模型调用失败先确认配置（`API_BASE` / `API_KEY` / `MODEL`）再改代码；配置缺失时向用户索取，不得跳过用例。

命令 `"$PHP_BIN" artisan modstart:seed-test` 依次执行四个阶段（均先系统后模块），支持定向测试参数：
- `--module=Question,Problem`：只测试指定模块（不跑系统测试目录）；缺省为全部模块
- `--phase=seed,api,biz,ui`：只测试指定阶段；缺省为全部阶段
- `--file=QuestionSmartImport.php`：只运行文件名（相对路径）包含关键字的测试脚本
- `--test=关键词`：只运行用例名称包含关键字的用例（`TestCase::test` 名称）
- `--reset`：强制重建测试数据库；`--no-reset`：跳过重建。定向测试默认不重建数据库，全量测试默认重建

四个阶段说明：
- **Seed**：填充**测试种子数据**（与 CMS 主题的初始化数据 `Backup/init_data.json` 是两套机制，前者只用于测试/演示环境，后者是后台一键导入的产品数据），需 `AUTO_TEST=true` 才真正写入；模块种子**只认单文件** `module/<名称>/Test/Seed.php`（`Test/Seed/` 目录不再扫描、不会被执行）
- **API**：测试 HTTP 接口；文件位于 `test/api/*.php` / `module/<名称>/Test/Api/*.php`
- **Biz**：测试业务逻辑；文件位于 `test/biz/*.php` / `module/<名称>/Test/Biz/*.php`
- **UI**：测试后台界面无 500、无错误日志；文件位于 `test/ui/*.php` / `module/<名称>/Test/UI/*.php`；UI 阶段自动启动/关闭 `"$PHP_BIN" artisan serve` 与真实浏览器（Chrome headless，Node + playwright-core 驱动，需 `.env` 设置 `MS_AUTO_TEST=1` 开启自动测试模式忽略登录验证码；`.env` 设置 `SHOW_BROWSER=1` 时显示浏览器界面便于调试，默认 headless 不显示），浏览器不可用时降级为内部 HTTP Kernel（编写 UI 测试时须判断 `TestUi::browserRunning()`，不可用时回退 `TestUi::assertPageOk`）
- **浏览器驱动（playwright-core）**：真实浏览器依赖 `playwright-core`，统一安装到用户目录共享位置 `~/.modstart/auto-test/node-modules/playwright-core`（不污染各项目 node_modules）；首次运行由 `vendor/modstart/modstart/src/Test/browser/init.js` 自动安装（`TestBrowser::start()` 自动调用 `ensureDriver()`），也可手动执行 `node vendor/modstart/modstart/src/Test/browser/init.js`（加 `--force` 强制重装）；环境变量 `MODSTART_AUTO_TEST_HOME` 可覆盖安装目录、`MODSTART_PLAYWRIGHT_VERSION` 可指定版本
- **浏览器截图验证**：改动后台界面后应尽量用真实浏览器打开页面并截图核对（模块截图脚本见「截图与临时目录规范」），确认界面元素真实渲染无误

新测试统一使用 `TestCase::describe('组名', function(){ TestCase::beforeEach(...); TestCase::test('用例', function(){...}); })` 结构（已封装在 `vendor/modstart/modstart/src/Test/TestCase.php`）；UI 测试使用 `TestUi`（`loginAdmin` / `assertPageOk` / `assertNoErrorLog` / `clearLog`），详见 `doc/basic.md`。

测试基础类（`vendor/modstart/modstart/src/Test/`）：`TestContext`、`TestCase`（断言 + describe/beforeEach/test）、`TestSeed`（数据填充）、`TestHttp`（内部 HTTP Kernel 请求）、`TestUi`（后台 UI 测试）、`TestServer`（php artisan serve 进程管理）、`TestBrowser`（真实浏览器驱动，Node + playwright-core + Chrome headless）；模块通用测试辅助类统一放 `module/*/Test/Support/`（如 `module/Member/Test/Support/TestMember.php`，登录模拟，提供 `loginAsTest()` / `loginHttp($id)` / `loginAsTestHttp()` / `getTestUserId()` / `logout()`，其他模块通过 `use Module\Member\Test\Support\TestMember;` 引用），详见 `doc/basic.md`。


## 截图与临时目录规范

- ⚠️ **Temp 目录**：模块的 `module/*/Temp/` 目录用于存放参考站归档、原始素材与截图产物，随模块一起提交，但 ModuleDeveloper 打包时自动排除（`ModuleDeveloperUtil::packModule` 忽略 `Temp` 与历史 `ScreenShot` 目录）；`Temp/` 内**不要放可执行脚本**（演示/测试数据一律写 `module/<名称>/Test/Seed.php`，临时脚本放项目根 `_temp/`）。
- ⚠️ **模块截图**：截图脚本统一放 `module/*/Test/ScreenShot.php`（独立运行，`"$PHP_BIN" module/<Module>/Test/ScreenShot.php`，需 `.env` 设置 `MS_AUTO_TEST=1`）；产物分两个目录——静态截图存 `module/*/Temp/ScreenShotImage/{pc,pcFull,m,mFull}.<页面>.png`，滚动动图存 `module/*/Temp/ScreenShotView/{pc,m}.<页面>.webp`（均在 `Temp/` 下，随模块提交、打包时排除；历史目录 `module/*/ScreenShot/{image,animation}` 已废弃，新脚本/新产物禁止写入）；截图与压缩功能已封装在 modstart 基础库 `TestScreenShot` 类（前台页面用 `captureFrontPages` / `captureFrontAnimation`，后台页面用 `capturePages` / `capturePage`，`TestCase::screenshot` 为便捷方法；目录常量 `SCREENSHOT_DIR` = `Temp/ScreenShotImage`、`ANIMATION_DIR` = `Temp/ScreenShotView`，取绝对路径用 `screenShotDir()` / `animationDir()`；独立脚本的项目引导与参数解析用 `TestScript::boot/args/flag`），尺寸 PC **1280x800** / 手机 **390x844**，通过 **CDP**（Chrome DevTools Protocol）截图，压缩由 `TestScreenShot::compressImage` 完成（优先系统图像工具，回退 Imagick / Intervention Image · `ImageUtil::compress`）；后台页面仅截取 **iframe 内容区**——后台地址自动追加 `?_is_tab=1`（`TestScreenShot` 内置 `tab` 选项，默认开启），不包含后台框架外壳，禁止在模块内重复封装截图逻辑。
- ⚠️ **截图所需演示数据必须写进模块 Seed**：截图脚本依赖的轮播 / 广告位 / 站点信息 / 导航等演示数据，一律写进 `module/<模块>/Test/Seed.php`（用 `TestSeed::ensureTable` 判表、先清空再写入），**禁止临时往数据库里塞数据再截图**——临时数据不会随模块发布，换机器或重装后截图内容就变了。
- ⚠️ **Seed 里的演示图片要自给自足**：不要引用 `theme/default/image/*` 这类「装了默认主题才有」的图片（未装主题时截图是破图），用 `public/temp/demo/` 下由 Seed 自己生成的渐变 SVG（见 Edu / Task / Problem / Shorts 的 `$demoBanner` 写法）。
- ⚠️ **截图脚本参数**：统一支持 `--pages=index,show`（单页快速自检）、`--no-full`（不出整页长图）、`--no-anim`（不出动图）、`--list`（只重写预览清单）；只截部分页面/部分格式时脚本必须传 `prune => false` 与 `clear => false`，否则会删掉其它页面的已有产物。
- ⚠️ **先切视口再导航**：`TestBrowser::setViewport()` 会重建浏览器 context（页面会回到空白页），必须先设置视口再访问页面，否则会截出空白图。
- ⚠️ **截图前必须让动画跑完**：主题普遍有滚动入场动画（`.reveal` 初始 `opacity:0`），直接截图会「全页缺内容 / 文字发糊」；`TestBrowser` 截图前固定执行「等页面脚本初始化（`load`）→ 分步滚到底部 → 等 1 秒 → 分步滚回顶部 → 等图片与绘制完成」，不要在业务侧绕过该流程（少了第一步会偶发缺内容）。
- ⚠️ **整页长图「左右半幅重复」**：浏览器全页截图约 10% 概率出现左右两半内容重复，`TestScreenShot` 已内置「左右半幅 RMSE 比对 + 自动重试」；遇到重复图不要手写截图逻辑绕过，重跑一次即可。
- ⚠️ **滚动动图**：`TestScreenShot::captureFrontAnimation()` 可生成滚动动图（`Temp/ScreenShotView/{pc,m}.<页面>.webp`，约 3.6fps 有损 webp、帧数按页长自适应，体积小；`Docs/module/preview.md` / `mobilePreview.md` 引用它），逐帧截图须传 `settle:false` + `clipViewport:true`（保证每帧尺寸一致），动图上传时不可被重新编码压缩（会丢动画）。
- ⚠️ **图片命名必须带设备前缀**：`Temp/ScreenShotImage/` 下所有截图统一为 `<mode>.<页面>.png`，`<mode>` 只能是 `pc` / `pcFull` / `m` / `mFull`（如 `pc.fooBar.png`、`mFull.fooBar.png`）；后台页面截图固定用 `pc.` 前缀（`capturePage` 内置 `mode` 选项，默认 `pc`），前台页面由 `captureFrontPages` 生成四组；同一页面同时保留前台与后台截图时，后台页面名加 `_admin` 后缀（如 `pc.order.png` 与 `pc.order_admin.png`），禁止出现无前缀文件名。
- ⚠️ **模块预览图清单**：`Docs/module/preview.md` / `mobilePreview.md` **每行写一个图片地址**（本地静态图写 `Temp/ScreenShotImage/pc.<页面>.png`，本地动图写 `Temp/ScreenShotView/pc.<页面>.webp`，远程写完整 `https://` 地址），禁止使用 Markdown 图片语法 `![](...)`、标题或其它说明文字。
- ⚠️ **预览图只收视口图，禁止整页长图**：`preview.md` 只写 `pc.<页面>.png`（1280×800）、`mobilePreview.md` 只写 `m.<页面>.png`（390×844）；`pcFull.` / `mFull.` 整页长图禁止进预览清单（市场按固定比例展示，长图会被压扁、左右留白），长图只用于本地自查。
- ⚠️ **手机模块不设电脑预览**：`module/*/resources/mobile|uniapp3` 存在的模块只写 `mobilePreview.md`，`preview.md` 保持为空（市场会把竖版手机图当电脑图展示，显示异常）。
- ⚠️ **打包上传自动处理预览图**：`Temp/` 目录（参考站归档 + 截图产物）**永远不进模块包**（`ModuleDeveloperUtil::packModule` 过滤 + 兜底校验，包里出现 `Temp/` 文件直接报错）；打包上传时若 `preview.md` / `mobilePreview.md` 引用了本地图片，必须由 `ModuleDeveloperUtil::packModule` 自动上传（AdminApi `admin_api/upload/image`，base64 原样上传不动图重编码）并把公网地址用于模块市场预览，源文件保持本地路径；上传配置走 `.env` 的 `MODULE_STORE_IMAGE_UPLOAD_SITE` / `MODULE_STORE_IMAGE_UPLOAD_KEY`，未配置且存在本地引用时打包直接报错（禁止静默丢预览图）；仅本地下载 zip（`downloadZip`）传 `['uploadPreview' => false]` 跳过上传。
- ⚠️ **模块脑图必须是缩进层级**：`Docs/module/content.md` 的 ```mind 块只能写「顶层不缩进、每层 +4 空格」的缩进层级（市场脑图渲染器只认缩进，`#`/`##` 标题语法会被原样显示成代码块），`packModule` 打包遇到标题语法直接报错。
- ⚠️ **`DESIGN.md` 不进模块包**：模块根目录的设计系统文档仅开发参考，`packModule` 已排除；模块运行时需要的说明一律写进 `README.md`。
- ⚠️ **`modstartVersion` 不低于 6.0.0**：`config.json` 声明的 `modstartVersion` 统一为 `>=6.0.0`（市场当前最低支持版本），发布预检会拦截低于 6.0.0 的声明。

## 模块资源与版权规范（通用，主题 / 非主题模块都适用）

- ⚠️ **删除 Source Map**：模块资源目录中的 `*.css.map` / `*.js.map` 一律删除，禁止入库与打包。
- ⚠️ **删除模板作者与版权署名**：第三方模板 / 参考站代码里的作者、来源、购买信息注释（如 BootstrapMade / Colorlib / TemplateMonster / ThemeForest）必须删除；开源库（Bootstrap、Swiper 等）的原始版权注释保留。
- ⚠️ **禁止外部 CDN 引用**：字体 / CSS / JS / 图片一律下载到模块资源目录本地引用，禁止 `http(s)://` 外部引用（必要外链改 `example.com`，备案链接 `beian.miit.gov.cn` 例外）。
- ⚠️ **字体授权**：内置字体只允许 SIL OFL 1.1 / Apache 2.0 开源字体（思源黑体 / 思源宋体 / 霞鹜文楷 / 得意黑 / Inter / Roboto 等）并随包附 `OFL.txt`，禁止打包商业字库（方正 / 汉仪 / 造字工房等）、系统字体（微软雅黑 / 苹方等）与「免费商用但禁止再分发」字体（MiSans / 鸿蒙 / 阿里普惠体）；校验方式：逐个字体文件核对授权文件与字体名白名单。
- ⚠️ **图片里的字形**：Logo / 品牌字标必须把文字**转曲为 `<path>`**（字形只能来自上述开源字体或自绘，SVG 内不留 `<text>` / `font-family`），示意图文字同样建议转曲；AI 生成的配图不得出现文字 / 字母 / 水印。
- ⚠️ **清理无用资源**：按视图与代码引用统计清理未被引用的图片 / 静态文件，避免打包体积膨胀。
- ⚠️ **复制代码必须做命名与版权检查**：从参考站或第三方模板复制的任何代码（CSS / JS / HTML / 类名 / id / 字体名 / 注释）都要检查并清除：建站平台专有前缀（如凡科 `fkw*` / `fk-*` / `jz*` / `g_*` / `J_*`）、作者署名、第三方统计 ID（`UA-` / `G-` / `GTM-` / `hm.baidu.com`）、需商业授权的专有字体；类名一律改为语义化自有命名。
- ⚠️ **文案与联系方式 Mock 化**：参考站的真实联系方式 / 公司名 / 品牌名 / 域名 / 备案号一律替换为标准 mock（电话 `010-88888888`、手机 `13800000000`、QQ `12345678`、微信 `wechat-mock`、邮箱 `service@example.com`、公司与域名虚构），避免侵权。
- ⚠️ **文案中文化**：拉丁占位文案（Lorem ipsum 等）与英文示例数据全部替换为有实际含义的中文；版权信息写「版权所有 保留所有权利」。

## 模块界面规范（通用）

- ⚠️ **文本溢出保护**：卡片 / 标题 / 列表等容器必须处理长文本（`overflow-wrap` / `text-overflow: ellipsis` / `line-clamp`），避免长链接、长单词、超长标题撑破布局。
- ⚠️ **界面完成后做整体评审**：界面开发完成后用**子代理**（或人工）做整体评审并逐条整改，禁止只看单个组件就收工。
- ⚠️ **界面动效**：卡片 / 区块加 hover 与滚动入场动效提升质感；只动 `transform` / `opacity`，位移 ≤1rem，必须支持 `prefers-reduced-motion` 降级，禁止引入外部动画库 CDN。
- ⚠️ **界面改动后用真实浏览器核对**：改动界面后应打开真实浏览器截图核对渲染效果（见「截图与临时目录规范」）。
- ⚠️ **简单渲染不用 Blade**：列表列、字段、状态/时间/备注/复制按钮等简单渲染一律用 `hookRendering` 直接返回转义（`htmlspecialchars($v, ENT_QUOTES, 'UTF-8')`）后的 HTML，不新建 Blade；仅整页或复杂布局才使用 Blade。
- ⚠️ **hookRendering 必须包 `AutoRenderedFieldValue`**：自定义 HTML 一律 `return AutoRenderedFieldValue::make($html)`（配合 `switch ($field->renderMode()) { case FieldRenderMode::GRID: case FieldRenderMode::DETAIL: ... }`），**禁止直接 return 字符串**——裸字符串会整行替换字段模板，详情页丢掉「标签 + 值区」结构（只剩一个没有标签的值）。
- ⚠️ **字段渲染模式只有 GRID / FORM / DETAIL**：定义见 `ModStart\Field\Type\FieldRenderMode`，查看（show）页是 `DETAIL`（`Detail` 构造时统一设置），**不存在 `FieldRenderMode::SHOW`**，引用常量前先打开定义处核对。

## 模块注册与目录规范（通用）

- ⚠️ **模块注册**：新增模块必须在 `config/module.php` 中注册（`'模块名' => ['enable' => true]`），并在 `.gitignore` 中加 `!/module/模块名/` 白名单（写在 `!/module/*/` 之类规则之后），否则模块无法提交 / 启用。
- ⚠️ **参考站原始资料归档**：参考站 HTML、下载的原始素材等「参考物」统一放 `module/*/Temp/Source/`（打包时排除），禁止在模块根目录新建 `html/` 之类的参考目录。
- ⚠️ **视图命名**：模块视图目录与文件统一 lowerCamelCase（如 `aigcpanelOfflineLicense`），禁止 `offline_license` 等 snake_case 或自创变体，以目录名 lowerCamelCase 为准。

## 版本与依赖升级规范（通用）

- ⚠️ **破坏性变更的版本号必须用户确认**：只有核心破坏性变更或模块破坏性变更、需要升级被依赖方并修正调用方依赖时，才必须先请用户选定版本号（大版本 / 小版本，附推荐项与被影响模块）；普通新增功能 / 缺陷修复按发布流程的版本号规则自动升版本，无需逐次询问。
- ⚠️ **核心破坏性变更必升核心版本**：修改 `vendor/modstart/modstart` 产生破坏性变更（删改既有 API / 改变既有行为语义，或新增模块、业务必须调用的 API）时，必须升级 `ModStart::$version`（版本号按上条经用户确认），并同步把用到该能力的模块 `config.json` 中 `modstartVersion` 提到 `>=新核心版本`。
- ⚠️ **模块破坏性变更必升模块版本**：修改 `module/Foo` 产生破坏性变更（删改对外方法/字段/配置键、改变既有行为语义）时，必须升级 `module/Foo/config.json` 的 `version`（可以先不发布），并同步把调用方模块 `config.json` 的 `require`（如 `"Foo:>=新版本"`）提到新版本，禁止让调用方继续声明旧版本依赖。
- ⚠️ **版本升级要带调用方自查**：改核心或改被依赖模块后，用 `rg -n -- 'Foo::|modstartVersion|require' module/<调用方>/config.json` 找出所有调用方，逐个核对版本声明；模块安装时 `ModuleInstallCommand` 会按 `modstartVersion` 与 `require` 校验，漏改会导致升级安装直接失败。
- ⚠️ **非破坏性改动不硬升版本**：纯内部实现调整、向后兼容的新增参数/新方法（旧调用方无需改动）不强制升版本，由发布流程按版本号规则决定（新增功能升次版本、修复升修订版本、破坏性变更升主版本）。

## 模块 README 与集成规范（通用）

模块级规范（支付、会员、通知、CLI、离线授权码等）**不再写在全局规范里**，一律写进对应模块的 `README.md`；`doc/*` 只保留跨模块通用的开发约定。

- ⚠️ **每个模块必须有 README.md**：`module/<模块>/README.md` 回答「这个模块提供什么能力 + 其他系统/模块怎么集成」——何时需要、安装启用、对外能力入口（Admin / Api / OpenApi / AdminCli / Web / Biz）、注册与调用示例、数据与配置、边界约束、检查清单；新建模块必须同时创建 README.md。
- ⚠️ **README 是索引**：说明内容多时 README 只保留概要 + 索引，详细手册放 `module/<模块>/Docs/manual/<主题>.md`（随模块包发布）；模块市场文档继续放 `module/<模块>/Docs/doc/<主题>.md`（发布时上传市场，不进安装包）。
- ⚠️ **集成前先读 README**：集成 / 调用任何模块（会员、支付、通知、CLI、离线授权码等）前，必须先读该模块 `README.md` 及其索引的手册，按其约定实现，禁止凭经验臆测接口、字段与回调时序。
- ⚠️ **README 随包发布**：`ModuleDeveloperUtil::packModule` 保留 `README.md` 与 `Docs/manual/`，排除 `Temp/`、`Docs/doc/`；新增/修改模块时接口、字段、注册方式、配置项有变化必须同步更新 README 与 `Docs/release.md`。
- ⚠️ **README 禁止 Temp 内容**：所有 `module/*/README.md` 面向集成方，禁止出现 `Temp/` 相关路径与说明（参考站归档、截图产物、临时素材、打包排除清单等一律不写），只写随包发布的目录与能力。
- 现存模块级说明入口：`module/PayCenter/README.md`（支付业务接入、金额字段、改价、支付按钮、支付通知）、`module/Member/README.md`（会员账号/登录态/VIP/积分/测试辅助）、`module/Notifier/README.md`（消息通知）、`module/AdminCli/README.md`（后台 CLI 接口与凭证授权）、`module/AIGCPanel/README.md`（离线授权码）、`module/ModuleDeveloper/README.md`（打包与发布）。

## 数据导入与部署自动导入（通用）

- ⚠️ **统一用模块 artisan 命令**：随代码发布的初始化数据（JSON / CSV / 素材）一律在模块 `Command/` 定义 `<模块名>:<动作>` 命令（如 `LatexEasy:sync`、`I18nDocument:sync`），导入逻辑写在命令里，禁止直接写进 `hook_deploy.php`。
- ⚠️ **线上追加在 deploy 脚本末尾**：在目标服务器 `public/hook_deploy.php` 的 `optimize` 之后追加一行 `shell_exec("php ../artisan <模块名>:<动作> 2>&1")` 与 `=== <模块名> Sync ===` 输出，写法与 `I18nDocument:sync` / `aigcpanel:asset-sync` 一致。
- ⚠️ **`public/hook_deploy.php` 不入库**：该文件由服务器本地维护，仓库不追踪（`.gitignore` 忽略 `public/hook_deploy.php`），仓库内同名文件保持原始内容；跨机器同步用独立脚本（base64 写入 + md5 校验）。
- ⚠️ **导入命令必须幂等**：按业务唯一键 upsert，默认只新增不覆盖后台手工改动，`--force` 才覆盖，并输出「新增 / 更新 / 跳过」统计。
- ⚠️ **本地按部署同目录验证**：`cd public && "$PHP_BIN" ../artisan <模块名>:<动作>`，第二次执行应全部跳过。
- 细节见 `doc/module.md`「数据导入与部署自动导入」。

## 目录与规范文件索引

开发相关规范已详细拆分，请查阅对应类目文档：

- 📖 **基础规范**: `doc/basic.md`
- 🏗️ **模块开发规范**: `doc/module.md`
- ⌨️ **CLI 接口规范 (AdminCli 目录、接口授权、脱敏、凭证)**: `doc/cli.md`
- 🐘 **PHP 开发规范 (Controller, Util 等)**: `doc/php.md`
- 🎨 **Blade 开发规范 (SUI, Tailwind等)**: `doc/blade.md`
- 🖼️ **落地页 / 静态页规范 (TailwindCSS + Blade 模板 + 样式注入)**: `doc/blade_tailwind.md`
- ⚛️ **Vue & JavaScript 开发规范**: `doc/vue_js.md`
- 📐 **界面设计系统 (SUI / Brick UI，设计令牌与视觉规范)**: 项目根 `DESIGN.md`（项目内存在时必读）
- 🔗 **依赖规范 (内置实现优先、第三方库移除路线)**: `doc/dependency.md`
- 🧩 **示例模块源码**（可对照复制写法）: `sources/module/Demo`、`sources/module/CmsThemeDemo`、`sources/module/BlogThemeDemo`
- 🧩 **模块级集成规范**: 见各模块 `module/<模块>/README.md`（支付 `PayCenter`、会员 `Member`、通知 `Notifier`、CLI `AdminCli`、离线授权码 `AIGCPanel`、打包 `ModuleDeveloper` …），细节手册在 `module/<模块>/Docs/manual/`

## 前端资源编译规范

模块如果包含 `resources/asset` 静态资源，修改资源文件后必须编译确保成功（Node 版本由该目录下 `.nvmrc` 指定，如 `14`）：

```bash
cd module/*/resources/asset
# 1) 先直接尝试编译，依赖可能已安装在父目录，Node 会向上查找 node_modules
./node_modules/.bin/webpack
./node_modules/.bin/gulp
# 2) 仅当直接运行不了（.bin 不存在 / 依赖缺失 / 报错）时，才安装依赖后重新编译
npm install
./node_modules/.bin/webpack
./node_modules/.bin/gulp
```

⚠️ **先直接运行再安装依赖**：必须先尝试直接运行编译命令，运行不了才执行 `npm install`，因为依赖有可能已安装在父目录，Node 会自动向上级目录查找 `node_modules`。

⚠️ **禁止软链接 `node_modules`**：需要安装依赖时，必须在目标模块的 `resources/asset` 目录下真实执行 `npm install`，禁止将其他目录（含 `vendor/modstart/modstart/resources/asset/node_modules`）的 `node_modules` 软链接过来使用，避免依赖污染与构建产物不一致。

⚠️ **基础库静态资源**：`vendor/modstart/modstart/resources/asset` 中的静态文件（含 `src/` 等源码）被修改时，必须参考模块编译步骤，在该目录下先直接执行 `./node_modules/.bin/webpack`、`./node_modules/.bin/gulp`，运行不了再 `npm install` 后编译。

⚠️ **按改动类型编译**：`gulp` 默认串行执行全部任务，其中 `build:js` 需 uglify 全部 vendor JS（ace/echarts/ueditor/xgplayer 等，耗时 6-7 分钟）；仅样式（Less/CSS）变更时只执行 `./node_modules/.bin/gulp build:less`（约 10 秒），仅 JS 变更时才执行 `./node_modules/.bin/gulp build:js` 与 `./node_modules/.bin/webpack`。

编译完成后需执行资源发布（如 `make PublishAsset` 或 `"$PHP_BIN" artisan modstart:module-install <Module> --force`），确保线上使用最新编译产物。

### uniapp 移动端（`resources/mobile`）

模块包含 `resources/mobile`（uniapp 工程，如 `MTiku`、`ExamMobile`）时，修改 `resources/mobile/src/**`（页面、组件、`config/setting.js` 等配置与页面白名单）后必须重新编译产物：

```bash
cd module/<Module>/resources/mobile
nvm use 14                                   # 以该目录 .nvmrc 为准（通常 14）
node module-build.cjs                        # 无参 = H5：npm install + npm run build:h5 + ModStart 集成处理
node module-build.cjs mp-weixin              # 小程序：只构建对应平台产物
node module-build.cjs --env test             # 先按 test.env 替换 API_BASE / 微信 appid，构建后自动恢复

cd ../../../..                               # 回到项目根目录
"$PHP_BIN" artisan modstart:module-install <Module> --force
```

⚠️ **uniapp 改源码必须重编译**：`module-build.cjs` 才会产出 `View/m/<module>/head.blade.php`、`body.blade.php` 与 `Asset/static/**`，只改 `src/` 不编译等于线上仍是旧逻辑。

⚠️ **uniapp 构建/开发脚本只有两个 Node 脚本**：`module-build.cjs`（构建，H5 走 ModStart 集成）与 `module-dev.cjs`（`npm run serve` 开发服务，支持 `--env` 替换 `API_BASE`）；不得新增 `build_h5.php`、`tools.php` 等 PHP 侧脚本，`constant.js` 等常量文件改为手工维护。

⚠️ **uniapp 产物即入库文件**：重编译后必须执行 `module-install <Module> --force` 同步已入库的 `public/vendor/<Module>/static/**`，并把 `Asset/static/**` 里新旧 chunk 的增删一并提交。

⚠️ **uniapp 编译 Node 版本**：必须用该目录 `.nvmrc` 指定的 Node（如 `14`），用本机默认高版本常直接编译失败。

⚠️ **`dist/` 不入库**：`resources/mobile/dist/` 已被 `.gitignore` 忽略，入库产物只认 `Asset/static/**` 与 `View/m/**`；`npm install` 造成的 `package-lock.json` 噪声若无依赖变更应回退。

### uniapp3 移动端（`resources/uniapp3`）

模块包含 `resources/uniapp3`（uni-app 3 + Vue 3 + Vite + TypeScript 工程，如 `RucerijiMobile`）时，修改 `src/**`（页面、组件、`config/setting.ts`、`pages.json`）后必须重新编译产物：

```bash
cd module/<Module>/resources/uniapp3
nvm use "$(cat .nvmrc)"                      # 以该目录 .nvmrc 为准（新模板为 24）
node module-build.cjs                        # 无参 = H5：npm install + uni build + ModStart 集成处理
node module-build.cjs mp-weixin              # 小程序：只构建对应平台产物
node module-build.cjs --env test             # 按 Vite mode 读取 .env.test / .env.test.local
node module-build.cjs --skip-install         # 依赖已装好时跳过 npm install

cd ../../../..                               # 回到项目根目录
"$PHP_BIN" artisan modstart:module-install <Module> --force
```

⚠️ **uniapp3 构建产物路径**：`module-build.cjs` 产出 `View/m/<module>/head.blade.php`、`body.blade.php` 与整个 `Asset/**`（构建时先清空再写入），只改 `src/` 不编译等于线上仍是旧逻辑。

⚠️ **uniapp3 配置在前端源码里**：接口地址 / 免登录页面 / tabBar 在 `src/config/setting.ts`，启动数据在 `src/config/bootstrap.ts`，页面路由在 `src/pages.json`；`src/config/token.less` + `tokens.ts` 是设计令牌，图标为 `src/icons/lucide/` 生成物（构建自动对齐）。

⚠️ **uniapp3 构建/开发脚本同样只有两个 Node 脚本**：`module-build.cjs` 与 `module-dev.cjs`（支持 `--env` / `--port` / `--host` / `--proxy`），不得新增 PHP 侧构建脚本。

⚠️ **新建 uniapp3 模块**：后台「模块开发助手」→ 创建模块 → 「Uniapp3移动端模块」，模板来自 `module/ModuleDeveloper/Stub/Uniapp3`。

⚠️ **未启用模块不能只改源码**：本次改动不可避免会带来无关的产物漂移（依赖指纹、历史源码落后于产物）时，必须在模块 `Docs/release.md` 注明「发版前需重编译」，不能默认产物与源码一致。

## HTML 页面图标规范（unplugin-icons）

- **图标库**：HTML 页面中的图标统一使用 `unplugin-icons`，支持内联 SVG，无需额外图片资源。
- **安装**：`unplugin-icons` 配合 `@iconify/json` 使用，在 `vite.config.ts` 中注册插件：
  ```ts
  import Icons from 'unplugin-icons/vite'
  export default { plugins: [ Icons({ compiler: 'vue3', autoInstall: true }) ] }
  ```
- **按需引入**：图标以虚拟模块方式按需导入，格式为 `~icons/<集合名>/<图标名>`：
  ```vue
  <script setup>
  import IconHome from '~icons/lucide/home'
  </script>
  <template>
    <IconHome class="w-4 h-4" aria-hidden="true" />
  </template>
  ```
- **自动导入（推荐）**：配合 `unplugin-vue-components` 实现零 import，在 `vite.config.ts` 中添加：
  ```ts
  import IconsResolver from 'unplugin-icons/resolver'
  import Components from 'unplugin-vue-components/vite'
  export default {
    plugins: [
      Components({ resolvers: [ IconsResolver({ prefix: 'i' }) ] }),
      Icons({ autoInstall: true })
    ]
  }
  ```
  模板中直接使用 `<i-lucide-home />`（`i-<集合>-<图标名>` 格式），无需手动 import。
- **图标集合优先级**：优先使用 `lucide`，其次 `mdi`、`carbon` 等 Iconify 支持的集合。
- **尺寸与无障碍**：图标尺寸统一用 TailwindCSS 类（`w-4 h-4`），装饰性图标必须加 `aria-hidden="true"`，功能性图标（独立按钮）须配合 `aria-label`。
- **禁止**：禁止在 HTML 页面中使用 `<img>` 标签引入图标，禁止手动内联 SVG 字符串，禁止引入字体图标（如 Font Awesome CDN）。

在开发业务功能、写接口、建模型或写前台视图之前，务必参考对应的详细规范内容。遇到异常逻辑时，统一使用 `BizException`。任何 PHP 改动在完成后必须做语法检查：个别文件用 `"$PHP_BIN" -l <文件>`，改动多个 PHP / Blade 文件时用 `"$PHP_BIN" vendor/modstart/modstart/scripts/file-syntax-smoke.php`（自动覆盖工作区所有已修改 / 新增 / 未跟踪的 PHP 文件，可用 `--path=` 限定目录）；共享文档中的命令示例一律写 `"$PHP_BIN"`，执行前按项目版本设定 `PHP_BIN`（Laravel 13 → `php85`、Laravel 9 → `php81`、Laravel 5.1 → `php56`），不写死 `php` / `php85`。


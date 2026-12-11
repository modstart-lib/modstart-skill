# 依赖规范（内置实现优先）

> 目标：`vendor/modstart/modstart` 与 `module/` 的代码**只依赖 Laravel**，其余能力全部由 `vendor/modstart/modstart/src/Misc`（或模块内 `QuickRun`）自带实现提供。
> 当前版本基线：`ModStart::$version = 6.0.0`，全部模块 `modstartVersion >= 6.0.0`。

## 1. 为什么会出现「同一能力有两份实现」

为了不破坏线上仍在直接使用第三方类的代码，去依赖分两步走，导致现在**内置实现与第三方库并存**：

| 层 | 现状 | 说明 |
| --- | --- | --- |
| 代码调用 | 只调用内置实现（`src/Misc/*`、`QuickRun/*`） | 业务代码已全部迁移，不再直接 `use` 第三方类 |
| 自动加载 | Composer 优先，内置副本作为**兜底** | `src/Misc/Bootstrap.php` 以 `spl_autoload_register` 追加注册，宿主装了同名包时先命中宿主版本 |
| Composer 依赖 | 第三方库**暂时保留** | `intervention/image`、`doctrine/dbal`、`jenssegers/agent`、`predis/predis`、`bacon/bacon-qr-code`、`arvenil/ninja-mutex`、`ezyang/htmlpurifier` 仍在 `require` 中，供线上旧代码兜底 |

即：**同名类可能来自两处**——内置副本（`src/Misc/<Lib>`）与仍然安装的第三方包。正常情况下两边行为一致；出现差异时以**内置实现**为准，第三方包只是兼容层。

## 2. 强制规则

1. 新增/修改代码**只能调用内置实现**（`src/Misc/*`、`Module\Vendor\QuickRun\*`），禁止 `use` 或 `new` 第三方库的类。
2. 内置实现缺失某能力时，先在内置库里补（并写 `FORK.md` 记录），不要回退到第三方库。
3. 遇到**尚未迁移**的第三方调用，必须在当次改动中一并迁移到内置实现（见第 4 节清单），不允许"先放着"。
4. 禁止在 `module/*/config.json` 之外新增 Composer 依赖声明；确需依赖时只能依赖 Laravel。
5. 第三方库将在后续版本**整体移除**（`composer require` 与 `vendor/<pkg>` 一起删），因此不允许再新增任何调用点。
6. 模块自带 SDK（`module/*/SDK`，如阿里云/腾讯云/七牛/AWS/Workerman 等）按"随模块打包的副本"管理，不属于 Composer 依赖，但**不得反向要求宿主安装对应 Composer 包**。

## 3. 内置实现清单（这些才是唯一允许的调用入口）

| 能力 | 内置入口 | 对应第三方库（待移除） |
| --- | --- | --- |
| 二维码 | `ModStart\Misc\BaconQrCode`（`QrcodeUtil`） | `bacon/bacon-qr-code` |
| 分布式锁 | `ModStart\Misc\NinjaMutex`（`LockUtil` / `DBLockUtil`） | `arvenil/ninja-mutex` |
| HTML 过滤 | `ModStart\Misc\HtmlPurifier`（`Misc\Html\Purifier`） | `ezyang/htmlpurifier` |
| Zip 打包 | `ModStart\Misc\Zipper`（`ZipUtil`） | `chumper/zipper`（历史内置） |
| 验证码 | `ModStart\Misc\Captcha`（GD 绘制） | `mews/captcha` + `intervention/image` |
| 图片处理 | `ModStart\Core\Util\Gd\GdImage`（`ImageUtil`） | `intervention/image` |
| 客户端识别 | `ModStart\Core\Util\AgentUtil`（内置 UA 规则） | `jenssegers/agent` |
| Schema 兼容 | `ModStart\Core\Compat\Schema\MySqlGrammar` | `doctrine/dbal` |
| 微信开发 | `Module\Vendor\QuickRun\Wechat` | `w7corp/easywechat` |
| Excel 读写 | `Module\Vendor\QuickRun\Excel` | `maatwebsite/excel` + `phpoffice/phpexcel` |
| Markdown | `Module\Vendor\Markdown\Markdown` | `league/commonmark` + `webuni` 表格扩展 |

## 4. 尚未移除的引用（后续必须修复）

| 位置 | 引用 | 现状 | 处理要求 |
| --- | --- | --- | --- |
| `module/Aicc/*`、`module/AiccAi/*` | `Robot\*` | 已加 `class_exists` 守卫，缺模块时降级 | Robot 模块随包提供后迁移为 `Module\Vendor\QuickRun\*` 实现 |
| `module/AiccConnect/Job/AiccConnectLeadsJob` | `TechSoft\ThirdParty\*` | 已加守卫与明确报错 | 对接 SDK 随包提供或内置到 `QuickRun` |
| `module/*/SDK/**` | 云厂商/IM SDK | 随模块打包 | 保持现状，不要求宿主装 Composer 包 |

## 5. 审计方法（改完必须自查）

```bash
# 1) 全仓扫描非 Laravel 依赖（排除模块自带 SDK 与内置副本）
grep -rE "^use (Predis|Intervention|Jenssegers|Doctrine|GuzzleHttp|Overtrue|Maatwebsite|PhpOffice|Webuni|Jaybizzle|EasyWeChat)\\\\" \
  vendor/modstart/modstart/src module --include='*.php' | grep -v '/SDK/\|/vendor/\|/Temp/'

# 2) 语法与兼容性
"$PHP_BIN" vendor/modstart/modstart/scripts/file-syntax-smoke.php --path=vendor/modstart/modstart/src --path=module

# 3) 回归（只跑受影响范围）
"$PHP_BIN" artisan modstart:seed-test --module=<Module> --phase=biz
```

判定标准：**扫描结果为空**（除 `Robot` / `TechSoft` 两处已守卫的可选项外）。

## 6. 第三方库移除的验收条件（未来版本执行）

1. `grep` 审计为空（含 `Robot` / `TechSoft` 两处已迁移）。
2. `vendor/modstart/modstart/composer.json` 的 `require` 只剩 `php` 与 `ext-*`。
3. 删除 `vendor/<pkg>` 后全量 `seed-test --reset` 通过。
4. 每个内置库目录保留 `FORK.md`（来源、基线版本、本地改动、上游同步方式、License）。

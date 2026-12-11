<p align="center">
  <img src="./assets/readme/hero.svg" width="100%" alt="modstart-skill：8 份规范文档与 3 个示例模块，运行环境为 PHP 5.6 / 7.0 / 8.1 / 8.5 与 Laravel 5.1 / 9 / 13；右侧列出 CLI 三件套、只调内置实现、禁用 PHP 8 函数三条硬性规则">
</p>

AI 写 ModStart 代码，错法很集中：在 Blade 里写 `@php`、用 `str_starts_with()` 这类 PHP 8 函数、把表名当字符串传给 `ModelUtil`、CLI 接口只写控制器不写 `api.json`、一条测试没跑也说通过。这个仓库把这几种错按类目写成硬性规则，再配 3 个能对照的示例模块。

## 规范索引

`SKILL.md` 管流程，细节按类目拆在 `doc/` 下：

| 文件 | 回答什么 |
| --- | --- |
| `SKILL.md` | 通用规范：模块注册、开发流程、测试口径、截图与临时目录、发布约定 |
| `doc/basic.md` | 基础原则、测试写法（describe / TestUi）、检查脚本约定 |
| `doc/module.md` | 模块结构、路由、批量导入、版本升级、README 与预览图 |
| `doc/php.md` | Controller / Model / Util 写法，PHP 5.6 高频坑 |
| `doc/blade.md` | Blade 与 SUI / Tailwind-Like 视图约定 |
| `doc/vue_js.md` | 资源编译，uni-app 2 与 uniapp3 的构建脚本 |
| `doc/cli.md` | AdminCli 三件套、凭证授权、字段脱敏 |
| `doc/dependency.md` | 只依赖 Laravel，内置实现优先的迁移路线 |

## 示例模块

三个都是完整模块源码（`config.json`、`Admin/`、`View/`、`Core/` 齐全），可以对照结构复制，也可以放进项目 `module/` 启用；`Demo` 依赖 `Vendor`，两个主题分别依赖 `Cms` 和 `Blog`。

| 模块 | 版本 | 演示什么 |
| --- | --- | --- |
| `Demo` | 2.4.0 | 后台 Grid / Form / 树形列表 / Widget / Vue 组件 / 导入导出 / ECharts |
| `CmsThemeDemo` | 1.5.0 | CMS 主题：站点模板 Provider、主题 Provider、预览图清单 |
| `BlogThemeDemo` | 1.0.0 | 博客主题：PC 与移动端页面、留言板表单、主题配置 |

## 装进去

```bash
git clone https://github.com/modstart-lib/modstart-skill.git
cp -r modstart-skill/skills/modstart ~/.agents/skills/modstart
```

放到 `~/.claude/skills/modstart`、`<workspace>/skills/modstart` 也行，或者让 Agent 直接指向 `skills/modstart/SKILL.md`。之后不用额外命令，在对话里描述需求即可。

## 一次改动长什么样

<p align="center">
  <img src="./assets/readme/workflow.svg" width="100%" alt="四步流程：提需求、读 SKILL.md、读 doc 与 sources 对照、写完用 php -l 和定向测试校验">
</p>

比如这么一句：

> 给会员模块加一个后台列表，显示昵称、手机号、注册时间；再加一个 CLI 接口返回同样的列表。

Agent 先读 `SKILL.md` 定规范和开发步骤，再翻开 `doc/module.md`、`doc/cli.md`、`doc/php.md`，到 `sources/module/Demo` 找 Grid、表单和 API 控制器的现成写法，写完跑：

```bash
"$PHP_BIN" -l module/Member/Admin/Controller/MemberController.php
"$PHP_BIN" artisan modstart:seed-test --module=Member --phase=seed,api,biz,ui
```

`PHP_BIN` 按项目版本取：

| Laravel | PHP | `PHP_BIN` |
| --- | --- | --- |
| 5.1 | 5.6 / 7.0 | `php56` |
| 9 | 8.1 | `php81` |
| 13 | 8.5 | `php85` |

定向测试只跑受影响的模块，默认不重建数据库。

## 适用边界

- 这些命令要在真实的 ModStart 项目里跑；单独 clone 本仓库只能读规范。
- 语法按最老的一档卡：`??`、箭头函数、`str_contains()` 这类 7+ / 8+ 写法都在禁用列表里，PHP 5.6 的项目才不会炸。只跑 8.1 / 8.5 的项目，这条限制多半用不上。
- 改模块资源要 Node 14（uniapp3 模板为 24），编译产物入库，`dist/` 不入库。
- 技能禁止 Agent 自动 `git commit` / `git push`：提交命令只输出，由你执行。

## 协议

Apache License 2.0，见 [LICENSE](LICENSE)。有问题或改法，提到 [Issues](https://github.com/modstart-lib/modstart-skill/issues)。

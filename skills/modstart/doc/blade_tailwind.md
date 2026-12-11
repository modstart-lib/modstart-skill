# Blade + TailwindCSS 静态页面（落地页）开发规范

**适用场景（优先使用）**：前端**落地页 / 产品页 / 专题页 / 活动页 / 独立应用页**等"整页静态界面"，**优先按本规范生成与维护**——整页用原生 TailwindCSS 工具类实现，样式由项目自带的 `Vendor:BladeTailwindInject` 命令编译注入成独立 CSS 文件。

后台页面、模块常规视图（列表 / 表单 / 详情 / 弹窗）仍按 `doc/blade.md` 的 SUI（`ub-`）/ Tailwind-Like（`tw-`）写法，不要为了做落地页去改造这些页面。

## 1. 与 `doc/blade.md` 的关系

| 场景 | 类名写法 | 样式来源 |
| --- | --- | --- |
| 后台页面、模块常规视图 | SUI `ub-*` / Tailwind-Like `tw-*` | 主题自带 `public/asset/theme/default/style.css` |
| 落地页 / 静态页（本规范） | 原生 TailwindCSS 工具类（`flex` / `grid` / `text-*` …） | `Vendor:BladeTailwindInject` 编译出的独立 CSS 文件 |

- **同一个页面内不要混用**：落地页整页统一用 TailwindCSS 工具类；`ub-container`（限宽容器，来自 SUI）是唯一允许出现的 SUI 类。
- `ub-` 元素上**不要**再叠加 TailwindCSS 工具类或 `tw-` 类，优先级互相覆盖。
- 需要覆盖框架默认样式时，用页面内 `<style>`（见「滚动动画规范」的 `#pageContainer` 示例），不要手改编译产物 CSS。
- 视觉规范（色彩 / 间距 / 圆角 / 字号层级 / 阴影）仍遵循项目根 `DESIGN.md`，只是落地页用 TailwindCSS 工具类表达，禁止出现零散的"魔法值"硬编码。

## 2. Blade 页面模板结构

所有落地页必须严格遵循以下结构：

```blade
@extends($_viewFrame)

{{-- 浏览器标题：主题 frame 会渲染成 "<pageTitleMain> | 站点名" --}}
@section('pageTitleMain')页面标题@endsection

@section('headAppend')
    @parent
    <link id="pageStyle" rel="stylesheet" href="@asset('path/to/page.css')" />
@endsection

@section('bodyContent')
    <div id="pageContainer">
        {{-- 固定宽度内容区：用 ub-container 包裹 --}}
        <div class="ub-container">
            {{-- 正文内容 --}}
        </div>

        {{-- 水平全宽区块（如 Banner、通栏背景色块）：不用 ub-container --}}
        <div class="w-full bg-blue-600 py-16">
            {{-- 全宽内容，内部如需限宽可自行用 max-w-* mx-auto --}}
        </div>
    </div>
@endsection
```

需要完全自控 SEO 标题时，用下面三行替代 `pageTitleMain`（与现有落地页一致）：

```blade
@section('pageTitle')产品名 - 一句话卖点@endsection
@section('pageKeywords')关键词1,关键词2@endsection
@section('pageDescription')页面描述，面向搜索结果展示。@endsection
```

**关键约束：**

- `<div id="pageContainer">` 是最外层容器，**不可省略**，CSS 注入命令依赖此 ID 做选择器作用域隔离（所有生成的规则都会加 `#pageContainer` 前缀）。
- `ub-container` **按需使用**，仅在需要固定宽度居中的内容区添加：
  - **需要**：普通正文、表单、列表、卡片等有固定最大宽度的区块
  - **不需要**：背景水平全宽的 Banner、通栏色块、Hero 区域、全屏分割线等
- 全宽区块内部若需限制内容宽度，用 `max-w-screen-lg mx-auto px-4` 等工具类自行控制，不使用 `ub-container`。
- `<link id="pageStyle">` 占位符必须保留，命令会自动推导 CSS 输出路径并更新 `href`。
- 页面内容仅使用 TailwindCSS 工具类，不手写内联样式（`style="..."`）。
- **禁止引入外部 CDN 的 TailwindCSS**。
- **禁止使用 Google Fonts 或任何第三方字体服务**（`fonts.googleapis.com`、`fonts.gstatic.com`、`cdnjs` 等），字体统一用系统字体栈（`font-sans`、`font-serif`、`font-mono` 等 Tailwind 内置字体工具类）。
- **禁止引入任何外部 CDN 静态资源**（外部 CSS / JS / 字体文件 / 字体图标库 / 图片等），所有资源必须内联（如 SVG）或使用项目自有资产（`@asset()`）。
- ⚠️ **Blade 注释必须使用 ASCII 连字符**：`{{-- --}}` 中的 `--` 必须是标准 ASCII 连字符（U+002D），禁止使用 Unicode 破折号如 `─`（U+2500）或 `—`（U+2014），否则 Blade 引擎会把 `{{` 当成 PHP 输出导致 `syntax error`。

## 3. CSS 文件路径映射规范

命令根据 Blade 文件所在路径**自动推导** CSS 输出位置和 `@asset` 引用路径，无需手动指定：

| Blade 文件路径 | 输出 CSS 路径 | `@asset` href |
| --- | --- | --- |
| `resources/views/theme/default/pc/<file>.blade.php` | `public/theme/default/page/<file>.css` | `theme/default/page/<file>.css` |
| `resources/views/theme/default/pc/<group>/<file>.blade.php` | `public/theme/default/page/<group>-<file>.css` | `theme/default/page/<group>-<file>.css` |
| `module/<Module>/View/pc/<file>.blade.php` | `module/<Module>/Asset/css/page/<file>.css` | `vendor/<Module>/css/page/<file>.css` |
| `module/<Module>/View/pc/<group>/<file>.blade.php` | `module/<Module>/Asset/css/page/<group>-<file>.css` | `vendor/<Module>/css/page/<group>-<file>.css` |

命令通过向上查找 `artisan` 文件定位 Laravel 项目根目录，Blade 文件必须位于 Laravel 项目内。

## 4. section 选择规范：是否包含顶部导航

| section | 说明 |
| --- | --- |
| `@section('bodyContent')` | **不含顶部导航和底部内容**，框架自动渲染导航和底部，正文只写页面内容 |
| `@section('body')` | **自行渲染完整页面**，HTML 内容须包含顶部导航结构 |

**默认使用 `bodyContent`**。仅在需要完全自定义页面结构（如全屏落地页、独立登录页）时才使用 `body`。

使用 `@section('body')` 时的顶部导航示例：

```blade
@section('body')
    <div id="pageContainer">
        <!-- 顶部导航 -->
        <header class="flex items-center justify-between h-14 px-6 bg-white border-b border-gray-200">
            <div class="flex items-center gap-3">
                <svg class="w-6 h-6 text-blue-600" viewBox="0 0 24 24" fill="currentColor">...</svg>
                <span class="text-base font-semibold text-gray-800">应用名称</span>
            </div>
            <nav class="flex items-center gap-4">
                <a href="#" class="text-sm text-gray-600 hover:text-blue-600">菜单项</a>
            </nav>
        </header>
        <!-- 页面正文 -->
        <div class="ub-container">
            {{-- 页面内容 --}}
        </div>
    </div>
@endsection
```

## 5. 图标与图片规范

**禁止在生成的 HTML 中使用任何 Emoji 表情**（包括 🎉 ✅ 🚀 等所有 Unicode emoji）。

Blade 静态页不经 Vite 构建，图标统一用**内联 SVG**，图标参考 `unplugin-icons` 支持的图标集（`lucide` 优先，其次 `mdi`、`heroicons`、`tabler`）；图标集与尺寸 / 无障碍约定见 `SKILL.md`「HTML 页面图标规范（unplugin-icons）」。若页面本身在 Vue 构建链内，则按该章节用 `~icons/<集合名>/<图标名>` 组件形式。

**规范：**

- 直接将 SVG 路径内联到 HTML，不引入外部图标字体或 JS 库。
- 颜色通过 `fill="currentColor"` / `stroke="currentColor"` 继承，再用 TailwindCSS 的 `text-*` 类控制颜色。
- 尺寸用 `class="w-5 h-5"` 等工具类控制，不写固定 `width` / `height` 属性。
- 装饰性图标加 `aria-hidden="true"`；独立作按钮时补 `aria-label`。
- 图片一律用项目自有资产（`@asset()`）或 `data:` 内联，禁止外链第三方图床。

**示例（以 heroicons 的 check-circle 为例）：**

```html
<!-- 成功状态图标，绿色 -->
<svg class="w-5 h-5 text-green-500" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
    <path stroke-linecap="round" stroke-linejoin="round"
          d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
</svg>

<!-- 警告图标，黄色 -->
<svg class="w-5 h-5 text-yellow-500" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
    <path stroke-linecap="round" stroke-linejoin="round"
          d="M12 9v2m0 4h.01M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z"/>
</svg>
```

## 6. 自适应不同设备规范

所有页面必须遵循**移动优先（Mobile First）**原则，默认样式针对手机，再通过响应式前缀向上覆盖。

### TailwindCSS 断点对照

| 前缀 | 最小宽度 | 典型设备 |
| --- | --- | --- |
| 无前缀 | 0px | 手机（默认） |
| `sm:` | 640px | 大屏手机 / 横屏手机 |
| `md:` | 768px | 平板 |
| `lg:` | 1024px | 笔记本 / 桌面 |
| `xl:` | 1280px | 大屏桌面 |

### 布局规范

```html
<!-- 列数自适应：手机1列 → 平板2列 → 桌面3列 -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">...</div>

<!-- 间距自适应 -->
<div class="p-4 md:p-6 lg:p-8">...</div>

<!-- 字号自适应 -->
<h1 class="text-xl md:text-2xl lg:text-3xl font-bold">...</h1>

<!-- 隐藏/显示控制 -->
<div class="hidden md:block">仅平板及以上显示</div>
<div class="block md:hidden">仅手机显示</div>
```

### 常用模式

**导航栏**：手机折叠为汉堡菜单，平板及以上展开横排。

**表单**：手机单列全宽，`md:` 起双列布局，标签左对齐。

**卡片列表**：手机竖排全宽，`md:` 起 2 列，`lg:` 起 3~4 列。

**弹窗/侧边栏**：手机全屏覆盖，`md:` 起固定宽度居中显示。

**表格**：手机横向滚动（`overflow-x-auto`），`lg:` 起正常展示所有列。

### 强制要求

- 不得出现固定像素宽度（如 `w-[375px]`），一律使用响应式工具类或百分比。
- 触摸目标（按钮、链接）最小高度 `h-10`（40px），手机上适当加大为 `h-12`。
- 字号最小 `text-sm`（14px），正文默认 `text-base`（16px）。

## 7. 滚动动画规范

为避免静态页面展示过于死板，页面可引入并使用内置的滚动动画库 `public/asset/common/scrollAnimate.js`。

**规范用法：**

1. 页面底部（或头部）引入动画组件：`<script src="@asset('asset/common/scrollAnimate.js')"></script>`
2. 给需要出现动画的元素添加 `data-scroll-animate="你的动画类名"`。
3. `scrollAnimate.js` 会在元素进入视图时，把 `data-scroll-animate` 的值转成 `class` 附加到元素上，并移除该 attribute。
4. 为确保元素进入前不可见，需在头部配置隐藏与关键帧样式：

```blade
@section('headAppend')
    @parent
    <link id="pageStyle" rel="stylesheet" href="@asset('path/to/page.css')" />
    <style>
        /* 初始状态隐藏 */
        [data-scroll-animate] { opacity: 0; }
        /* 定义动画与最终状态 */
        .tw-animate-fade-in-up {
            animation: twFadeInUp 0.8s cubic-bezier(0.16, 1, 0.3, 1) forwards;
        }
        @keyframes twFadeInUp {
            from { opacity: 0; transform: translateY(30px); }
            to { opacity: 1; transform: translateY(0); }
        }
        /* 队列动画延迟 */
        .delay-100 { animation-delay: 100ms; }
        .delay-200 { animation-delay: 200ms; }
        .delay-300 { animation-delay: 300ms; }
    </style>
@endsection
```

然后在内容区域中使用：

```html
<div class="delay-100" data-scroll-animate="tw-animate-fade-in-up">第一块</div>
<div class="delay-200" data-scroll-animate="tw-animate-fade-in-up">第二块</div>
```

尊重系统偏好：动画相关的 `<style>` 建议同时给出 `@media (prefers-reduced-motion: reduce)` 关闭动画的兜底。

## 8. 注入 Tailwind CSS 样式

页面代码生成或修改后，**必须**执行项目自带的 Artisan 命令，把 CSS 编译并写入独立文件（`<link>` 内联的是编译产物，手改不会生效）：

该命令由 ModStart 通用功能包 `module/Vendor` 提供（`Vendor:BladeTailwindInject`）：

```bash
# 单个 / 多个文件（位置参数与 --html 等价）
php artisan Vendor:BladeTailwindInject module/Buyer/View/pc/task/list.blade.php
php artisan Vendor:BladeTailwindInject --html a.blade.php --html b.blade.php

# 目录批量（递归处理其下所有 *.blade.php）
php artisan Vendor:BladeTailwindInject --path module/Buyer/View/pc

# watch 模式（开发阶段使用）
php artisan Vendor:BladeTailwindInject --html a.blade.php --watch
```

**参数说明：**

| 参数 | 说明 |
| --- | --- |
| `<blade>` / `--html <路径>` | 目标 Blade 文件路径（可多次指定以批量处理） |
| `--path <目录>` | 递归处理目录下所有 `*.blade.php` |
| `--watch` | 可选。监听文件变动，自动重新编译 |

> 该命令依赖 Node.js，首次运行会自动把编译依赖安装到 `~/.cache/modstart-tailwindcss-inject`，之后离线复用。

## 9. 工作流程

1. **用户描述界面需求** → 理解页面结构、功能和视觉要求；先在现有落地页里找同类实现对照（见「参考实现」）。
2. **生成 Blade 代码** → 严格按上述模板结构，使用 TailwindCSS 工具类实现界面。
3. **写入文件** → 保存到对应的 Blade 路径（主题页 `resources/views/theme/default/pc/...`，模块页 `module/<Module>/View/pc/...`），注意路径决定 CSS 输出位置。
4. **注入 CSS** → `php artisan Vendor:BladeTailwindInject <blade文件>`，自动编译 CSS 到独立文件并更新 `<link id="pageStyle">` 的 href。
5. **验证页面** → 按 `SKILL.md`「页面渲染验证」启动真实服务，手机 / 平板 / 桌面三档宽度各截图确认（响应式、全宽区块、动画、无外部资源请求）。
6. **确认完成** → 告知用户 Blade 路径、生成的 CSS 路径与字节数。

## 10. 命令机制说明

`Vendor:BladeTailwindInject` 命令（由 `module/Vendor` 通用功能包提供，实现见 `module/Vendor/Command/BladeTailwindInjectCommand.php` 与同目录 `tailwind/inject-tailwindcss-style.cjs`）的核心逻辑：

1. **依赖管理**：编译脚本随命令放在项目内 `module/Vendor/Command/tailwind/inject-tailwindcss-style.cjs`，首次运行时自动在 `~/.cache/modstart-tailwindcss-inject/` 安装 `tailwindcss`、`postcss`、`clean-css` 等依赖，之后离线复用，不依赖任何外部工具链。
2. **路径推导**：向上查找 `artisan` 文件定位项目根，根据 Blade 文件路径自动映射 CSS 输出路径和 `@asset` href。
3. **CSS 生成**：扫描 Blade 文件中所有 TailwindCSS 类名，仅生成用到的工具类 CSS。
4. **选择器前缀**：给所有 CSS 规则加上 `#pageContainer` 前缀，避免与页面其他样式冲突。
5. **CSS 压缩**：通过 `clean-css` 压缩最终 CSS，减小文件体积。
6. **写入独立文件**：把压缩后的 CSS 写入推导出的输出路径，并更新 Blade 中 `<link id="pageStyle">` 的 href 属性。

## 11. 自检清单（提交前逐条确认）

- [ ] `@extends($_viewFrame)`、`<div id="pageContainer">`、`<link id="pageStyle">` 三件套齐全。
- [ ] `<link id="pageStyle">` 的 href 与「CSS 文件路径映射」一致，且已执行注入命令（CSS 文件已生成 / 有更新）。
- [ ] 整页无 emoji、无外部 CDN / 字体 / 图片引用，图标为内联 SVG。
- [ ] 无固定像素宽度，手机 / 平板 / 桌面三档宽度都验证过。
- [ ] `{{-- --}}` 注释全部使用 ASCII 连字符；页面内没有 `@php ... @endphp`。
- [ ] 视觉令牌（色彩 / 间距 / 圆角）符合 `DESIGN.md`。

## 12. 参考实现

优先对照项目内已有的落地页，不要重新发明结构：

- `resources/views/theme/default/pc/apps/quotapanel/index.blade.php`（完整落地页：通栏 Hero、卡片列表、滚动动画、自定义 `#pageContainer` 背景）
- `resources/views/theme/default/pc/apps/awesomex/index.blade.php`、`resources/views/theme/default/pc/apps/prochub/index.blade.php`
- 模块内页面：`module/<Module>/View/pc/**/*.blade.php`（体验命令的测试用例见 `module/Vendor/Test/Biz/BladeTailwindInject.php`）

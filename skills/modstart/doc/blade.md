# Blade 模板及视图开发规范

- ⚠️ **落地页 / 静态页另走一套**：整页静态界面（落地页、产品页、专题页、活动页、独立应用页）**优先**按 `doc/blade_tailwind.md` 的 TailwindCSS + Blade 模板流程生成（原生 Tailwind 工具类 + `Vendor:BladeTailwindInject` 注入独立 CSS），不在本文的 SUI / Tailwind-Like 体系里硬拼；后台页面与模块常规视图继续按本文执行。
- **样式说明**：使用内置的 SUI 类（`ub-` 前缀）和 Tailwind-Like 类（`tw-` 前缀）。
  - **禁止同时混合使用 SUI 和 Tailwind-Like 类**（SUI优先级可能覆盖）。
  - 若需修改 SUI 默认样式，使用内联样式（`inline style`），而不叠加 Tailwind-Like。
- **组件规范**：
  - 面包屑**必须使用 `ub-breadcrumb`** 统一样式，禁止自定义HTML实现。
- **静态资源**：
  - 使用 `@asset('path/to/file')` 引入 public 下文件。路径无需加上 public，如 `<script src="@asset('static-assets/index.js')">`。
- **代码规范**：
  - **仅禁止 `@php ... @endphp`**（Laravel 5.1 不支持，编译后原样输出导致 `Undefined variable`），内嵌 PHP 一律用原生 `<?php ... ?>`；`@if`/`@foreach` 等其他 Blade 指令正常使用。
  - **禁止使用 `@json($var)`**，在模板中输出 JSON 数据一律使用 `{!! json_encode($var, JSON_UNESCAPED_UNICODE) !!}`。
  - 严禁在 Blade 内大段编写 PHP 业务逻辑。
  - 输出可能未定义的变量时，统一使用 `empty($var) ? '' : $var`，禁止使用 `$var ?? ''` 或旧版 `$var or ''` 语法。例：`{!! empty($content) ? '' : $content !!}`。

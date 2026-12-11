# Vue 和 JavaScript 开发规范

- 统一在功能或模块内部隔离，避免污染全局命名空间。
- **禁止在 Vue 组件中直接使用 `fetch` 或 `axios`**，统一使用 `this.$api.post` / `this.$api.get`。
- 验证码图片接口返回 JSON（`res.data.image` 为 `data:image/png;base64,...`），直接赋给 `:src`，无需 blob 转换。

## PC 端静态资源编译规范

模块如果包含 `resources/asset` 静态资源，修改资源文件后必须进入该目录编译（Node 版本由该目录下 `.nvmrc` 指定，如 `14`）：

```bash
cd module/*/resources/asset
npm install
./node_modules/.bin/webpack
./node_modules/.bin/gulp
```

⚠️ **禁止软链接 `node_modules`**：编译必须在目标模块的 `resources/asset` 目录下真实执行 `npm install`，禁止将其他目录（含 `vendor/modstart/modstart/resources/asset/node_modules`）的 `node_modules` 软链接过来使用，避免依赖污染与构建产物不一致。若 `vendor/modstart/modstart/resources/asset` 需要构建依赖，应在该目录下真实执行 `npm install`。

⚠️ **基础库静态资源**：`vendor/modstart/modstart/resources/asset` 中的静态文件（含 `src/` 等源码）被修改时，必须参考模块编译步骤，在该目录下执行 `npm install`、`./node_modules/.bin/webpack`、`./node_modules/.bin/gulp` 完成编译。

⚠️ **按改动类型编译（避免全量编译过慢）**：`gulp` 默认串行执行全部任务，其中 `build:js`（uglify 全部 vendor JS，如 ace/echarts/ueditor/xgplayer）耗时 6-7 分钟。
- 仅样式（Less/CSS）变更：只执行 `./node_modules/.bin/gulp build:less`（约 10 秒），无需 `gulp` 全量，也无需 `webpack`。
- 仅 JS 变更：执行 `./node_modules/.bin/gulp build:js` 与 `./node_modules/.bin/webpack`。
- 无法判断或首次全量构建：才执行完整 `webpack` + `gulp`。

编译完成后需执行资源发布（如 `make PublishAsset` 或 `"$PHP_BIN" artisan modstart:module-install <Module> --force`），确保线上使用最新编译产物。

## 移动端 uni-app 编译规范

移动端基于 uni-app + Vue 2 开发，每个模块的源码位于 `module/<ModuleName>Mobile/resources/mobile/` 目录下。

### 项目结构

```
module/<ModuleName>Mobile/resources/mobile/
├── src/                    # 源码目录
│   ├── manifest.json       # uni-app 配置文件（appid、各平台配置）
│   ├── pages.json          # 页面路由配置
│   ├── main.js             # 入口文件
│   ├── App.vue             # 根组件
│   └── pages/              # 页面组件
├── module-build.cjs        # 构建脚本（默认 H5 + ModStart 集成）
├── module-dev.cjs          # 开发服务脚本（npm run serve）
├── package.json            # npm 依赖与脚本
├── babel.config.js
├── postcss.config.js
├── tsconfig.json
└── node_modules/
```

### 编译方式

进入对应模块的 `resources/mobile` 目录后执行（Node 脚本，不需要 PHP）：

| 目标平台 | 命令 | 说明 |
|---------|------|------|
| **H5** | `node module-build.cjs` | 推荐方式。自动执行 `npm install` → `npm run build:h5`，然后将编译产物处理为 ModStart Blade 模板（`View/m/<模块名>/head.blade.php`、`body.blade.php`）和静态资源（`Asset/static/`），最后提示执行 `"$PHP_BIN" artisan modstart:module-install <Module> --force` 更新静态资源。 |
| H5 | `node module-build.cjs h5` | 同上，显式指定平台。 |
| H5 | `npm run build:h5` | 仅编译 H5，不执行 ModStart 集成处理（产物在 `dist/build/h5/`，不会被模块引用）。 |
| **微信小程序** | `node module-build.cjs mp-weixin` | 编译到微信小程序，产物在 `dist/build/mp-weixin/`（等价 `npm run build:mp-weixin`）。 |
| 支付宝小程序 | `node module-build.cjs mp-alipay` | 编译到支付宝小程序。 |
| 百度小程序 | `node module-build.cjs mp-baidu` | 编译到百度小程序。 |
| 头条小程序 | `node module-build.cjs mp-toutiao` | 编译到头条/抖音小程序。 |
| QQ 小程序 | `node module-build.cjs mp-qq` | 编译到 QQ 小程序。 |
| 360 小程序 | `node module-build.cjs mp-360` | 编译到 360 小程序。 |
| 快手小程序 | `node module-build.cjs mp-kuaishou` | 编译到快手小程序。 |
| 飞书小程序 | `node module-build.cjs mp-lark` | 编译到飞书小程序。 |
| App 端 | `node module-build.cjs app-plus` | 编译到原生 App（Android/iOS），`apk` / `app` 为别名。 |
| 快应用 | `node module-build.cjs quickapp-webview` | 编译到快应用。 |

### 开发调试

| 模式 | 命令 | 说明 |
|------|------|------|
| H5 开发 | `node module-dev.cjs` | 启动 H5 开发服务器，默认端口 20000（见 `manifest.json` 中 `h5.devServer.port`），支持热更新；`--env <name>` 可先按 `<name>.env` 替换 `setting.js` 的 `API_BASE`，退出后自动恢复。 |
| H5 开发 | `npm run dev:h5` | 等价的原始 npm 命令（不带环境变量替换）。 |
| 微信小程序开发 | `npm run dev:mp-weixin` | 监听模式编译微信小程序，配合微信开发者工具使用。 |
| 支付宝小程序开发 | `npm run dev:mp-alipay` | 监听模式编译支付宝小程序。 |

### 注意事项

- **编译前请先进入 `resources/mobile` 目录**，`module-build.cjs` / `module-dev.cjs` 会校验当前工作目录（脚本按所在目录推断模块名与产物路径，不能从别处调用）。
- **H5 编译必须使用 `node module-build.cjs`**（而非直接 `npm run build:h5`），因为该脚本会自动处理 CDN 路径替换、生成 Blade 模板、复制静态资源到模块 Asset 目录。
- **环境变量替换**：`node module-build.cjs --env test` / `node module-dev.cjs --env test` 会读取 `test.env`（`API_BASE`、`WEIXIN_APP_ID`，值用单/双引号包裹），构建或退出后自动恢复原文件。
- **只有两个构建/开发脚本**：`module-build.cjs` 与 `module-dev.cjs`。不得再引入 `build_h5.php`、`tools.php`、`tools.config.json` 等 PHP 侧脚本；`src/config/constant.js` 与 `src/static/image/` 内的资源改为手工维护（原 `DumpConstant` / `SyncAsset` 能力已废弃）。
- **修改模块源码后**，需要重新编译并执行 `"$PHP_BIN" artisan modstart:module-install <Module> --force` 更新静态资源。
- 微信小程序编译后，可在微信开发者工具中打开 `dist/build/mp-weixin/` 目录预览。

## 移动端 uniapp3 编译规范（Vue 3 + Vite + TypeScript）

新一代移动端模块使用 `module/<ModuleName>/resources/uniapp3/`：uni-app 3 + Vue 3 + Vite + TypeScript（参考模块 `RucerijiMobile`，新建模块用「模块开发助手 → 创建模块 → Uniapp3移动端模块」生成的 `ModuleDeveloper/Stub/Uniapp3` 模板）。

### 项目结构

```
module/<ModuleName>/resources/uniapp3/
├── src/
│   ├── pages/              # 业务页面（新增后到 pages.json 登记）
│   ├── brick/              # 移动端基础库（接口 / 路由 / 组件 / 会员页 / 系统页）
│   ├── config/             # setting.ts（接口地址 / 免登录页面 / tabBar）、bootstrap.ts（启动数据）、token.less + tokens.ts（设计令牌）
│   ├── icons/lucide/       # Lucide 图标生成物（vite-plugin-uni-icons.js 自动对齐）
│   ├── static/             # tabBar 图标、空状态图等静态资源
│   ├── manifest.json       # 应用标识 / 图标 / 权限
│   ├── pages.json          # 页面路由与 easycom 规则
│   └── main.ts / App.vue   # 入口
├── module-build.cjs        # 构建脚本（默认 H5 + ModStart 集成）
├── module-dev.cjs          # 开发服务脚本
├── package.json            # npm 依赖与 uni build / dev 脚本
├── vite.config.js          # Vite 配置（BUILD_TARGET=publish-pro 时注入 /__X_BASE_X__/）
├── vite-plugin-uni-icons.js
└── .nvmrc                  # Node 版本（新模板为 24）
```

### 编译方式

```bash
cd module/<ModuleName>/resources/uniapp3
nvm use "$(cat .nvmrc)"

node module-build.cjs                 # H5 构建 + ModStart 集成（写入 Asset/ 与 View/m/<module>/）
node module-build.cjs --env test      # 指定 Vite mode（.env.test / .env.test.local）
node module-build.cjs --skip-install  # 依赖已装好时跳过 npm install
node module-build.cjs mp-weixin       # 微信小程序（只构建，不写入模块产物）
node module-build.cjs apk             # 等价 app-plus

node module-dev.cjs                   # H5 开发服务（端口取 manifest.json h5.devServer.port）
node module-dev.cjs --port 21001 --host 0.0.0.0
node module-dev.cjs --proxy http://127.0.0.1:8000   # 仅本次运行覆盖 VITE_PROXY_TARGET

cd ../../../..
"$PHP_BIN" artisan modstart:module-install <Module> --force
```

### 注意事项

- **H5 产物是整目录重建**：`module-build.cjs` 会清空并重建模块的 `Asset/`，并把 `dist/build/h5/index.html` 拆成 `View/m/<module>/head.blade.php`、`body.blade.php`（`/__X_BASE_X__/` 替换为 `AssetsUtil::cdn()`，JS 内替换为 `window.__msCDN` 拼接，CSS 内改相对路径）。
- **接口与配置在前端源码**：`src/config/setting.ts`（`apiBase` / `route.authIgnores` / `route.tabBar`）、`src/config/bootstrap.ts`（启动时拉 `config` 与 `config_app`），接口统一 `api.post('模块标识/接口', 参数)`，前缀与后端 `Api/routes.php` 一致。
- **样式只走设计令牌**：页面样式用 `--token-*` 变量与 Tailwind 工具类，禁止硬编码颜色；令牌定义在 `src/config/token.less`（CSS 变量）与 `src/config/tokens.ts`（TS 常量），两者必须同步。
- **图标**：统一 `icon-lucide-*`，`src/icons/lucide/` 是 `vite-plugin-uni-icons.js` 的生成物（构建时自动补齐 / 清理，`npm run icons` 可手动生成，`--check` 只校验），不要手工维护。
- **产物即入库文件**：`Asset/**` 与 `View/m/<module>/*.blade.php` 入库，`dist/`、`node_modules/` 不入库；改源码后必须重新构建并发布。


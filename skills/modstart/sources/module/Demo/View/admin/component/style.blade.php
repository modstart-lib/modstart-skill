{{--@DEMO Blade View|System / Element UI / layui unified component metrics showcase--}}
<style type="text/css">
    .pb-cs-desc {
        color: var(--color-tertiary);
        font-size: var(--font-size);
        line-height: 1.6;
        margin-bottom: 0.75rem;
        overflow-wrap: anywhere;
    }

    .pb-cs-sub {
        color: var(--color-muted);
        font-size: var(--font-size-small);
        font-weight: 500;
        letter-spacing: 0.06em;
        margin: 0 0 0.5rem;
    }

    .pb-cs-row {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 0.625rem;
    }

    .pb-cs-row + .pb-cs-row {
        margin-top: 0.875rem;
    }

    /* one group per component family: every panel (SUI / Element / layui)
       repeats the same groups in the same order, so rows line up for comparison */
    .pb-cs-group {
        margin-bottom: 1.75rem;
    }

    .pb-cs-group:last-child {
        margin-bottom: 0;
    }

    .pb-cs-group .pb-cs-sub + .pb-cs-row,
    .pb-cs-group .pb-cs-sub + .pb-cs-fields {
        margin-top: 0;
    }

    /* shared "label + control" grid: identical label column and control width
       in all three panels */
    .pb-cs-fields {
        display: grid;
        grid-template-columns: 6.5rem minmax(0, 1fr);
        // labels align with the first (2rem) control; tall controls grow downwards
        align-items: start;
        gap: 0.75rem;
        max-width: 48rem;
    }

    .pb-cs-field-label {
        color: var(--color-tertiary);
        font-size: var(--font-size-small);
        line-height: 2rem;
        text-align: right;
        white-space: nowrap;
    }

    .pb-cs-field-body {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 0.625rem;
        min-height: 2rem;
        min-width: 0;
    }

    .pb-cs-field-body > .form,
    .pb-cs-field-body > .layui-input,
    .pb-cs-field-body > .layui-form-select,
    .pb-cs-field-body > .el-input,
    .pb-cs-field-body > .el-select,
    .pb-cs-field-body > .el-input-number {
        max-width: 14rem;
    }

    /* multi-line controls are one width step wider in every panel */
    .pb-cs-field-body > textarea,
    .pb-cs-field-body > .form[rows],
    .pb-cs-field-body > .el-textarea,
    .pb-cs-field-body > .layui-textarea {
        width: 20rem;
        max-width: 20rem;
    }

    @media (max-width: 50rem) {
        .pb-cs-fields {
            grid-template-columns: minmax(0, 1fr);
            gap: 0.5rem;
        }

        .pb-cs-field-label {
            text-align: left;
        }
    }

    .pb-cs-inline-form {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 0.625rem;
        max-width: 42rem;
    }

    .pb-cs-inline-form > .form,
    .pb-cs-inline-form > .layui-input,
    .pb-cs-inline-form > .layui-form-select {
        max-width: 14rem;
    }

    .pb-cs-swatch-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(9rem, 1fr));
        gap: 0.625rem;
    }

    .pb-cs-swatch {
        border: 0.0625rem solid var(--color-body-line);
        border-radius: var(--size-radius-sm);
        overflow: hidden;
        background: var(--color-content-bg);
    }

    .pb-cs-swatch .bar {
        height: 2.25rem;
    }

    .pb-cs-swatch .meta {
        padding: 0.375rem 0.5rem;
        font-size: var(--font-size-small);
        color: var(--color-tertiary);
        line-height: 1.4;
        overflow-wrap: anywhere;
    }

    .pb-cs-table-wrap {
        overflow-x: auto;
    }

    .pb-cs-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(17rem, 1fr));
        gap: 1.25rem;
        align-items: start;
    }

    .pb-cs-grid > .pb-cs-cell {
        min-width: 0;
        overflow-wrap: anywhere;
    }

    /* transfer + uploader need a full row: the transfer panels alone are 460px */
    .pb-cs-wide {
        display: flex;
        flex-wrap: wrap;
        align-items: flex-start;
        gap: 1.5rem;
    }

    /* transfer (460px) + uploader need a full grid row of their own */
    .pb-cs-cell-wide {
        grid-column: 1 / -1;
    }

    .pb-cs-wide-upload {
        flex: 1 1 16rem;
        min-width: 0;
    }

    .pb-cs-table {
        width: 100%;
        min-width: 34rem;
        border-collapse: collapse;
        font-size: var(--font-size);
    }

    .pb-cs-table th,
    .pb-cs-table td {
        padding: 0.5rem 0.625rem;
        border-bottom: 0.0625rem solid var(--color-body-line);
        text-align: left;
        vertical-align: top;
        line-height: 1.5;
    }

    .pb-cs-table th {
        color: var(--color-tertiary);
        font-weight: 500;
        white-space: nowrap;
    }

    .pb-cs-table tr:last-child td {
        border-bottom: none;
    }

    .pb-cs-token {
        font-family: var(--font-family-mono);
        font-size: var(--font-size-small);
        color: var(--color-primary);
    }

    .pb-cs-note {
        font-size: var(--font-size-small);
        color: var(--color-muted);
    }

    @media (max-width: 50rem) {
        .pb-cs-swatch-grid {
            grid-template-columns: repeat(auto-fill, minmax(7rem, 1fr));
        }
    }
</style>

<div class="ub-panel">
    <div class="head">
        <div class="title">统一度量（Design Tokens）</div>
    </div>
    <div class="body">
        <div class="pb-cs-desc">
            系统样式（SUI）、Element UI、layui 三套样式库本质上是三套默认度量：控件高度分别约为 30px / 28px / 38px，圆角 8px / 4px / 2px，弹窗阴影也各不相同。
            统一后所有控件、按钮、弹窗都消费下面这组令牌，第三方组件不再带自己的默认尺寸，避免同一个表单里出现高度、圆角、阴影参差不齐。
        </div>
        <div class="pb-cs-table-wrap">
            <table class="pb-cs-table">
                <thead>
                <tr>
                    <th>令牌</th>
                    <th>值</th>
                    <th>作用范围</th>
                </tr>
                </thead>
                <tbody>
                <tr>
                    <td><span class="pb-cs-token">--size-control-height-sm</span></td>
                    <td>1.75rem / 28px</td>
                    <td>紧凑尺寸：<span class="pb-cs-token">.btn-sm</span>、<span class="pb-cs-token">.form-sm</span>、<span class="pb-cs-token">.layui-btn-sm</span>
                    </td>
                </tr>
                <tr>
                    <td><span class="pb-cs-token">--size-control-height</span></td>
                    <td>2rem / 32px</td>
                    <td>系统输入框、<span class="pb-cs-token">.btn</span>、<span class="pb-cs-token">.el-input__inner</span>、<span class="pb-cs-token">.el-button</span>、<span class="pb-cs-token">.layui-input</span>、<span class="pb-cs-token">.layui-btn</span>
                    </td>
                </tr>
                <tr>
                    <td><span class="pb-cs-token">--size-control-height-lg</span></td>
                    <td>2.5rem / 40px</td>
                    <td>大号尺寸：<span class="pb-cs-token">.btn-lg</span>、<span class="pb-cs-token">.form-lg</span>、Element 的 <span class="pb-cs-token">medium</span>
                    </td>                </tr>
                <tr>
                    <td><span class="pb-cs-token">--size-radius-xs</span></td>
                    <td>0.375rem / 6px</td>
                    <td>分页项、下拉选项、菜单项等小元素</td>
                </tr>
                <tr>
                    <td><span class="pb-cs-token">--size-radius-sm</span></td>
                    <td>0.5rem / 8px</td>
                    <td>所有控件：按钮、输入框、下拉菜单、提示条</td>
                </tr>
                <tr>
                    <td><span class="pb-cs-token">--size-radius</span></td>
                    <td>1rem / 16px</td>
                    <td>卡片、面板、表格容器</td>
                </tr>
                <tr>
                    <td><span class="pb-cs-token">--size-radius-lg</span></td>
                    <td>1.25rem / 20px</td>
                    <td>弹窗、消息框、抽屉等大浮层</td>
                </tr>
                <tr>
                    <td><span class="pb-cs-token">--box-shadow-pop</span></td>
                    <td>双层阴影</td>
                    <td>下拉菜单、气泡提示、轻提示</td>
                </tr>
                <tr>
                    <td><span class="pb-cs-token">--box-shadow-lg</span></td>
                    <td>双层阴影</td>
                    <td>弹窗、消息框、抽屉</td>
                </tr>
                <tr>
                    <td><span class="pb-cs-token">--color-body-line</span></td>
                    <td>#EAECF0</td>
                    <td>所有描边与分隔线（Element 的 #DCDFE6、layui 的 #eee 均已替换）</td>
                </tr>
                <tr>
                    <td>弹窗 / 确认框</td>
                    <td>20px 圆角 · 标题栏 2.75rem · <span class="pb-cs-token">--box-shadow-lg</span></td>
                    <td><span class="pb-cs-token">.el-dialog</span> / <span class="pb-cs-token">.el-message-box</span> / <span class="pb-cs-token">.layui-layer</span></td>
                </tr>
                <tr>
                    <td>轻提示</td>
                    <td>8px 圆角 · <span class="pb-cs-token">--box-shadow-pop</span></td>
                    <td><span class="pb-cs-token">.el-message</span> / <span class="pb-cs-token">.layui-layer-msg</span></td>
                </tr>
                <tr>
                    <td>通知 / 气泡卡片</td>
                    <td>16px / 8px 圆角 · <span class="pb-cs-token">--box-shadow-pop</span></td>
                    <td><span class="pb-cs-token">.el-notification</span> / <span class="pb-cs-token">.el-popover</span>（layui 无通知组件）</td>
                </tr>
                <tr>
                    <td>悬浮提示</td>
                    <td>8px 圆角 · <span class="pb-cs-token">--color-ink-bg</span> 气泡</td>
                    <td><span class="pb-cs-token">.el-tooltip__popper</span> / <span class="pb-cs-token">.layui-layer-tips</span></td>
                </tr>
                <tr>
                    <td>语义色</td>
                    <td><span class="pb-cs-token">--color-primary / success / warning / danger</span></td>
                    <td>Element 自带的 #409EFF / #67C23A / #E6A23C / #F56C6C 全部替换，按钮、标签、提示条、消息、步骤条、时间线、链接同色</td>
                </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="ub-panel">
    <div class="head">
        <div class="title">系统组件（SUI）</div>
    </div>
    <div class="body">
        <div class="pb-cs-desc">
            系统组件（SUI）默认控件约 30px 高、8px 圆角；统一后与 Element UI、layui 共用同一套高度、圆角、描边与阴影。
            下面 9 组与另外两个面板一一对应（同样的顺序、同样的标签列宽），可以逐行对照。
        </div>
        <div class="pb-cs-group">
            <div class="pb-cs-sub">1 · 按钮 · 尺寸（小 → 大）</div>
            <div class="pb-cs-row">
                <button type="button" class="btn btn-sm">小号 1.75rem</button>
                <button type="button" class="btn">默认 2rem</button>
                <button type="button" class="btn btn-lg">大号 2.5rem</button>
            </div>
        </div>

        <div class="pb-cs-group">
            <div class="pb-cs-sub">2 · 按钮 · 语义色（默认 → 主色 → 成功 → 警告 → 危险）</div>
            <div class="pb-cs-row">
                <button type="button" class="btn">默认</button>
                <button type="button" class="btn btn-primary">主要</button>
                <button type="button" class="btn btn-success">成功</button>
                <button type="button" class="btn btn-warning">警告</button>
                <button type="button" class="btn btn-danger">危险</button>
            </div>
        </div>

        <div class="pb-cs-group">
            <div class="pb-cs-sub">3 · 按钮 · 形态（线框 → 胶囊 → 禁用 → 按钮组）</div>
            <div class="pb-cs-row">
                <button type="button" class="btn btn-primary-line">线框主色</button>
                <button type="button" class="btn btn-round">胶囊</button>
                <button type="button" class="btn disabled">禁用</button>
                <span class="btn-group">
                    <button type="button" class="btn">全部</button>
                    <button type="button" class="btn btn-primary">免费</button>
                    <button type="button" class="btn">付费</button>
                </span>
            </div>
        </div>

        <div class="pb-cs-group">
            <div class="pb-cs-sub">4 · 标签（小 → 默认 → 大 → 语义）</div>
            <div class="pb-cs-row">
                <span class="ub-tag sm">小号</span>
                <span class="ub-tag">默认</span>
                <span class="ub-tag lg">大号</span>
                <span class="ub-tag success">成功</span>
                <span class="ub-tag warning">警告</span>
                <span class="ub-tag danger">危险</span>
                <span class="ub-tag active">选中</span>
            </div>
        </div>

        <div class="pb-cs-group">
            <div class="pb-cs-sub">5 · 提示条（默认 → 成功 → 警告 → 错误）</div>
            <div class="pb-cs-row">
                <div class="ub-alert tw-flex-1">默认提示：主色浅底</div>
                <div class="ub-alert success tw-flex-1">成功提示：操作已完成</div>
                <div class="ub-alert warning tw-flex-1">警告提示：请确认后再继续</div>
                <div class="ub-alert danger tw-flex-1">错误提示：提交的数据不合法</div>
            </div>
        </div>

        <div class="pb-cs-group">
            <div class="pb-cs-sub">6 · 表单控件（小 → 默认 → 大，含下拉 / 文本域 / 选择项）</div>
            <div class="pb-cs-fields">
                <div class="pb-cs-field-label">输入 · 小</div>
                <div class="pb-cs-field-body">
                    <input type="text" class="form form-sm" placeholder="1.75rem"/>
                </div>
                <div class="pb-cs-field-label">输入 · 默认</div>
                <div class="pb-cs-field-body">
                    <input type="text" class="form" placeholder="2rem"/>
                </div>
                <div class="pb-cs-field-label">输入 · 大</div>
                <div class="pb-cs-field-body">
                    <input type="text" class="form form-lg" placeholder="2.5rem"/>
                </div>
                <div class="pb-cs-field-label">原生 input</div>
                <div class="pb-cs-field-body">
                    <input type="text" placeholder="无 class 也已统一为 2rem"/>
                </div>
                <div class="pb-cs-field-label">下拉</div>
                <div class="pb-cs-field-body">
                    <select class="form">
                        <option>请选择</option>
                        <option>选项一</option>
                        <option>选项二</option>
                    </select>
                </div>
                <div class="pb-cs-field-label">文本域</div>
                <div class="pb-cs-field-body">
                    <textarea placeholder="高度随内容增长，宽度撑满"></textarea>
                </div>
                <div class="pb-cs-field-label">选择项</div>
                <div class="pb-cs-field-body">
                    <label><input type="checkbox" checked/> 复选</label>
                    <label><input type="radio" name="pbCsRadio" checked/> 单选一</label>
                    <label><input type="radio" name="pbCsRadio"/> 单选二</label>
                </div>
                <div class="pb-cs-field-label">只读 / 禁用</div>
                <div class="pb-cs-field-body">
                    <input type="text" class="form" value="只读内容" readonly/>
                    <input type="text" class="form" value="禁用内容" disabled/>
                </div>
            </div>
        </div>

        <div class="pb-cs-group">
            <div class="pb-cs-sub">7 · 数据展示（表格 → 分页）</div>
            <div class="pb-cs-note">
                系统组件不提供独立的表格与分页，后台列表统一使用 layui 表格（见 layui 面板第 7 组）；这里只展示列表容器
                <span class="pb-cs-token">.ub-content-box</span>（16px 圆角 + <span class="pb-cs-token">--box-shadow</span>）。
            </div>
            <div class="ub-content-box tw-mt-2">.ub-content-box：表格 / 列表的容器底色</div>
        </div>

        <div class="pb-cs-group">
            <div class="pb-cs-sub">8 · 弹层（MS.dialog 全部 API：气泡 → 轻提示 → 加载 → 确认 → 对话框 → 输入 → 内容 → 页面）</div>
            <div class="pb-cs-row">
                <button type="button" class="btn" data-pb-cs-ms="popover">气泡提示</button>
                <button type="button" class="btn" data-pb-cs-ms="tip">轻提示 · 成功</button>
                <button type="button" class="btn" data-pb-cs-ms="tiperr">轻提示 · 失败</button>
                <button type="button" class="btn" data-pb-cs-ms="loading">加载遮罩</button>
                <button type="button" class="btn" data-pb-cs-ms="loadingplain">加载遮罩 · 无文字</button>
            </div>
            <div class="pb-cs-row">
                <button type="button" class="btn" data-pb-cs-ms="confirm">确认框</button>
                <button type="button" class="btn" data-pb-cs-ms="alertok">对话框 · 成功</button>
                <button type="button" class="btn" data-pb-cs-ms="alerterr">对话框 · 失败</button>
                <button type="button" class="btn" data-pb-cs-ms="input">输入框</button>
            </div>
            <div class="pb-cs-row">
                <button type="button" class="btn" data-pb-cs-ms="content">内容弹窗</button>
                <button type="button" class="btn" data-pb-cs-ms="contentlong">内容弹窗 · 长内容</button>
                <button type="button" class="btn" data-pb-cs-ms="iframe" data-url="{{ modstart_admin_url('demo/form_dialog/dialog') }}">页面弹窗 · iframe</button>
                <button type="button" class="btn" data-pb-cs-ms="closeall">关闭全部</button>
            </div>
            <div class="pb-cs-note tw-mt-2">
                系统弹层由 <span class="pb-cs-token">MS.dialog</span> 封装 layui layer（tipSuccess / tipError / alertSuccess / alertError / confirm / input / dialogContent / dialog / loadingOn / dialogCloseAll），
                规格与 Element 的 message / dialog 一致。加载遮罩分两档：<span class="pb-cs-token">loadingOn('文字')</span>
                显示带文字的白色卡片，<span class="pb-cs-token">loadingOn()</span> 不传文字时只显示加载环，不再带白色卡片。
            </div>
        </div>

        <div class="pb-cs-group">
            <div class="pb-cs-sub">9 · 扩展组件</div>
            <div class="pb-cs-note">系统组件库不含扩展组件，树 / 级联 / 折叠 / 选项卡等由 Element 或 layui 提供（见下方两个面板第 9 组）。</div>
        </div>
    </div>
</div>

<div class="ub-panel">
    <div class="head">
        <div class="title">Element UI</div>
    </div>
    <div class="body">
        <div class="pb-cs-desc">
            Element UI 默认自带 4px 圆角、#DCDFE6 描边与 28 / 32 / 36 / 40px 四档高度。本系统全局以 <span class="pb-cs-token">size: mini</span> 渲染，
            统一后 mini / small / default 一律 2rem、medium 2.5rem（所以尺寸只有 32 / 40 两档）；
            语义色来自 <span class="pb-cs-token">--color-primary / success / warning / danger / tertiary</span>，与系统 <span class="pb-cs-token">.btn-success</span>、<span class="pb-cs-token">.ub-alert.success</span> 同色。
        </div>
        <div id="pbCsElement" v-cloak>
            <div class="pb-cs-group">
                <div class="pb-cs-sub">1 · 按钮 · 尺寸（小 → 大）</div>
                <div class="pb-cs-row">
                    <el-button size="mini">mini 2rem</el-button>
                    <el-button size="small">small 2rem</el-button>
                    <el-button>默认 2rem</el-button>
                    <el-button size="medium">medium 2.5rem</el-button>
                </div>
            </div>

            <div class="pb-cs-group">
                <div class="pb-cs-sub">2 · 按钮 · 语义色（默认 → 主色 → 成功 → 警告 → 危险 → 信息）</div>
                <div class="pb-cs-row">
                    <el-button>默认</el-button>
                    <el-button type="primary">主要</el-button>
                    <el-button type="success">成功</el-button>
                    <el-button type="warning">警告</el-button>
                    <el-button type="danger">危险</el-button>
                    <el-button type="info">信息</el-button>
                </div>
            </div>

            <div class="pb-cs-group">
                <div class="pb-cs-sub">3 · 按钮 · 形态（朴素 → 文字 → 胶囊 → 圆形 → 禁用 → 按钮组）</div>
                <div class="pb-cs-row">
                    <el-button type="primary" plain>朴素</el-button>
                    <el-button type="primary" plain round>朴素胶囊</el-button>
                    <el-button type="text">文字</el-button>
                    <el-button type="primary" round>胶囊</el-button>
                    <el-button type="primary" circle icon="el-icon-check"></el-button>
                    <el-button disabled>禁用</el-button>
                    <el-radio-group v-model="form.segment" size="small">
                        <el-radio-button label="all">全部</el-radio-button>
                        <el-radio-button label="free">免费</el-radio-button>
                        <el-radio-button label="fee">付费</el-radio-button>
                    </el-radio-group>
                </div>
            </div>

            <div class="pb-cs-group">
                <div class="pb-cs-sub">4 · 标签与徽章（小 → 默认 → 语义）</div>
                <div class="pb-cs-row">
                    <el-tag size="mini">mini</el-tag>
                    <el-tag size="small">small</el-tag>
                    <el-tag>默认</el-tag>
                    <el-tag type="success">成功</el-tag>
                    <el-tag type="warning">警告</el-tag>
                    <el-tag type="danger">危险</el-tag>
                    <el-tag type="info">信息</el-tag>
                    <el-badge :value="6"><el-button size="small">徽章</el-button></el-badge>
                    <el-badge is-dot><el-button size="small">圆点</el-button></el-badge>
                </div>
            </div>

            <div class="pb-cs-group">
                <div class="pb-cs-sub">5 · 提示条（默认 → 成功 → 警告 → 错误）</div>
                <div class="pb-cs-row">
                    <el-alert title="默认：主色浅底" type="info" :closable="false" style="flex:1;min-width:12rem;"></el-alert>
                    <el-alert title="成功：操作已完成" type="success" :closable="false" style="flex:1;min-width:12rem;"></el-alert>
                    <el-alert title="警告：请确认后再继续" type="warning" :closable="false" style="flex:1;min-width:12rem;"></el-alert>
                    <el-alert title="错误：提交的数据不合法" type="error" :closable="false" style="flex:1;min-width:12rem;"></el-alert>
                </div>
            </div>

            <div class="pb-cs-group">
                <div class="pb-cs-sub">6 · 表单控件（输入 / 数字 / 下拉 / 日期 / 文本域 / 选择项）</div>
                <div class="pb-cs-fields">
                    <div class="pb-cs-field-label">输入</div>
                    <div class="pb-cs-field-body">
                        <el-input v-model="form.input" placeholder="单行输入"></el-input>
                    </div>
                    <div class="pb-cs-field-label">数字</div>
                    <div class="pb-cs-field-body">
                        <el-input-number v-model="form.num" :min="1" :max="10"></el-input-number>
                    </div>
                    <div class="pb-cs-field-label">下拉</div>
                    <div class="pb-cs-field-body">
                        <el-select v-model="form.select" placeholder="请选择">
                            <el-option label="选项一" value="1"></el-option>
                            <el-option label="选项二" value="2"></el-option>
                        </el-select>
                    </div>
                    <div class="pb-cs-field-label">日期</div>
                    <div class="pb-cs-field-body">
                        <el-date-picker v-model="form.date" type="date" placeholder="选择日期"></el-date-picker>
                    </div>
                    <div class="pb-cs-field-label">文本域</div>
                    <div class="pb-cs-field-body">
                        <el-input v-model="form.textarea" type="textarea" :rows="2" placeholder="多行文本"></el-input>
                    </div>
                    <div class="pb-cs-field-label">选择项</div>
                    <div class="pb-cs-field-body">
                        <el-radio-group v-model="form.radio">
                            <el-radio label="1">单选一</el-radio>
                            <el-radio label="2">单选二</el-radio>
                        </el-radio-group>
                        <el-checkbox v-model="form.checked">复选</el-checkbox>
                        <el-switch v-model="form.on" active-text="开" inactive-text="关"></el-switch>
                    </div>
                    <div class="pb-cs-field-label">评分 / 滑块</div>
                    <div class="pb-cs-field-body">
                        <el-rate v-model="form.rate"></el-rate>
                        <el-slider v-model="form.slider" style="width:12rem;"></el-slider>
                    </div>
                    <div class="pb-cs-field-label">禁用</div>
                    <div class="pb-cs-field-body">
                        <el-switch v-model="form.off" disabled active-text="禁用开关"></el-switch>
                    </div>
                </div>
            </div>

            <div class="pb-cs-group">
                <div class="pb-cs-sub">7 · 数据展示（表格 → 分页 → 进度 / 步骤）</div>
                <el-table :data="tableData" border style="width:100%;">
                    <el-table-column prop="name" label="名称"></el-table-column>
                    <el-table-column prop="size" label="尺寸"></el-table-column>
                    <el-table-column prop="radius" label="圆角"></el-table-column>
                    <el-table-column prop="shadow" label="阴影"></el-table-column>
                </el-table>
                <div class="pb-cs-row tw-mt-3">
                    <el-pagination :total="48" :page-size="10" layout="total, prev, pager, next"></el-pagination>
                </div>
                <div class="pb-cs-row tw-mt-3">
                    <el-progress :percentage="62" style="width:14rem;"></el-progress>
                    <el-steps :active="1" simple style="flex:1;min-width:18rem;">
                        <el-step title="填写信息"></el-step>
                        <el-step title="确认提交"></el-step>
                        <el-step title="完成"></el-step>
                    </el-steps>
                </div>
            </div>

            <div class="pb-cs-group">
                <div class="pb-cs-sub">8 · 弹层（悬浮提示 → 气泡卡片 → 轻提示 → 通知 → 确认框 → 对话框）</div>
                <div class="pb-cs-row">
                    <el-tooltip content="悬浮提示：8px 圆角 + ink 底" placement="top">
                        <el-button>悬浮提示</el-button>
                    </el-tooltip>
                    <el-popover placement="top" width="200" trigger="click" content="气泡卡片：8px 圆角、双层阴影">
                        <el-button slot="reference">气泡卡片</el-button>
                    </el-popover>
                    <el-button @click="openMessage">轻提示 message</el-button>
                    <el-button @click="openNotify">通知 notification</el-button>
                    <el-button @click="openConfirm">确认框 messageBox</el-button>
                    <el-button type="primary" @click="dialogVisible = true">对话框</el-button>
                    <el-dropdown>
                        <el-button>下拉菜单<i class="el-icon-arrow-down el-icon--right"></i></el-button>
                        <el-dropdown-menu slot="dropdown">
                            <el-dropdown-item>操作一</el-dropdown-item>
                            <el-dropdown-item>操作二</el-dropdown-item>
                        </el-dropdown-menu>
                    </el-dropdown>
                </div>
            </div>

            <div class="pb-cs-group">
                <div class="pb-cs-sub">9 · 扩展组件（树 / 级联 / 多选 / 折叠 / 选项卡 / 时间线 / 穿梭框 / 上传）</div>
                <div class="pb-cs-grid">
                    <div class="pb-cs-cell">
                        <el-tree :data="treeData" :props="{ label: 'label' }" highlight-current default-expand-all></el-tree>
                    </div>
                    <div class="pb-cs-cell">
                        <el-cascader v-model="form.cascader" :options="cascaderOptions" placeholder="级联选择" style="width:100%;"></el-cascader>
                        <div class="tw-mt-3">
                            <el-select v-model="form.multi" multiple placeholder="多选标签" style="width:100%;">
                                <el-option label="选项一" value="1"></el-option>
                                <el-option label="选项二" value="2"></el-option>
                            </el-select>
                        </div>
                    </div>
                    <div class="pb-cs-cell">
                        <el-collapse v-model="form.collapse">
                            <el-collapse-item title="折叠面板一" name="1">
                                <div>标题 2.75rem，与 layui 折叠面板等高。</div>
                            </el-collapse-item>
                            <el-collapse-item title="折叠面板二" name="2">
                                <div>标题 hover / focus 使用主色。</div>
                            </el-collapse-item>
                        </el-collapse>
                    </div>
                    <div class="pb-cs-cell">
                        <el-tabs v-model="form.tab" type="card">
                            <el-tab-pane label="卡片一" name="a">卡片型选项卡</el-tab-pane>
                            <el-tab-pane label="卡片二" name="b">圆角 8px，选中态主色</el-tab-pane>
                        </el-tabs>
                        <el-divider content-position="left">分隔线</el-divider>
                        <el-timeline>
                            <el-timeline-item timestamp="2026-11-14" placement="top">时间线使用系统描边与主色节点</el-timeline-item>
                            <el-timeline-item timestamp="2026-11-13" placement="top" type="success">成功节点</el-timeline-item>
                        </el-timeline>
                    </div>
                    <div class="pb-cs-cell pb-cs-cell-wide">
                        <div class="pb-cs-wide">
                            <el-transfer v-model="form.transferValue" :data="transferData" :titles="['待选', '已选']"></el-transfer>
                            <div class="pb-cs-wide-upload">
                                <el-upload drag action="#" :auto-upload="false">
                                    <i class="el-icon-upload"></i>
                                    <div class="el-upload__text">拖拽文件到此处（虚线上传区 8px 圆角）</div>
                                </el-upload>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <el-dialog title="对话框" :visible.sync="dialogVisible" width="24rem">
                <div>对话框圆角 20px，标题栏与按钮区使用统一的分隔线颜色，阴影与 layui 弹层相同。</div>
                <span slot="footer">
                    <el-button @click="dialogVisible = false">取 消</el-button>
                    <el-button type="primary" @click="dialogVisible = false">确 定</el-button>
                </span>
            </el-dialog>
        </div>
    </div>
</div>

<div class="ub-panel">
    <div class="head">
        <div class="title">layui</div>
    </div>
    <div class="body">
        <div class="pb-cs-desc">
            layui 默认控件高 38px、圆角 2px、描边 #eee，弹出层圆角 2px 且标题栏 50px 高；现在与系统、Element UI 共用同一套高度、圆角、描边与阴影。
            后台列表、筛选器、弹窗全部来自 layui，改动会直接体现在所有列表页。
        </div>

        <div class="pb-cs-group">
            <div class="pb-cs-sub">1 · 按钮 · 尺寸（小 → 大）</div>
            <div class="pb-cs-row">
                <button type="button" class="layui-btn layui-btn-sm">小号 1.75rem</button>
                <button type="button" class="layui-btn">默认 2rem</button>
            </div>
        </div>

        <div class="pb-cs-group">
            <div class="pb-cs-sub">2 · 按钮 · 语义色（默认 → 常规 → 温暖 → 危险 → 朴素）</div>
            <div class="pb-cs-row">
                <button type="button" class="layui-btn">默认</button>
                <button type="button" class="layui-btn layui-btn-normal">常规</button>
                <button type="button" class="layui-btn layui-btn-warm">温暖</button>
                <button type="button" class="layui-btn layui-btn-danger">危险</button>
                <button type="button" class="layui-btn layui-btn-primary">朴素</button>
            </div>
        </div>

        <div class="pb-cs-group">
            <div class="pb-cs-sub">3 · 按钮 · 形态（胶囊 → 禁用 → 按钮组）</div>
            <div class="pb-cs-row">
                <button type="button" class="layui-btn layui-btn-radius">胶囊</button>
                <button type="button" class="layui-btn layui-btn-disabled">禁用</button>
                <span class="layui-btn-group">
                    <button type="button" class="layui-btn layui-btn-primary">全部</button>
                    <button type="button" class="layui-btn">免费</button>
                    <button type="button" class="layui-btn layui-btn-primary">付费</button>
                </span>
            </div>
        </div>

        <div class="pb-cs-group">
            <div class="pb-cs-sub">4 · 标签与徽章（点 → 数字 → 线框）</div>
            <div class="pb-cs-row">
                <span class="layui-badge-dot"></span>
                <span class="layui-badge">3</span>
                <span class="layui-badge-rim">线框徽章</span>
            </div>
        </div>

        <div class="pb-cs-group">
            <div class="pb-cs-sub">5 · 提示条 / 引用（引用 → 分组框）</div>
            <blockquote class="layui-elem-quote layui-quote-nm">线框引用：描边统一为系统发丝线。</blockquote>
            <fieldset class="layui-elem-field">
                <legend>分组标题</legend>
                <div class="layui-field-box">分组内容</div>
            </fieldset>
        </div>

        <div class="pb-cs-group">
            <div class="pb-cs-sub">6 · 表单控件（输入 / 下拉 / 文本域 / 选择项 / 开关 / 面板表单）</div>
            <form class="layui-form" action="" lay-filter="pbCsLayuiForm">
                <div class="pb-cs-fields">
                    <div class="pb-cs-field-label">输入</div>
                    <div class="pb-cs-field-body">
                        <input type="text" class="layui-input" placeholder="2rem 高，8px 圆角"/>
                    </div>
                    <div class="pb-cs-field-label">下拉</div>
                    <div class="pb-cs-field-body">
                        <select name="pbCsLayuiSelect">
                            <option value="">请选择</option>
                            <option value="1">选项一</option>
                            <option value="2">选项二</option>
                        </select>
                    </div>
                    <div class="pb-cs-field-label">文本域</div>
                    <div class="pb-cs-field-body">
                        <textarea class="layui-textarea" placeholder="多行文本"></textarea>
                    </div>
                    <div class="pb-cs-field-label">选择项</div>
                    <div class="pb-cs-field-body">
                        <input type="checkbox" name="pbCsLayuiCheck" lay-skin="primary" title="复选一" checked/>
                        <input type="checkbox" name="pbCsLayuiCheck2" lay-skin="primary" title="复选二"/>
                        <input type="radio" name="pbCsLayuiRadio" value="1" title="单选一" checked/>
                        <input type="radio" name="pbCsLayuiRadio" value="2" title="单选二"/>
                    </div>
                    <div class="pb-cs-field-label">开关</div>
                    <div class="pb-cs-field-body">
                        <input type="checkbox" name="pbCsLayuiSwitch" lay-skin="switch" lay-text="开|关" checked/>
                    </div>
                </div>
            </form>
            <div class="pb-cs-note tw-mt-3">面板表单（label 与输入框拼接）与日期面板：</div>
            <form class="layui-form layui-form-pane tw-mt-2" action="" lay-filter="pbCsLayuiPane">
                <div class="layui-form-item">
                    <label class="layui-form-label">面板项</label>
                    <div class="layui-input-block">
                        <input type="text" class="layui-input" placeholder="label 与输入框拼接为 2rem 高"/>
                    </div>
                </div>
                <div class="layui-form-item">
                    <label class="layui-form-label">日期</label>
                    <div class="layui-input-block">
                        <input type="text" class="layui-input" id="pbCsLaydate" placeholder="选择日期"/>
                    </div>
                </div>
            </form>
        </div>

        <div class="pb-cs-group">
            <div class="pb-cs-sub">7 · 数据展示（表格 → 分页）</div>
            <div class="pb-cs-table-wrap">
                <table class="layui-table">
                    <colgroup>
                        <col width="70"/>
                        <col/>
                        <col width="120"/>
                        <col width="120"/>
                    </colgroup>
                    <thead>
                    <tr>
                        <th>ID</th>
                        <th>组件</th>
                        <th>高度</th>
                        <th>圆角</th>
                    </tr>
                    </thead>
                    <tbody>
                    <tr>
                        <td>1</td>
                        <td>layui 输入框</td>
                        <td>2rem</td>
                        <td>8px</td>
                    </tr>
                    <tr>
                        <td>2</td>
                        <td>layui 按钮</td>
                        <td>2rem</td>
                        <td>8px</td>
                    </tr>
                    <tr>
                        <td>3</td>
                        <td>layui 弹窗</td>
                        <td>标题栏 2.75rem</td>
                        <td>20px</td>
                    </tr>
                    </tbody>
                </table>
            </div>
            <div class="tw-mt-3">
                <div id="pbCsLaypage"></div>
            </div>
        </div>

        <div class="pb-cs-group">
            <div class="pb-cs-sub">8 · 弹层（气泡提示 → 轻提示 → 确认框 → 对话框 → 页面层）</div>
            <div class="pb-cs-row">
                <button type="button" class="layui-btn layui-btn-primary" data-pb-cs-layer="tips">气泡提示</button>
                <button type="button" class="layui-btn layui-btn-primary" data-pb-cs-layer="msg">轻提示</button>
                <button type="button" class="layui-btn layui-btn-primary" data-pb-cs-layer="confirm">确认框</button>
                <button type="button" class="layui-btn layui-btn-primary" data-pb-cs-layer="alert">对话框</button>
                <button type="button" class="layui-btn layui-btn-primary" data-pb-cs-layer="page">页面层</button>
            </div>
        </div>

        <div class="pb-cs-group">
            <div class="pb-cs-sub">9 · 扩展组件（折叠 / 选项卡 / 时间线 / 进度条）</div>
            <div class="pb-cs-grid">
                <div class="pb-cs-cell">
                    <div class="layui-collapse" lay-filter="pbCsLayuiCollapse">
                        <div class="layui-colla-item">
                            <h2 class="layui-colla-title">折叠面板一</h2>
                            <div class="layui-colla-content layui-show">标题 2.75rem，与 Element 折叠面板等高。</div>
                        </div>
                        <div class="layui-colla-item">
                            <h2 class="layui-colla-title">折叠面板二</h2>
                            <div class="layui-colla-content">内容使用系统正文色。</div>
                        </div>
                    </div>
                </div>
                <div class="pb-cs-cell">
                    <div class="layui-tab layui-tab-brief" lay-filter="pbCsLayuiTab">
                        <ul class="layui-tab-title">
                            <li class="layui-this">选项卡一</li>
                            <li>选项卡二</li>
                        </ul>
                        <div class="layui-tab-content">
                            <div class="layui-tab-item layui-show">
                                <p class="pb-cs-note">选项卡标题高度 2.5rem，选中态使用系统主色。</p>
                            </div>
                            <div class="layui-tab-item">
                                <p class="pb-cs-note">第二个选项卡内容。</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="pb-cs-cell">
                    <ul class="layui-timeline">
                        <li class="layui-timeline-item">
                            <i class="layui-icon layui-timeline-axis">&#xe63f;</i>
                            <div class="layui-timeline-content layui-text">
                                <h3 class="layui-timeline-title">2026-11-14</h3>
                                <p class="pb-cs-note">时间线：节点使用主色，轴线使用系统描边色。</p>
                            </div>
                        </li>
                        <li class="layui-timeline-item">
                            <i class="layui-icon layui-timeline-axis">&#xe63f;</i>
                            <div class="layui-timeline-content layui-text">
                                <h3 class="layui-timeline-title">2026-11-13</h3>
                                <p class="pb-cs-note">成功节点：与 Element 时间线结构一致。</p>
                            </div>
                        </li>
                        <li class="layui-timeline-item">
                            <i class="layui-icon layui-timeline-axis">&#xe63f;</i>
                            <div class="layui-timeline-content layui-text">
                                <h3 class="layui-timeline-title">2026-11-12</h3>
                                <p class="pb-cs-note">最后一项没有向下轴线，与 layui 原生行为一致。</p>
                            </div>
                        </li>
                    </ul>
                    <div class="layui-progress tw-mt-3" lay-showpercent="true">
                        <div class="layui-progress-bar" lay-percent="60%"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    $(function () {
        // ---------------------------------------------------------------
        // Element UI: mounted with the shared Vue manager so the component
        // registration / Element size config stays exactly the same as in
        // business pages (size: mini, zIndex: 3000).
        // ---------------------------------------------------------------
        new window.__vueManager.Vue({
            el: '#pbCsElement',
            data: function () {
                return {
                    dialogVisible: false,
                    treeData: [
                        {
                            label: '一级节点',
                            children: [
                                { label: '二级节点 A' },
                                { label: '二级节点 B' }
                            ]
                        }
                    ],
                    cascaderOptions: [
                        {
                            value: 'a',
                            label: '选项一',
                            children: [
                                { value: 'a1', label: '子选项 1' },
                                { value: 'a2', label: '子选项 2' }
                            ]
                        }
                    ],
                    transferData: [
                        { key: 1, label: '选项一' },
                        { key: 2, label: '选项二' },
                        { key: 3, label: '选项三' }
                    ],
                    form: {
                        input: '',
                        number: '',
                        num: 3,
                        select: '1',
                        date: '',
                        radio: '1',
                        segment: 'all',
                        checked: true,
                        on: true,
                        off: true,
                        rate: 3,
                        slider: 40,
                        textarea: '',
                        cascader: '',
                        multi: ['1'],
                        collapse: ['1'],
                        transferValue: [1],
                        tab: 'a'
                    },
                    tableData: [
                        {name: '控件高度', size: '2rem / 32px', radius: '8px', shadow: '无'},
                        {name: '下拉菜单', size: '选项 2rem', radius: '8px', shadow: '--box-shadow-pop'},
                        {name: '对话框', size: '标题 0.875rem 内边距', radius: '20px', shadow: '--box-shadow-lg'}
                    ]
                };
            },
            methods: {
                openMessage: function () {
                    this.$message.success('这是轻提示，圆角与描边已统一');
                },
                openConfirm: function () {
                    this.$confirm('确认框的按钮高度、圆角与系统按钮一致', '确认', {
                        confirmButtonText: '确定',
                        cancelButtonText: '取消'
                    }).catch(function () {
                    });
                },
                openNotify: function () {
                    this.$notify({
                        title: '通知',
                        message: '右上角通知，阴影使用系统浮层令牌',
                        type: 'success'
                    });
                }
            }
        });

        // ---------------------------------------------------------------
        // layui: form rendering (select / checkbox / radio / switch),
        // layer popups, pagination and tab / progress.
        // ---------------------------------------------------------------
        layui.use(['form', 'layer', 'laypage', 'element', 'laydate'], function () {
            var form = layui.form;
            var layer = layui.layer;
            var laypage = layui.laypage;
            var element = layui.element;
            var laydate = layui.laydate;

            form.render(null, 'pbCsLayuiForm');
            form.render(null, 'pbCsLayuiPane');
            element.render('tab', 'pbCsLayuiTab');
            element.render('progress');
            element.render('collapse', 'pbCsLayuiCollapse');

            laydate.render({
                elem: '#pbCsLaydate'
            });

            laypage.render({
                elem: 'pbCsLaypage',
                count: 48,
                limit: 10,
                layout: ['count', 'prev', 'page', 'next', 'skip']
            });

            $('[data-pb-cs-layer]').on('click', function () {
                var type = $(this).attr('data-pb-cs-layer');
                if (type === 'msg') {
                    layer.msg('轻提示：与系统弹层同一圆角与阴影');
                } else if (type === 'alert') {
                    layer.alert('对话框内容：标题栏 2.75rem 高、圆角 20px。', {title: '对话框'});
                } else if (type === 'confirm') {
                    layer.confirm('确认框：按钮高度 2rem、圆角 8px。', {title: '确认'}, function (index) {
                        layer.close(index);
                    });
                } else if (type === 'page') {
                    layer.open({
                        type: 1,
                        title: '页面层',
                        area: ['26rem', 'auto'],
                        content: '<div style="padding:1.25rem;">任意 HTML 内容，弹层内外尺寸统一。</div>'
                    });
                } else if (type === 'tips') {
                    // pass the ink token so the bubble and its arrow follow the
                    // design system instead of a hard-coded colour
                    layer.tips('气泡提示', this, {tips: [1, 'var(--color-ink-bg)']});
                }
            });

            // every MS.dialog entry point is demoed so the popup family can be
            // verified one by one (see the SUI panel, group 8)
            $('[data-pb-cs-ms]').on('click', function () {
                var type = $(this).attr('data-pb-cs-ms');
                var self = this;
                if (type === 'popover') {
                    MS.dialog.tipPopoverShow(self, '气泡提示：与 Element tooltip 同一规格');
                    setTimeout(function () {
                        MS.dialog.tipPopoverHide(self);
                    }, 2500);
                } else if (type === 'tip') {
                    MS.dialog.tipSuccess('MS.dialog 轻提示 · 成功');
                } else if (type === 'tiperr') {
                    MS.dialog.tipError('MS.dialog 轻提示 · 失败');
                } else if (type === 'loading') {
                    var loadingIndex = MS.dialog.loadingOn('正在加载...');
                    setTimeout(function () {
                        MS.dialog.loadingUpdate(loadingIndex, '已加载 50%...');
                    }, 700);
                    setTimeout(function () {
                        MS.dialog.loadingOff();
                    }, 1800);
                } else if (type === 'loadingplain') {
                    // no text: only the ring is drawn on the mask, no card behind it
                    MS.dialog.loadingOn();
                    setTimeout(function () {
                        MS.dialog.loadingOff();
                    }, 1800);
                } else if (type === 'confirm') {
                    MS.dialog.confirm('确认执行该操作？', function () {
                        MS.dialog.tipSuccess('已确认');
                    }, function () {
                        MS.dialog.tipError('已取消');
                    });
                } else if (type === 'alertok') {
                    MS.dialog.alertSuccess('操作成功：数据已保存。');
                } else if (type === 'alerterr') {
                    MS.dialog.alertError('操作失败：请稍后重试。');
                } else if (type === 'input') {
                    MS.dialog.input(function (value) {
                        MS.dialog.tipSuccess('输入内容：' + value);
                    }, {
                        label: '请输入标题',
                        defaultValue: '默认值'
                    });
                } else if (type === 'content') {
                    MS.dialog.dialogContent('<div style="padding:1.25rem;">MS.dialog 是系统封装的 layui 弹层，业务弹窗都走这里，圆角与阴影和 Element 对话框一致。</div>', {
                        width: '26rem',
                        height: 'auto'
                    });
                } else if (type === 'contentlong') {
                    var paragraphs = [];
                    for (var i = 1; i <= 18; i++) {
                        paragraphs.push('<p style="margin:0 0 0.75rem;">第 ' + i + ' 段：内容较长时弹窗内部滚动，右上角关闭按钮应始终固定在原位，且不压住正文。</p>');
                    }
                    MS.dialog.dialogContent('<div style="padding:1.25rem;">' + paragraphs.join('') + '</div>', {
                        width: '32rem',
                        height: '22rem'
                    });
                } else if (type === 'iframe') {
                    MS.dialog.dialog($(this).attr('data-url'), {
                        title: '页面弹窗（iframe）',
                        width: '46rem',
                        height: '30rem'
                    });
                } else if (type === 'closeall') {
                    MS.dialog.dialogCloseAll();
                }
            });
        });
    });
</script>

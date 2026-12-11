{{--@DEMO Blade View|All built-in form fields rendered side by side for style review--}}
<style type="text/css">
    .pb-fs-desc {
        color: var(--color-tertiary);
        font-size: var(--font-size);
        line-height: 1.6;
        margin-bottom: 0.75rem;
        overflow-wrap: anywhere;
    }

    /* token summary: one row per metric, keeps the reference compact */
    .pb-fs-metrics {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(17rem, 1fr));
        gap: 0.5rem 1.25rem;
    }

    .pb-fs-metric {
        display: flex;
        align-items: baseline;
        gap: 0.5rem;
        font-size: var(--font-size-small);
        color: var(--color-tertiary);
        line-height: 1.5;
    }

    .pb-fs-metric .name {
        color: var(--color-heading);
        font-weight: 500;
        white-space: nowrap;
    }

    .pb-fs-metric .token {
        font-family: var(--font-family-mono);
        color: var(--color-primary);
        overflow-wrap: anywhere;
    }

    /* inline color chips: a token name alone does not show what color it is */
    .pb-fs-swatch {
        flex: 0 0 auto;
        width: 0.75rem;
        height: 0.75rem;
        border-radius: var(--size-radius-xs);
        border: 0.0625rem solid var(--color-body-line);
        align-self: center;
    }

    /* jump list: the page is long, groups are anchored */
    .pb-fs-toc {
        display: flex;
        flex-wrap: wrap;
        gap: 0.375rem;
        margin-top: 0.75rem;
    }

    .pb-fs-toc a {
        display: inline-flex;
        align-items: center;
        gap: 0.25rem;
        max-width: 100%;
        padding: 0.1875rem 0.5rem;
        border: 0.0625rem solid var(--color-body-line);
        border-radius: var(--size-radius-sm);
        background: var(--color-content-bg);
        color: var(--color-text);
        font-size: var(--font-size-small);
        line-height: 1.5;
        text-decoration: none;
        transition: var(--transition-fast);
    }

    .pb-fs-toc a:hover {
        border-color: var(--color-primary);
        background: var(--color-primary-light-bg);
        color: var(--color-primary);
    }

    .pb-fs-toc a:focus-visible {
        outline: 0.125rem solid var(--color-focus-ring);
        outline-offset: 0.0625rem;
    }

    .pb-fs-toc .count {
        min-width: 1.25rem;
        padding: 0 0.25rem;
        border-radius: var(--size-radius-xs);
        background: var(--color-body-block-bg);
        color: var(--color-tertiary);
        font-family: var(--font-family-mono);
        font-size: var(--font-size-small);
        line-height: 1.25rem;
        text-align: center;
    }

    .pb-fs-toc a:hover .count {
        background: var(--color-primary-light-bg);
        color: var(--color-primary);
    }

    /* one card per field: the field itself renders its own label + control */
    .pb-fs-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(23rem, 1fr));
        gap: 0.75rem;
        /* dense packing keeps a one-third card from leaving a hole after a
           full-width card, and stretch keeps cards in the same row bottom-aligned */
        grid-auto-flow: dense;
        align-items: stretch;
    }

    .pb-fs-item {
        min-width: 0;
        display: flex;
        flex-direction: column;
        border: 0.0625rem solid var(--color-body-line);
        border-radius: var(--size-radius);
        background: var(--color-content-bg);
        padding: 0.625rem 0.25rem 0.5rem;
        transition: var(--transition-fast);
    }

    .pb-fs-item:hover {
        border-color: var(--color-tertiary-light);
        box-shadow: var(--box-shadow-xs);
    }

    .pb-fs-item-span-2 {
        grid-column: span 2;
    }

    .pb-fs-item-span-3 {
        grid-column: 1 / -1;
    }

    .pb-fs-head {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 0.375rem;
        padding: 0 0.875rem 0.5rem;
        overflow-wrap: anywhere;
    }

    .pb-fs-key {
        font-family: var(--font-family-mono);
        font-size: var(--font-size-small);
        line-height: 1.5;
        color: var(--color-primary);
        background: var(--color-primary-light-bg);
        border-radius: var(--size-radius-xs);
        padding: 0.0625rem 0.375rem;
    }

    .pb-fs-class {
        font-family: var(--font-family-mono);
        font-size: var(--font-size-small);
        color: var(--color-muted);
    }

    .pb-fs-note {
        flex: 1 1 100%;
        font-size: var(--font-size-small);
        color: var(--color-tertiary);
        line-height: 1.5;
    }

    /* the card owns the outer spacing, the field keeps its own label column */
    .pb-fs-item > .ub-form {
        flex: 1 1 auto;
        display: flex;
        flex-direction: column;
        justify-content: center;
    }

    .pb-fs-item > .ub-form > .line {
        padding-right: 0.875rem;
    }

    /* wide tables (key/value, values list) keep their columns on narrow
       viewports and scroll inside the card instead of squeezing a column */
    .pb-fs-item .ub-table {
        max-width: 100%;
    }

    .pb-fs-empty {
        margin: 0 0.875rem 0 6.25rem;
        min-height: 2rem;
        display: flex;
        align-items: center;
        padding: 0 0.75rem;
        border: 0.0625rem dashed var(--color-body-line);
        border-radius: var(--size-radius-sm);
        color: var(--color-muted);
        font-size: var(--font-size-small);
        line-height: 1.5;
    }

    @media (max-width: 50rem) {
        .pb-fs-empty {
            margin-left: 0.875rem;
        }
    }

    .pb-fs-item > .ub-form > .line + .line {
        border-top: 0.0625rem dashed var(--color-body-line);
    }

    @media (max-width: 50rem) {
        .pb-fs-grid {
            grid-template-columns: minmax(0, 1fr);
        }

        .pb-fs-item-span-2,
        .pb-fs-item-span-3 {
            grid-column: auto;
        }
    }
</style>

<div class="ub-panel">
    <div class="head">
        <div class="title">字段样式总览（{{ $total }} 个字段）</div>
    </div>
    <div class="body">
        <div class="pb-fs-desc">
            本页把系统内置的每个表单字段各渲染一次，用同一份设计令牌衡量控件尺寸，修改字段样式后可直接在此页对照回归。
            每个卡片左上角是字段类型标识，右侧是对应的字段类，卡片内就是该字段在真实表单中的样子（含标签、控件、提示与帮助文字）。
            <br/>
            仅列表与详情使用的 <span class="pb-fs-key">adminUser</span>、<span class="pb-fs-key">jsonKeyValue</span>
            与布局字段 <span class="pb-fs-key">cascadeGroup</span> 不出现在表单中，因此不在本页展示。
        </div>
        <div class="pb-fs-metrics">
            <div class="pb-fs-metric"><span class="name">控件高度</span><span class="token">--size-control-height · 2rem</span></div>
            <div class="pb-fs-metric"><span class="name">紧凑高度</span><span class="token">--size-control-height-sm · 1.75rem</span></div>
            <div class="pb-fs-metric"><span class="name">控件圆角</span><span class="token">--size-radius-sm · 8px</span></div>
            <div class="pb-fs-metric">
                <span class="pb-fs-swatch" style="background: var(--color-body-line)"></span>
                <span class="name">描边</span><span class="token">--color-body-line</span>
            </div>
            <div class="pb-fs-metric">
                <span class="pb-fs-swatch" style="background: var(--color-focus-ring)"></span>
                <span class="name">焦点环</span><span class="token">--color-focus-ring</span>
            </div>
            <div class="pb-fs-metric">
                <span class="pb-fs-swatch" style="background: var(--color-primary)"></span>
                <span class="name">主色</span><span class="token">--color-primary</span>
            </div>
        </div>
        <div class="pb-fs-toc">
            @foreach($groups as $groupIndex => $group)
                <a href="#pb-fs-group-{{ $groupIndex }}">
                    {{ $group['title'] }}
                    <span class="count">{{ count($group['items']) }}</span>
                </a>
            @endforeach
        </div>
    </div>
</div>

@foreach($groups as $groupIndex => $group)
    <div class="ub-panel" id="pb-fs-group-{{ $groupIndex }}">
        <div class="head">
            <div class="title">{{ $groupIndex + 1 }} · {{ $group['title'] }}</div>
        </div>
        <div class="body">
            <div class="pb-fs-desc">{{ $group['desc'] }}</div>
            <div class="pb-fs-grid">
                <?php
                // wide cards first: a full-width card in the middle of a row of
                // third-width cards leaves two empty columns behind
                $wideItems = [];
                $narrowItems = [];
                foreach ($group['items'] as $fsItem) {
                    if ($fsItem['span'] > 1) {
                        $wideItems[] = $fsItem;
                    } else {
                        $narrowItems[] = $fsItem;
                    }
                }
                $fsItems = array_merge($wideItems, $narrowItems);
                ?>
                @foreach($fsItems as $item)
                    <div class="pb-fs-item @if($item['span'] > 1) pb-fs-item-span-{{ $item['span'] }} @endif" data-field-type="{{ $item['key'] }}">
                        <div class="pb-fs-head">
                            <code class="pb-fs-key">{{ $item['key'] }}</code>
                            <span class="pb-fs-class">ModStart\Field\{{ $item['class'] }}</span>
                            <span class="pb-fs-note">{{ $item['note'] }}</span>
                        </div>
                        @if(!empty($item['emptyHint']))
                            <div class="pb-fs-empty">{{ $item['emptyHint'] }}</div>
                        @else
                            <div class="ub-form">
                                {!! $item['html'] !!}
                            </div>
                        @endif
                    </div>
                @endforeach
            </div>
        </div>
    </div>
@endforeach

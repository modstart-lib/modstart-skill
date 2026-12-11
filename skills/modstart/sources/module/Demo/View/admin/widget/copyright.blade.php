{{--@DEMO Blade View|Tailwind CSS样式tw-，HTML静态内容，链接展示--}}
{{-- height:100% fills the whole stretched column and swallows the bottom margin, so the next row sticks to this card. Subtract the margin to keep the card equal height with its neighbour and keep the row gap. --}}
<div class="ub-content-box margin-bottom tw-flex tw-items-center tw-justify-between tw-flex-wrap"
     style="height:calc(100% - var(--size-margin));gap:1rem;padding:1.25rem;background-image:radial-gradient(46% 64% at 100% 0%, var(--color-primary-soft) 0%, transparent 72%);">
    <div class="tw-flex tw-items-center tw-gap-3 tw-min-w-0">
        <span class="tw-inline-flex tw-items-center tw-justify-center tw-flex-shrink-0"
              style="width:2.75rem;height:2.75rem;border-radius:var(--size-radius-sm);background:var(--color-primary-light-bg);color:var(--color-primary);">
            <i class="iconfont icon-ms" style="font-size:1.5rem;line-height:1;"></i>
        </span>
        <div class="tw-min-w-0">
            <div class="tw-text-lg tw-font-medium tw-truncate" style="color:var(--color-heading);">ModStart 开发框架</div>
            <div class="tw-text-sm tw-mt-1" style="color:var(--color-tertiary);">后台已准备就绪，可从右侧入口开始配置站点</div>
        </div>
    </div>
    <div class="tw-grid tw-flex-shrink-0"
         style="grid-template-columns:repeat(2,minmax(0,1fr));gap:.5rem;">
        <a class="ub-dashboard-hero-link" href="https://modstart.com/store" target="_blank" rel="noreferrer">
            <i class="iconfont icon-folder"></i>模块市场
        </a>
        <a class="ub-dashboard-hero-link" href="https://modstart.com/doc" target="_blank" rel="noreferrer">
            <i class="iconfont icon-book"></i>使用文档
        </a>
        <a class="ub-dashboard-hero-link" href="https://github.com/mzkeep/ModStartDemo" target="_blank" rel="noreferrer">
            <i class="iconfont icon-link-alt"></i>GitHub
        </a>
        <a class="ub-dashboard-hero-link" href="https://gitee.com/mzkeep/ModStartDemo" target="_blank" rel="noreferrer">
            <i class="iconfont icon-link-alt"></i>Gitee
        </a>
    </div></div>
<style>
    .ub-dashboard-hero-link {
        display: inline-flex;
        align-items: center;
        gap: 0.375rem;
        padding: 0.5rem 0.875rem;
        font-size: 0.8125rem;
        line-height: 1;
        color: var(--color-text);
        text-decoration: none;
        border: 1px solid var(--color-body-line);
        border-radius: var(--size-radius-sm);
        background: var(--color-body-block-bg);
        transition: var(--transition-fast);
    }

    .ub-dashboard-hero-link i {
        color: var(--color-tertiary);
        transition: var(--transition-fast);
    }

    .ub-dashboard-hero-link:hover {
        color: var(--color-primary);
        text-decoration: none;
        background: var(--color-primary-light-bg);
        border-color: var(--color-primary-soft);
    }

    .ub-dashboard-hero-link:hover i {
        color: var(--color-primary);
    }

    .ub-dashboard-hero-link:focus-visible {
        outline: none;
        box-shadow: 0 0 0 0.125rem var(--color-focus-ring);
    }

    @media (prefers-reduced-motion: reduce) {
        .ub-dashboard-hero-link,
        .ub-dashboard-hero-link i {
            transition: none;
        }
    }
</style>

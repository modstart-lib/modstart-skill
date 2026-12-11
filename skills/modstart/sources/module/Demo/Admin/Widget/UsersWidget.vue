<!-- @DEMO Vue Widget|Vue单文件组件，ECharts图表初始化，_widgetInitParam参数传递，异步请求，echarts.init实例化 -->
<script>
export default {
    data() {
        return {
            loading: false,
            time: '7',
            total: _widgetInitParam.total,
            delta: _widgetInitParam.delta,
            records: _widgetInitParam.records,
            chart: null,
        }
    },
    computed: {
        totalText() {
            return this.formatNumber(this.total)
        },
        deltaText() {
            var d = parseFloat(this.delta)
            if (isNaN(d)) {
                return ''
            }
            return (d > 0 ? '+' : '') + d + '%'
        },
        deltaTone() {
            return parseFloat(this.delta) < 0 ? 'var(--color-danger)' : 'var(--color-success)'
        },
    },
    watch: {
        time() {
            this.doLoad();
        }
    },
    mounted() {
        this.doRefresh();
    },
    methods: {
        formatNumber(n) {
            if (n === null || n === undefined || n === '') {
                return '-'
            }
            var num = Number(n)
            if (isNaN(num)) {
                return String(n)
            }
            return num.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ',')
        },
        // Read a design token through a probe element: the raw custom property
        // may itself be a var() expression, only the computed color is usable.
        resolveColor(name, fallback) {
            var probe = document.createElement('span')
            probe.style.color = 'var(' + name + ')'
            document.body.appendChild(probe)
            var value = getComputedStyle(probe).color
            document.body.removeChild(probe)
            return value && value !== '' ? value : fallback
        },
        fade(color, alpha) {
            return color.replace(/^rgb\(([^)]+)\)$/, 'rgba($1,' + alpha + ')')
        },
        doLoad() {
            this.loading = true;
            MS.widget.requestInContainer(this, {
                scope: 'admin',
                data: {
                    time: this.time
                },
                success: (res) => {
                    this.loading = false;
                    this.records = res.data.records;
                    this.time = res.data.time;
                    this.total = res.data.total;
                    this.delta = res.data.delta;
                    this.doRefresh();
                }
            })
        },
        doRefresh() {
            if (!this.chart) {
                this.chart = echarts.init(this.$refs.chart);
                MS.ui.onResize(this.$refs.chart, this.chart.resize);
            }
            var primary = this.resolveColor('--color-primary', 'rgb(47,107,255)')
            var lineColor = this.resolveColor('--color-body-line', 'rgb(234,236,240)')
            var tertiary = this.resolveColor('--color-tertiary', 'rgb(102,112,133)')
            this.chart.setOption({
                xAxis: {
                    type: 'category',
                    data: this.records.map(o => o.time),
                    boundaryGap: false,
                    axisLine: {
                        lineStyle: {color: lineColor}
                    },
                    axisTick: {show: false},
                    axisLabel: {
                        show: true,
                        color: tertiary,
                        fontSize: 11,
                        interval: Math.max(0, Math.ceil(this.records.length / 4) - 1),
                        formatter: function (value) {
                            return String(value).slice(5)
                        }
                    }
                },
                yAxis: {
                    type: 'value',
                    splitNumber: 3,
                    axisLine: {show: false},
                    axisTick: {show: false},
                    axisLabel: {
                        show: true,
                        color: tertiary,
                        fontSize: 11
                    },
                    splitLine: {
                        lineStyle: {color: lineColor, type: 'dashed'}
                    }
                },
                grid: {
                    left: 8,
                    right: 12,
                    top: 12,
                    bottom: 4,
                    containLabel: true
                },
                tooltip: {
                    trigger: 'axis',
                    axisPointer: {
                        type: 'line',
                        lineStyle: {color: lineColor}
                    },
                    formatter: function (params) {
                        var item = params[0]
                        return item.name + '<br/>新增 ' + item.data + ' 人'
                    }
                },
                series: [
                    {
                        data: this.records.map(o => o.value),
                        type: 'line',
                        smooth: true,
                        showSymbol: false,
                        symbolSize: 6,
                        itemStyle: {color: primary},
                        lineStyle: {width: 2, color: primary},
                        emphasis: {scale: true},
                        areaStyle: {
                            color: new echarts.graphic.LinearGradient(0, 0, 0, 1, [
                                {offset: 0, color: this.fade(primary, 0.20)},
                                {offset: 1, color: this.fade(primary, 0)}
                            ])
                        }
                    }
                ]
            }, true);
        },
    }
}
</script>

<template>
    <div class="ub-content-box margin-bottom">
        <div class="tw-flex tw-items-center" style="gap:.375rem;">
            <i class="iconfont icon-chart tw-flex-shrink-0" style="color:var(--color-primary);"></i>
            <div class="tw-flex-grow tw-font-medium tw-truncate" style="color:var(--color-heading);">
                用户趋势
            </div>
            <div class="tw-flex-shrink-0">
                <el-select v-model="time" size="small" style="width:7.5rem;">
                    <el-option label="最近 7 天" value="7"></el-option>
                    <el-option label="最近一月" value="30"></el-option>
                    <el-option label="最近一年" value="365"></el-option>
                </el-select>
            </div>
        </div>
        <div class="tw-flex tw-items-baseline tw-mt-3 tw-flex-wrap" style="gap:.5rem;">
            <span class="tw-text-3xl tw-font-semibold tw-tabular-nums tw-leading-8"
                  style="color:var(--color-heading);">{{ totalText }}</span>
            <span v-if="deltaText" class="tw-text-xs tw-tabular-nums tw-font-medium"
                  :style="{color:deltaTone}">{{ deltaText }}</span>
            <span class="tw-text-xs" style="color:var(--color-tertiary);">较上一周期</span>
        </div>
        <div v-loading="loading">
            <div ref="chart" style="height:132px;"></div>
        </div>
    </div>
</template>

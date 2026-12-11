<!-- @DEMO Vue Widget|Vue单文件组件，ECharts图表初始化，_widgetInitParam参数传递，异步请求，echarts.init实例化 -->
<script>
export default {
    data() {
        return {
            loading: false,
            time: '3',
            records: _widgetInitParam.records,
            chart: null,
        }
    },
    mounted() {
        this.doRefresh();
    },
    watch: {
        time() {
            this.doLoad();
        }
    },
    methods: {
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
        statusColor(name, tokens) {
            if (name === '进行中') {
                return tokens.primary
            }
            if (name === '已完成') {
                return tokens.success
            }
            if (name === '已延期') {
                return tokens.warning
            }
            return tokens.primary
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
                    this.doRefresh();
                }
            })
        },
        doRefresh() {
            if (!this.chart) {
                this.chart = echarts.init(this.$refs.chart);
                MS.ui.onResize(this.$refs.chart, this.chart.resize);
            }
            var tokens = {
                primary: this.resolveColor('--color-primary', 'rgb(47,107,255)'),
                success: this.resolveColor('--color-success', 'rgb(18,183,106)'),
                warning: this.resolveColor('--color-warning', 'rgb(247,144,9)'),
                line: this.resolveColor('--color-body-line', 'rgb(234,236,240)'),
                heading: this.resolveColor('--color-heading', 'rgb(16,24,40)'),
                tertiary: this.resolveColor('--color-tertiary', 'rgb(102,112,133)'),
            }
            var self = this
            this.chart.setOption({
                tooltip: {
                    trigger: 'item',
                    formatter: function (params) {
                        return params.name + '：' + params.value
                    }
                },
                grid: {
                    left: 8,
                    right: 44,
                    top: 8,
                    bottom: 8,
                    containLabel: true
                },
                xAxis: {
                    type: 'value',
                    show: false,
                    max: 'dataMax'
                },
                yAxis: {
                    type: 'category',
                    inverse: true,
                    data: this.records.map(o => o.name),
                    axisLine: {show: false},
                    axisTick: {show: false},
                    axisLabel: {
                        color: tokens.tertiary,
                        fontSize: 12
                    }
                },
                series: [
                    {
                        type: 'bar',
                        barWidth: 14,
                        data: this.records.map(function (o) {
                            return {
                                value: o.value,
                                name: o.name,
                                itemStyle: {
                                    color: self.statusColor(o.name, tokens),
                                    borderRadius: [0, 7, 7, 0]
                                }
                            }
                        }),
                        label: {
                            show: true,
                            position: 'right',
                            color: tokens.heading,
                            fontSize: 12,
                            formatter: function (params) {
                                return params.value
                            }
                        },
                        backgroundStyle: {
                            color: tokens.line
                        },
                        showBackground: true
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
            <i class="iconfont icon-list tw-flex-shrink-0" style="color:var(--color-primary);"></i>
            <div class="tw-flex-grow tw-font-medium tw-truncate" style="color:var(--color-heading);">
                任务状态
            </div>
            <div class="tw-flex-shrink-0">
                <el-select v-model="time" size="small" style="width:7.5rem;">
                    <el-option label="最近 3 天" value="3"></el-option>
                    <el-option label="最近一周" value="7"></el-option>
                    <el-option label="最近一月" value="30"></el-option>
                </el-select>
            </div>
        </div>
        <div v-loading="loading">
            <div ref="chart" style="height:172px;"></div>
        </div>
    </div>
</template>

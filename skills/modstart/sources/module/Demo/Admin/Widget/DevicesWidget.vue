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
    computed: {
        total() {
            return this.records.reduce(function (sum, item) {
                return sum + Number(item.value || 0)
            }, 0)
        },
        totalText() {
            return String(this.total).replace(/\B(?=(\d{3})+(?!\d))/g, ',')
        },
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
            var palette = [
                this.resolveColor('--color-primary', 'rgb(47,107,255)'),
                this.resolveColor('--color-success', 'rgb(18,183,106)'),
                this.resolveColor('--color-warning', 'rgb(247,144,9)'),
                this.resolveColor('--color-danger', 'rgb(240,68,56)'),
                this.resolveColor('--color-tertiary', 'rgb(102,112,133)'),
            ];
            var seriesData = this.records.map(function (item, index) {
                return {
                    value: item.value,
                    name: item.name,
                    itemStyle: {color: palette[index % palette.length]}
                }
            })
            var total = this.records.reduce(function (sum, item) {
                return sum + Number(item.value || 0)
            }, 0)
            this.chart.setOption({
                tooltip: {
                    trigger: 'item',
                    formatter: function (params) {
                        return params.name + '：' + params.value + '（' + params.percent + '%）'
                    }
                },
                legend: {
                    orient: 'vertical',
                    right: 0,
                    top: 'middle',
                    itemWidth: 8,
                    itemHeight: 8,
                    itemGap: 12,
                    icon: 'circle',
                    textStyle: {
                        fontSize: 12,
                        color: this.resolveColor('--color-tertiary', 'rgb(102,112,133)')
                    },
                    formatter: function (name) {
                        var item = seriesData.filter(function (o) {
                            return o.name === name
                        })[0]
                        var percent = total > 0 && item ? (item.value / total * 100).toFixed(0) : 0
                        return name + '  ' + percent + '%'
                    }
                },
                series: [
                    {
                        name: '访问占比',
                        type: 'pie',
                        radius: ['52%', '76%'],
                        center: ['30%', '50%'],
                        avoidLabelOverlap: false,
                        data: seriesData,
                        itemStyle: {
                            borderRadius: 6,
                            borderColor: this.resolveColor('--color-content-bg', 'rgb(255,255,255)'),
                            borderWidth: 2
                        },
                        label: {show: false},
                        labelLine: {show: false}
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
            <i class="iconfont icon-desktop tw-flex-shrink-0" style="color:var(--color-primary);"></i>
            <div class="tw-flex-grow tw-font-medium tw-truncate" style="color:var(--color-heading);">
                访问设备
            </div>
            <div class="tw-flex-shrink-0">
                <el-select v-model="time" size="small" style="width:7.5rem;">
                    <el-option label="最近 3 天" value="3"></el-option>
                    <el-option label="最近一周" value="7"></el-option>
                    <el-option label="最近一月" value="30"></el-option>
                </el-select>
            </div>
        </div>
        <div v-loading="loading" style="position:relative;">
            <div ref="chart" style="height:150px;"></div>
            <div style="position:absolute;left:30%;top:50%;transform:translate(-50%,-50%);text-align:center;pointer-events:none;">
                <div class="tw-text-xl tw-font-semibold tw-tabular-nums"
                     style="color:var(--color-heading);line-height:1.2;">{{ totalText }}</div>
                <div class="tw-text-xs" style="color:var(--color-tertiary);">总访问</div>
            </div>
        </div>
    </div>
</template>

// @DEMO 主题模块|Static Resources|引用框架Webpack配置函数，传入模块目录路径

const webpackConfigFn = require('./../../../../vendor/modstart/modstart/resources/asset/src/mod/webpack.config.js');
module.exports = webpackConfigFn(__dirname);

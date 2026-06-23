const webpack = require('webpack');

const webpackConfig = require('./webpack.config')({ watch: true });

const bundler = webpack(webpackConfig);

bundler.watch({
  aggregateTimeout: 300,
  poll: false,
}, (err, stats) => {
  if (err) {
    console.error(err);
    return;
  }

  if (stats.hasErrors()) {
    console.error(stats.toString({ colors: true, errors: true }));
    return;
  }

  console.log('\x1b[32m%s\x1b[0m', '✓ webpack rebuilt at ' + new Date().toLocaleTimeString());
});
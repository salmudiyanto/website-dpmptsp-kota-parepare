// Transformer Babel khusus Jest. Dipisah dari konfigurasi Laravel Mix agar build asset tidak terpengaruh.
module.exports = require('babel-jest').createTransformer({
  presets: [['@babel/preset-env', { targets: { node: 'current' } }]],
  babelrc: false,
  configFile: false,
});

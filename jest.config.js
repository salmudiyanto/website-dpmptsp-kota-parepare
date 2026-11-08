// Konfigurasi test front end (Jest + Vue Test Utils v1 untuk Vue 2).
const transformerBabel = '<rootDir>/tests/Frontend/babel-transformer.js';

module.exports = {
  testEnvironment: 'jsdom',
  roots: ['<rootDir>/tests/Frontend'],
  testMatch: ['**/*.spec.js'],
  moduleFileExtensions: ['js', 'json', 'vue'],
  transform: {
    '^.+\\.js$': transformerBabel,
    '^.+\\.vue$': 'vue-jest',
  },
  globals: {
    'vue-jest': { transform: { js: require.resolve('./tests/Frontend/babel-transformer.js') } },
  },
};

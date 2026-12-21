module.exports = {
  'root': true,
  'env': {
    'node': true,
    'browser': true,
    'es6': true
  },
  'extends': ['plugin:vue/recommended', 'plugin:vue/essential', 'plugin:vue/strongly-recommended'],
  'parserOptions': {
    parser: '@babel/eslint-parser'
  },
  'rules': {
    'no-console': process.env.NODE_ENV === 'production' ? 'error' : 'off',
    'no-debugger': process.env.NODE_ENV === 'production' ? 'error' : 'off',
    'new-cap': 0,

    'semi': ['error', 'never'],
    'max-len': 'off',
    'linebreak-style': 'off',
    'camelcase': 'off',
    'arrow-parens': ['error', 'as-needed'],
    'vue/multiline-html-element-content-newline': 'off',
    'no-use-before-define': ['error', { 'functions': false }],
    // Best Practices
    'eqeqeq': 'error',
    'no-invalid-this': 'error',
    'no-return-assign': 'error',
    'no-unused-expressions': ['error', { 'allowTernary': true }],
    'no-useless-concat': 'error',
    'no-useless-return': 'error',
    'vue/no-unused-vars': 'error',
  
    // Variable
    'init-declarations': 'error',
    'no-use-before-define': 'error',
  

    // Stylistic Issues
    'array-bracket-newline': ['error', { 'multiline': true, 'minItems': null }],
    'array-bracket-spacing': 'error',
    'brace-style': ['error', '1tbs', { 'allowSingleLine': true }],
    'block-spacing': 'error',
    'comma-dangle': 'error',
    'comma-spacing': 'error',
    'comma-style': 'error',
    'computed-property-spacing': 'error',
    'func-call-spacing': 'error',
    'implicit-arrow-linebreak': ['error', 'beside'],
    'indent': ['error', 2],
    'keyword-spacing': 'error',
    'multiline-ternary': ['error', 'never'],
    'no-lonely-if': 'error',
    'no-mixed-operators': 'error',
    'no-multiple-empty-lines': ['error', { 'max': 2, 'maxEOF': 1 }],
    'no-unneeded-ternary': 'error',
    'no-whitespace-before-property': 'error',
    'nonblock-statement-body-position': 'error',
    'object-property-newline': ['error', { 'allowAllPropertiesOnSameLine': true }],
    'quote-props': ['error', 'consistent'],
    'quotes': ['error', 'single'],
    'semi': ['error', 'never'],
    'semi-spacing': 'error',
    'space-before-blocks': 'error',
    'space-before-function-paren': 'error',
    'space-in-parens': 'error',
    'space-infix-ops': 'error',
    'space-unary-ops': 'error',

    // ES6
    'arrow-spacing': 'error',
    'no-confusing-arrow': 'error',
    'no-duplicate-imports': 'error',
    'no-var': 'error',
    'object-shorthand': 'error',
    'prefer-const': 'error',
    'prefer-template': 'error'
 
  },
  'settings': {
    'import/extensions': [
      '.js',
      '.jsx'
    ],
    'import/resolver': {
      'alias': {
        'map': [
          ['@', './resources/js/src/'],
          ['~', './resources/js']
        ],
        'extensions': ['.js', '.vue']
      }
    }
  }
}

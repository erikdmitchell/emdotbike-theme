/**
 * ESLint flat config: the `@wordpress/scripts` default (WordPress recommended rules,
 * browser globals) plus the theme's own rule tweaks.
 */
const defaultConfig = require( '@wordpress/scripts/config/eslint.config.cjs' );

module.exports = [
	...defaultConfig,
	{
		rules: {
			camelcase: 'off',
		},
	},
];

/**
 * ESLint flat config (ESLint 10 reads only this format).
 */
import wordpress from '@wordpress/eslint-plugin';

export default [
	{
		ignores: ['build/**', 'assets/js/**', 'vendor/**', '**/*.min.js'],
	},
	...wordpress.configs.recommended,
	{
		languageOptions: {
			globals: {
				wp: 'readonly',
				jQuery: 'readonly',
				ajaxurl: 'readonly',
			},
		},
		rules: {
			camelcase: 'off',
		},
	},
];

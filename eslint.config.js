import js from '@eslint/js';
import skipFormatting from '@vue/eslint-config-prettier';
import { vueTsConfigs, withVueTs } from '@vue/eslint-config-typescript';
import pluginVue from 'eslint-plugin-vue';

export default withVueTs(
    {
        scriptLangs: ['ts', 'js'],
    },
    {
        name: 'app/ignores',
        ignores: [
            'public/**',
            'vendor/**',
            'node_modules/**',
            'storage/**',
            'bootstrap/cache/**',
        ],
    },
    js.configs.recommended,
    ...pluginVue.configs['flat/essential'],
    vueTsConfigs.recommended,
    skipFormatting,
    {
        name: 'app/rules',
        rules: {
            'vue/multi-word-component-names': 'off',
            'no-undef': 'off',
            'no-useless-assignment': 'off',
            'prefer-const': 'warn',
            '@typescript-eslint/no-explicit-any': 'off',
            '@typescript-eslint/no-unused-vars': 'warn',
            '@typescript-eslint/ban-ts-comment': 'warn',
        },
    },
);

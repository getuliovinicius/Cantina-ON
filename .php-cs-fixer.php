<?php

use PhpCsFixer\Config;
use PhpCsFixer\Finder;

$rules  = [
    '@PSR12'                                           => true,

    /** Alias */
    // 'no_mixed_echo_print'                              => ['use' => 'echo'],
    /** Array Notation */
    'array_syntax'                                     => ['syntax' => 'short'],
    'no_multiline_whitespace_around_double_arrow'      => true,
    'no_whitespace_before_comma_in_array'              => true,
    'normalize_index_brace'                            => true,
    'trim_array_spaces'                                => true,
    'whitespace_after_comma_in_array'                  => true,

    /** Basic */
    'single_line_empty_body'                           => true,

    /** Casing */
    'class_reference_name_casing'                      => true,
    'native_function_casing'                           => true,
    'integer_literal_case'                             => true,
    'magic_constant_casing'                            => true,
    'magic_method_casing'                              => true,
    'native_function_type_declaration_casing'          => true,

    /** Cast Notation */
    'cast_spaces'                                      => true,
    'no_short_bool_cast'                               => true,

    /** Class Notation */
    'class_attributes_separation'                      => ['elements' => ['method' => 'one']],
    'no_null_property_initialization'                  => true,
    // 'self_accessor'                                    => true,
    /** Comment */
    'no_empty_comment'                                 => true,
    'single_line_comment_spacing'                      => true,
    'single_line_comment_style'                        => ['comment_types' => ['hash']],

    /** Control Structure */
    'empty_loop_body'                                  => ['style' => 'braces'],
    'include'                                          => true,
    'no_superfluous_elseif'                            => true,
    'no_unneeded_control_parentheses'                  => [
        'statements' => [
            'break',
            'clone',
            'continue',
            'echo_print',
            'others',
            'return',
            'switch_case',
            'yield',
            'yield_from',
        ],
    ],
    'no_useless_else'                                  => true,
    // 'simplified_if_return'                             => true,
    'trailing_comma_in_multiline'                      => ['elements' => ['arrays']],

    /** Function Notation */
    'function_typehint_space'                          => true,
    'nullable_type_declaration_for_default_null_value' => ['use_nullable_type_declaration' => false],

    /** Import */
    'fully_qualified_strict_types'                     => true,
    'no_unneeded_import_alias'                         => true,
    'no_unused_imports'                                => true,

    /** Language Construct */
    'combine_consecutive_issets'                       => true,
    'combine_consecutive_unsets'                       => true,
    'declare_equal_normalize'                          => ['space' => 'single'],
    'declare_parentheses'                              => true,
    // 'explicit_indirect_variable'                       => true,
    'single_space_around_construct'                    => true,

    /** Namespace Notation */
    'no_leading_namespace_whitespace'                  => true,

    /** Operator */
    'binary_operator_spaces'                           => [
        'operators' => [
            '=>' => 'align',
            '='  => 'align',
        ],
    ],
    'concat_space'                                     => ['spacing' => 'one'],
    'object_operator_without_whitespace'               => true,
    // 'increment_style'                                  => true,
    'not_operator_with_space'                          => true,
    'object_operator_without_whitespace'               => true,
    'operator_linebreak'                               => ['only_booleans' => true],
    'standardize_not_equals'                           => true,
    'unary_operator_spaces'                            => true,

    /** PHPDoc */
    // 'no_blank_lines_after_phpdoc'                      => true,
    // 'no_empty_phpdoc'                                  => true,
    // 'phpdoc_align'                                     => true,
    // 'phpdoc_annotation_without_dot'                    => true,
    // 'phpdoc_indent'                                    => true,
    // 'phpdoc_inline_tag'                                => true,
    // 'phpdoc_no_access'                                 => true,
    // 'phpdoc_no_alias_tag'                              => true,
    // 'phpdoc_no_empty_return'                           => true,
    // 'phpdoc_no_package'                                => true,
    // 'phpdoc_no_useless_inheritdoc'                     => true,
    // 'phpdoc_return_self_reference'                     => true,
    // 'phpdoc_scalar'                                    => true,
    // 'phpdoc_separation'                                => true,
    // 'phpdoc_single_line_var_spacing'                   => true,
    // 'phpdoc_summary'                                   => true,
    // 'phpdoc_to_comment'                                => true,
    // 'phpdoc_trim'                                      => true,
    // 'phpdoc_types'                                     => true,
    // 'phpdoc_var_without_name'                          => true,
    /** PHPUnit */
    // 'php_unit_fqcn_annotation'                         => true,
    'php_unit_method_casing'                           => ['case' => 'snake_case'],

    /** Return Notation */
    // 'no_useless_return'                                => true,
    'simplified_null_return'                           => true,

    /** Semicolon */
    'multiline_whitespace_before_semicolons'           => false,
    'no_empty_statement'                               => true,
    'no_singleline_whitespace_before_semicolons'       => true,
    // 'semicolon_after_instruction'                      => true,
    'space_after_semicolon'                            => true,

    /** String Notation */
    // 'explicit_string_variable'                         => true,
    'simple_to_complex_string_variable'                => true,
    'single_quote'                                     => true,

    /** Whitespace */
    'array_indentation'                                => true,
    'blank_line_before_statement'                      => [
        'statements' => [
            'default',
            'exit',
            'goto',
            'return',
            'switch',
            'throw',
            'try',
            'yield',
            'yield_from',
        ],
    ],
    'method_chaining_indentation'                      => true,
    'no_extra_blank_lines'                             => [
        'tokens' => [
            'attribute',
            'case',
            'continue',
            'curly_brace_block',
            'default',
            'extra',
            'parenthesis_brace_block',
            'square_brace_block',
            'switch',
            'throw',
            'use',
        ],
    ],
    'no_spaces_around_offset'                          => true,
    'types_spaces'                                     => true,
];

$finder = Finder::create()
    // ->in(__DIR__)
    ->exclude('resources');

$config = new Config();

// return $config->setRules($rules);
return $config->setFinder($finder)->setRules($rules);
// return $config->setFinder($finder)->setRules($rules)->setLineEnding("\n")->setIndent("\t");

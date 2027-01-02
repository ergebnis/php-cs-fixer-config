# Changelog

All notable changes to this project will be documented in this file.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.0.0/), and this project adheres to [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

## Unreleased

For a full diff see [`7.0.2...main`][7.0.2...main].

## [`7.0.2`][7.0.2]

For a full diff see [`7.0.1...7.0.2`][7.0.1...7.0.2].

### Fixed

- Updated `friendsofphp/php-cs-fixer` ([#1689]), by [@dependabot]

## [`7.0.1`][7.0.1]

For a full diff see [`7.0.0...7.0.1`][7.0.0...7.0.1].

### Fixed

- Disabled the `phpdoc_nullable_type` fixer ([#1688]), by [@localheinz]

## [`7.0.0`][7.0.0]

For a full diff see [`6.69.1...7.0.0`][6.69.1...7.0.0].

### Changed

- Updated `friendsofphp/php-cs-fixer` ([#1661]), by [@dependabot]
- Enabled and configured the `blank_line_after_statement` instead of the `ErickSkrauch/line_break_after_statements` fixer ([#1663]), by [@localheinz]
- Added `match` to the `statements` option of the `blank_line_before_statement` fixer in the `Config\RuleSet\Php80`, `Config\RuleSet\Php81`, `Config\RuleSet\Php82`, `Config\RuleSet\Php83`, `Config\RuleSet\Php84`, `Config\RuleSet\Php85`, and `Config\RuleSet\Php86` rule sets ([#1666]), by [@localheinz]
- Enabled the `blank_line_between_statement_groups` fixer ([#1667]), by [@localheinz]
- Set the `multi_line_minimum_number_of_items` option of the `class_definition` fixer to `2` ([#1668]), by [@localheinz]
- Set the `space_before_named_argument` option of the `colon_space` fixer to `none` in the `Config\RuleSet\Php80`, `Config\RuleSet\Php81`, `Config\RuleSet\Php82`, `Config\RuleSet\Php83`, `Config\RuleSet\Php84`, `Config\RuleSet\Php85`, and `Config\RuleSet\Php86` rule sets ([#1669]), by [@localheinz]
- Enabled the `define_call` fixer in the `Config\RuleSet\Php80`, `Config\RuleSet\Php81`, `Config\RuleSet\Php82`, `Config\RuleSet\Php83`, `Config\RuleSet\Php84`, `Config\RuleSet\Php85`, and `Config\RuleSet\Php86` rule sets ([#1670]), by [@localheinz]
- Enabled the `exit_parentheses` fixer ([#1671]), by [@localheinz]
- Enabled the `fully_multiline_array` fixer ([#1672]), by [@localheinz]
- Enabled the `long_to_shorthand_operator_for_complex_targets` fixer ([#1673]), by [@localheinz]
- Configured the `functions` option of the `mb_str_functions` fixer ([#1674]), by [@localheinz]
- Set the `minimum_number_of_parameters` option of the `method_argument_space` fixer to `2` ([#1675]), by [@localheinz]
- Enabled and configured the `multiline_control_structure_condition` fixer ([#1676]), by [@localheinz]
- Added `ternary_condition` to the `statements` option of the `no_unneeded_control_parentheses` fixer ([#1677]), by [@localheinz]
- Enabled the `php_unit_does_not_perform_assertions_annotation` fixer in the `Config\RuleSet\Php71`, `Config\RuleSet\Php72`, `Config\RuleSet\Php73`, `Config\RuleSet\Php74`, `Config\RuleSet\Php80`, `Config\RuleSet\Php81`, `Config\RuleSet\Php82`, `Config\RuleSet\Php83`, `Config\RuleSet\Php84`, `Config\RuleSet\Php85`, and `Config\RuleSet\Php86` rule sets ([#1678]), by [@localheinz]
- Enabled the `php_unit_scenario_annotation` fixer ([#1679]), by [@localheinz]
- Enabled and configured the `phpdoc_multiline_shape` fixer ([#1680]), by [@localheinz]
- Enabled and configured the `phpdoc_multiline_throws` fixer ([#1681]), by [@localheinz]
- Enabled and configured the `phpdoc_nullable_type` fixer ([#1682]), by [@localheinz]
- Enabled and configured the `phpdoc_shape_key_order` fixer ([#1683]), by [@localheinz]
- Enabled and configured the `phpdoc_trailing_comma_in_multiline_shape` fixer ([#1684]), by [@localheinz]
- Enabled the `phpdoc_type_indentation` fixer ([#1685]), by [@localheinz]
- Set the `indent_multiline_statements` option of the `statement_indentation` fixer to `true` ([#1686]), by [@localheinz]
- Added `closure_use` to the `elements` option of the `trailing_comma_in_multiline` fixer in the `Config\RuleSet\Php80`, `Config\RuleSet\Php81`, `Config\RuleSet\Php82`, `Config\RuleSet\Php83`, `Config\RuleSet\Php84`, `Config\RuleSet\Php85`, and `Config\RuleSet\Php86` rule sets ([#1687]), by [@localheinz]

### Fixed

- Updated `friendsofphp/php-cs-fixer` ([#1662]), by [@dependabot]

### Removed

- Removed `erickskrauch/php-cs-fixer-custom-fixers` ([#1664]), by [@localheinz]

## [`6.69.1`][6.69.1]

For a full diff see [`6.69.0...6.69.1`][6.69.0...6.69.1].

### Fixed

- Updated `kubawerlos/php-cs-fixer-custom-fixers` ([#1632]), by [@dependabot]
- Updated `friendsofphp/php-cs-fixer` ([#1635]), by [@dependabot]

## [`6.69.0`][6.69.0]

For a full diff see [`6.68.0...6.69.0`][6.68.0...6.69.0].

### Changed

- Enabled the `multi_line_extends_each_single_line` option of the `class_definition` fixer ([#1620]), by [@localheinz]

## [`6.68.0`][6.68.0]

For a full diff see [`6.67.0...6.68.0`][6.67.0...6.68.0].

### Added

- Added `PhpVersion::isLessThan()` ([#1607]), by [@localheinz]

### Changed

- Changed the exception message thrown by `Factory` to say less than instead of smaller than ([#1608]), by [@localheinz]

### Deprecated

- Deprecated `PhpVersion::isSmallerThan()` ([#1608]), by [@localheinz]

## [`6.67.0`][6.67.0]

For a full diff see [`6.66.0...6.67.0`][6.66.0...6.67.0].

### Changed

- Allowed installation on PHP 8.7 ([#1606]), by [@localheinz]

## [`6.66.0`][6.66.0]

For a full diff see [`6.65.0...6.66.0`][6.65.0...6.66.0].

### Added

- Added support for PHP 8.6 ([#1596]), by [@localheinz]

### Fixed

- Updated `friendsofphp/php-cs-fixer` ([#1601]), by [@dependabot]

## [`6.65.0`][6.65.0]

For a full diff see [`6.64.3...6.65.0`][6.64.3...6.65.0].

### Added

- Added `Config\RuleSet\Php86` rule set ([#1592]), by [@localheinz]

### Changed

- Added `never-return`, `never-returns`, and `no-return` to the `types` option of the `phpdoc_scalar` fixer ([#1588]), by [@localheinz]
- Added `get_class_this` to the `functions` option of the `function_to_constant` fixer in the `Config\RuleSet\Php55`, `Config\RuleSet\Php56`, `Config\RuleSet\Php70`, `Config\RuleSet\Php71`, `Config\RuleSet\Php72`, `Config\RuleSet\Php73`, and `Config\RuleSet\Php74` rule sets ([#1589]), by [@localheinz]
- Enabled and configured the `heredoc_indentation` fixer in the `Config\RuleSet\Php73`, `Config\RuleSet\Php74`, `Config\RuleSet\Php80`, `Config\RuleSet\Php81`, `Config\RuleSet\Php82`, `Config\RuleSet\Php83`, `Config\RuleSet\Php84`, and `Config\RuleSet\Php85` rule sets ([#1590]), by [@localheinz]

### Fixed

- Disabled the `phpdoc_to_property_type` fixer in the `Config\RuleSet\Php74`, `Config\RuleSet\Php80`, `Config\RuleSet\Php81`, `Config\RuleSet\Php82`, `Config\RuleSet\Php83`, `Config\RuleSet\Php84`, and `Config\RuleSet\Php85` rule sets ([#1591]), by [@localheinz]

## [`6.64.3`][6.64.3]

For a full diff see [`6.64.2...6.64.3`][6.64.2...6.64.3].

### Fixed

- Updated `kubawerlos/php-cs-fixer-custom-fixers` ([#1577]), by [@dependabot]
- Disabled the `nullable_type_declaration_for_default_null_value` fixer in the `Config\RuleSet\Php53`, `Config\RuleSet\Php54`, `Config\RuleSet\Php55`, and `Config\RuleSet\Php56` rule sets ([#1578]), by [@localheinz]
- Set the `syntax` option of the `list_syntax` fixer to `long` in the `Config\RuleSet\Php53`, `Config\RuleSet\Php54`, `Config\RuleSet\Php55`, and `Config\RuleSet\Php56` rule sets ([#1579]), by [@localheinz]
- Disabled the `ternary_to_null_coalescing` fixer in the `Config\RuleSet\Php53`, `Config\RuleSet\Php54`, `Config\RuleSet\Php55`, and `Config\RuleSet\Php56` rule sets ([#1580]), by [@localheinz]
- Disabled the `combine_nested_dirname` fixer in the `Config\RuleSet\Php53`, `Config\RuleSet\Php54`, `Config\RuleSet\Php55`, and `Config\RuleSet\Php56` rule sets ([#1581]), by [@localheinz]
- Disabled the `declare_strict_types` fixer in the `Config\RuleSet\Php53`, `Config\RuleSet\Php54`, `Config\RuleSet\Php55`, and `Config\RuleSet\Php56` rule sets ([#1582]), by [@localheinz]
- Disabled the `date_time_immutable` fixer in the `Config\RuleSet\Php53` and `Config\RuleSet\Php54` rule sets ([#1583]), by [@localheinz]
- Disabled the `static_lambda` fixer in the `Config\RuleSet\Php53` rule set ([#1584]), by [@localheinz]
- Disabled the `explicit_indirect_variable` fixer in the `Config\RuleSet\Php53`, `Config\RuleSet\Php54`, `Config\RuleSet\Php55`, and `Config\RuleSet\Php56` rule sets ([#1586]), by [@localheinz]
- Disabled the `regular_callable_call` fixer in the `Config\RuleSet\Php53`, `Config\RuleSet\Php54`, `Config\RuleSet\Php55`, and `Config\RuleSet\Php56` rule sets ([#1587]), by [@localheinz]

## [`6.64.2`][6.64.2]

For a full diff see [`6.64.1...6.64.2`][6.64.1...6.64.2].

### Fixed

- Updated `friendsofphp/php-cs-fixer` ([#1575]), by [@dependabot]

## [`6.64.1`][6.64.1]

For a full diff see [`6.64.0...6.64.1`][6.64.0...6.64.1].

### Fixed

- Updated `kubawerlos/php-cs-fixer-custom-fixers` ([#1528]), by [@dependabot]
- Updated `friendsofphp/php-cs-fixer` ([#1529]), by [@dependabot]

## [`6.64.0`][6.64.0]

For a full diff see [`6.63.3...6.64.0`][6.63.3...6.64.0].

### Changed

- Allowed installation on PHP 8.6 ([#1521]), by [@localheinz]

## [`6.63.3`][6.63.3]

For a full diff see [`6.63.2...6.63.3`][6.63.2...6.63.3].

### Fixed

- Updated `friendsofphp/php-cs-fixer` ([#1487]), by [@dependabot]
- Updated `friendsofphp/php-cs-fixer` ([#1496]), by [@dependabot]
- Updated `kubawerlos/php-cs-fixer-custom-fixers` ([#1496]), by [@dependabot]

## [`6.63.2`][6.63.2]

For a full diff see [`6.63.1...6.63.2`][6.63.1...6.63.2].

### Fixed

- Updated `friendsofphp/php-cs-fixer` ([#1484]), by [@dependabot]

## [`6.63.1`][6.63.1]

For a full diff see [`6.63.0...6.63.1`][6.63.0...6.63.1].

### Fixed

- Updated `friendsofphp/php-cs-fixer` ([#1453]), by [@dependabot]

## [`6.63.0`][6.63.0]

For a full diff see [`6.62.3...6.63.0`][6.62.3...6.63.0].

### Added

- Added branch alias ([#1450]), by [@localheinz]

### Fixed

- Updated `friendsofphp/php-cs-fixer` ([#1448]), by [@dependabot]

## [`6.62.3`][6.62.3]

For a full diff see [`6.62.2...6.62.3`][6.62.2...6.62.3].

### Fixed

- Updated `friendsofphp/php-cs-fixer` ([#1443]), by [@dependabot]

## [`6.62.2`][6.62.2]

For a full diff see [`6.62.1...6.62.2`][6.62.1...6.62.2].

### Fixed

- Updated `friendsofphp/php-cs-fixer` ([#1433]), by [@dependabot]

## [`6.62.1`][6.62.1]

For a full diff see [`6.62.0...6.62.1`][6.62.0...6.62.1].

### Fixed

- Updated `kubawerlos/php-cs-fixer-custom-fixers` ([#1416]), by [@dependabot]
- Updated `friendsofphp/php-cs-fixer` ([#1418]), by [@dependabot]

## [`6.62.0`][6.62.0]

For a full diff see [`6.61.1...6.62.0`][6.61.1...6.62.0].

### Changed

- Updated `kubawerlos/php-cs-fixer-custom-fixers` ([#1412]), by [@dependabot]
- Enabled `make_version_complete` option of `PhpCsFixerCustomFixers/php_unit_requires_constraint` fixer ([#1415]), by [@localheinz]

## [`6.61.1`][6.61.1]

For a full diff see [`6.61.0...6.61.1`][6.61.0...6.61.1].

### Fixed

- Updated `friendsofphp/php-cs-fixer` ([#1404]), by [@dependabot]

## [`6.61.0`][6.61.0]

For a full diff see [`6.60.2...6.61.0`][6.60.2...6.61.0].

### Changed

- Enabled the `no_whitespace_in_empty_array` fixer ([#1401]), by [@localheinz]
- Started using `ensure_single_line_for_single_argument` for `on_multiline` option of `method_argument_space` fixer ([#1402]), by [@localheinz]

## [`6.60.2`][6.60.2]

For a full diff see [`6.60.1...6.60.2`][6.60.1...6.60.2].

### Fixed

- Updated `kubawerlos/php-cs-fixer-custom-fixers` ([#1381]), by [@dependabot]

## [`6.60.1`][6.60.1]

For a full diff see [`6.60.0...6.60.1`][6.60.0...6.60.1].

### Fixed

- Updated `friendsofphp/php-cs-fixer` ([#1377]), by [@dependabot]

## [`6.60.0`][6.60.0]

For a full diff see [`6.59.0...6.60.0`][6.59.0...6.60.0].

### Changed

- Updated `kubawerlos/php-cs-fixer-custom-fixers` ([#1360]), by [@dependabot]
- Updated `friendsofphp/php-cs-fixer` ([#1372]), by [@dependabot]
- Set the `case`, `class`, and `trait_import` options of the `phpdoc_line_span` fixer to `multi` ([#1373]), by [@localheinz]

## [`6.59.0`][6.59.0]

For a full diff see [`6.58.2...6.59.0`][6.58.2...6.59.0].

### Changed

- Updated `friendsofphp/php-cs-fixer` ([#1345]), by [@dependabot]
- Enabled the `attribute_block_no_spaces` fixer ([#1350]), by [@localheinz]
- Enabled the `no_redundant_readonly_property` fixer ([#1351]), by [@localheinz]
- Enabled the `phpdoc_types_no_duplicates` fixer ([#1352]), by [@localheinz]

## [`6.58.2`][6.58.2]

For a full diff see [`6.58.1...6.58.2`][6.58.1...6.58.2].

### Fixed

- Updated `friendsofphp/php-cs-fixer` ([#1341]), by [@dependabot]

## [`6.58.1`][6.58.1]

For a full diff see [`6.58.0...6.58.1`][6.58.0...6.58.1].

### Fixed

- Updated `friendsofphp/php-cs-fixer` ([#1336]), by [@dependabot]

## [`6.58.0`][6.58.0]

For a full diff see [`6.57.1...6.58.0`][6.57.1...6.58.0].

### Changed

- Updated `friendsofphp/php-cs-fixer` ([#1330]), by [@dependabot]

## [`6.57.1`][6.57.1]

For a full diff see [`6.57.0...6.57.1`][6.57.0...6.57.1].

### Fixed

- Updated `friendsofphp/php-cs-fixer` ([#1322]), by [@dependabot]

## [`6.57.0`][6.57.0]

For a full diff see [`6.56.1...6.57.0`][6.56.1...6.57.0].

### Changed

- Updated `friendsofphp/php-cs-fixer` ([#1318]), by [@dependabot]
- Enabled `stringable_for_to_string fixer` ([#1321]), by [@localheinz]

### Fixed

- Updated `erickskrauch/php-cs-fixer-custom-fixers` ([#1319]), by [@dependabot]

## [`6.56.1`][6.56.1]

For a full diff see [`6.56.0...6.56.1`][6.56.0...6.56.1].

### Fixed

- Updated `friendsofphp/php-cs-fixer` ([#1309]), by [@dependabot]

## [`6.56.0`][6.56.0]

For a full diff see [`6.55.0...6.56.0`][6.55.0...6.56.0].

### Changed

- Updated `friendsofphp/php-cs-fixer` ([#1306]), by [@dependabot]

## [`6.55.0`][6.55.0]

For a full diff see [`6.54.0...6.55.0`][6.54.0...6.55.0].

### Changed

- Updated `kubawerlos/php-cs-fixer-custom-fixers` ([#1289]), by [@dependabot]
- Updated `friendsofphp/php-cs-fixer` ([#1296]), by [@dependabot]
- Updated `kubawerlos/php-cs-fixer-custom-fixers` ([#1298]), by [@dependabot]

## [`6.54.0`][6.54.0]

For a full diff see [`6.53.0...6.54.0`][6.53.0...6.54.0].

### Added

- Added `Config\Ruleset\Php85` rule set ([#1242]), by [@localheinz]
- Added support for PHP 8.5 ([#1282]), by [@localheinz]

### Changed

- Updated `friendsofphp/php-cs-fixer` ([#1280]), by [@dependabot]

## [`6.53.0`][6.53.0]

For a full diff see [`6.52.0...6.53.0`][6.52.0...6.53.0].

### Changed

- Allowed installation on PHP 8.5 ([#1270]), by [@localheinz]

## [`6.52.0`][6.52.0]

For a full diff see [`6.51.0...6.52.0`][6.51.0...6.52.0].

### Changed

- Updated `kubawerlos/php-cs-fixer-custom-fixers` ([#1266]), by [@dependabot]
- Updated `friendsofphp/php-cs-fixer` ([#1267]), by [@dependabot]

## [`6.51.0`][6.51.0]

For a full diff see [`6.50.0...6.51.0`][6.50.0...6.51.0].

### Changed

- Updated `kubawerlos/php-cs-fixer-custom-fixers` ([#1257]), by [@dependabot]
- Updated `friendsofphp/php-cs-fixer` ([#1263]), by [@dependabot]

## [`6.50.0`][6.50.0]

For a full diff see [`6.49.0...6.50.0`][6.49.0...6.50.0].

### Changed

- Updated `friendsofphp/php-cs-fixer` ([#1249]), by [@dependabot]
- Enabled the `no_useless_printf` fixer ([#1252]), by [@localheinz]

### Fixed

- Updated `kubawerlos/php-cs-fixer-custom-fixers` ([#1250]), by [@dependabot]
- Disabled the `PhpCsFixerCustomFixers/phpdoc_tag_no_named_arguments` fixer ([#1251]), by [@localheinz]

## [`6.49.0`][6.49.0]

For a full diff see [`6.48.0...6.49.0`][6.48.0...6.49.0].

### Changed

- Updated `friendsofphp/php-cs-fixer` ([#1244]), by [@dependabot]
- Updated `kubawerlos/php-cs-fixer-custom-fixers` ([#1245]), by [@dependabot]

## [`6.48.0`][6.48.0]

For a full diff see [`6.47.0...6.48.0`][6.47.0...6.48.0].

### Changed

- Updated `friendsofphp/php-cs-fixer` ([#1240]), by [@dependabot]

### Fixed

- Updated `kubawerlos/php-cs-fixer-custom-fixers` ([#1241]), by [@dependabot]
- Stopped using deprecated `use_trait` token for for `tokens` option of `no_extra_blank_lines` fixer ([#1243]), by [@localheinz]

## [`6.47.0`][6.47.0]

For a full diff see [`6.46.0...6.47.0`][6.46.0...6.47.0].

### Changed

- Added `as`, `else`, and `elseif` to `constructs_preceded_by_a_single_space` option of `single_space_around_construct` fixer ([#1212]), by [@localheinz]
- Updated `kubawerlos/php-cs-fixer-custom-fixers` ([#1215]), by [@dependabot]
- Updated `kubawerlos/php-cs-fixer-custom-fixers` ([#1228]), by [@dependabot]
- Enabled and configured the `PhpCsFixerCustomFixers/phpdoc_tag_no_named_arguments` fixer ([#1232]), by [@localheinz]
- Enabled the `PhpCsFixerCustomFixers/typed_class_constant` fixer ([#1233]), by [@localheinz]
- Updated `friendsofphp/php-cs-fixer` ([#1235]), by [@dependabot]
- Updated `kubawerlos/php-cs-fixer-custom-fixers` ([#1235]), by [@localheinz]
- Configured the `multiline_promoted_properties` instead of the deprecated `PhpCsFixerCustomFixers/multiline_promoted_properties` fixer ([#1235]), by [@localheinz]
- Enabled and configured the `new_expression_parentheses` fixer ([#1236]), by [@localheinz]
- Enabled the `static_private_method` fixer ([#1237]), by [@localheinz]
- Configured more constructs for `constructs_followed_by_a_single_space` option of `single_space_around_construct` fixer ([#1238]), by [@localheinz]
- Configured more tokens for `tokens` option of `no_extra_blank_lines` fixer ([#1239]), by [@localheinz]

## [`6.46.0`][6.46.0]

For a full diff see [`6.45.0...6.46.0`][6.45.0...6.46.0].

### Changed

- Updated `kubawerlos/php-cs-fixer-custom-fixers` ([#1193]), by [@dependabot]
- Updated `friendsofphp/php-cs-fixer` ([#1199]), by [@dependabot]
- Enabled the `PhpCsFixerCustomFixers/php_unit_requires_constraint` fixer ([#1200]), by [@localheinz]

## [`6.45.0`][6.45.0]

For a full diff see [`6.44.1...6.45.0`][6.44.1...6.45.0].

### Changed

- Updated `friendsofphp/php-cs-fixer` ([#1187]), by [@dependabot]

## [`6.44.1`][6.44.1]

For a full diff see [`6.44.0...6.44.1`][6.44.0...6.44.1].

### Fixed

- Updated `friendsofphp/php-cs-fixer` ([#1183]), by [@dependabot]

## [`6.44.0`][6.44.0]

For a full diff see [`6.43.1...6.44.0`][6.43.1...6.44.0].

### Changed

- Updated `friendsofphp/php-cs-fixer` ([#1177]), by [@dependabot]
- Added `constant` to `elements` option of `type_declaration_spaces` fixer ([#1178]), by [@localheinz]
- Enabled and configured `php_unit_data_provider_method_order` fixer ([#1179]), by [@localheinz]

## [`6.43.1`][6.43.1]

For a full diff see [`6.43.0...6.43.1`][6.43.0...6.43.1].

### Fixed

- Updated `friendsofphp/php-cs-fixer` ([#1173]), by [@dependabot]

## [`6.43.0`][6.43.0]

For a full diff see [`6.42.3...6.43.0`][6.42.3...6.43.0].

### Changed

- Updated `kubawerlos/php-cs-fixer-custom-fixers` ([#1169]), by [@dependabot]
- Updated `friendsofphp/php-cs-fixer` ([#1170]), by [@dependabot]

## [`6.42.3`][6.42.3]

For a full diff see [`6.42.2...6.42.3`][6.42.2...6.42.3].

### Fixed

- Updated `friendsofphp/php-cs-fixer` ([#1165]), by [@dependabot]

## [`6.42.2`][6.42.2]

For a full diff see [`6.42.1...6.42.2`][6.42.1...6.42.2].

### Fixed

- Updated `friendsofphp/php-cs-fixer` ([#1164]), by [@dependabot]

## [`6.42.1`][6.42.1]

For a full diff see [`6.42.0...6.42.1`][6.42.0...6.42.1].

### Fixed

- Updated `friendsofphp/php-cs-fixer` ([#1156]), by [@dependabot]

## [`6.42.0`][6.42.0]

For a full diff see [`6.41.0...6.42.0`][6.41.0...6.42.0].

### Changed

- Updated `friendsofphp/php-cs-fixer` ([#1153]), by [@dependabot]
- Enabled `modernize_stripos` option of `modernize_strpos fixer` ([#1154]), by [@localheinz]

## [`6.41.0`][6.41.0]

For a full diff see [`6.40.0...6.41.0`][6.40.0...6.41.0].

### Changed

- Updated `friendsofphp/php-cs-fixer` ([#1150]), by [@dependabot]

## [`6.40.0`][6.40.0]

For a full diff see [`6.39.0...6.40.0`][6.39.0...6.40.0].

### Changed

- Updated `friendsofphp/php-cs-fixer` ([#1148]), by [@localheinz]

## [`6.39.0`][6.39.0]

For a full diff see [`6.38.0...6.39.0`][6.38.0...6.39.0].

### Changed

- Updated `friendsofphp/php-cs-fixer` ([#1141]), by [@localheinz]

## [`6.38.0`][6.38.0]

For a full diff see [`6.37.0...6.38.0`][6.37.0...6.38.0].

### Added

- Added support for PHP 8.4 ([#1139]), by [@localheinz]
- Added `Config\Ruleset\Php84` rule set ([#1140]), by [@localheinz]

## [`6.37.0`][6.37.0]

For a full diff see [`6.36.0...6.37.0`][6.36.0...6.37.0].

### Changed

- Allowed installation on PHP 8.4 ([#1109]), by [@localheinz]

## [`6.36.0`][6.36.0]

For a full diff see [`6.35.0...6.36.0`][6.35.0...6.36.0].

### Changed

- Updated `kubawerlos/php-cs-fixer-custom-fixers` ([#1095]), by [@dependabot]
- Updated `friendsofphp/php-cs-fixer` ([#1102]), by [@dependabot]
- Configured `trailing_comma_in_multiline` fixer to include `array_destructuring` in the `elements` option ([#1103]), by [@localheinz]

## [`6.35.0`][6.35.0]

For a full diff see [`6.34.0...6.35.0`][6.34.0...6.35.0].

### Changed

- Updated `friendsofphp/php-cs-fixer` ([#1093]), by [@dependabot]

## [`6.34.0`][6.34.0]

For a full diff see [`6.33.0...6.34.0`][6.33.0...6.34.0].

### Changed

- Updated `friendsofphp/php-cs-fixer` ([#1091]), by [@dependabot]

## [`6.33.0`][6.33.0]

For a full diff see [`6.32.0...6.33.0`][6.32.0...6.33.0].

### Changed

- Updated `friendsofphp/php-cs-fixer` ([#1089]), by [@dependabot]

## [`6.32.0`][6.32.0]

For a full diff see [`6.31.0...6.32.0`][6.31.0...6.32.0].

### Changed

- Updated `erickskrauch/php-cs-fixer-custom-fixers` ([#1084]), by [@dependabot]

## [`6.31.0`][6.31.0]

For a full diff see [`6.30.1...6.31.0`][6.30.1...6.31.0].

### Changed

- Updated `friendsofphp/php-cs-fixer` ([#1079]), by [@dependabot]

## [`6.30.1`][6.30.1]

For a full diff see [`6.30.0...6.30.1`][6.30.0...6.30.1].

### Fixed

- Updated `friendsofphp/php-cs-fixer` ([#1073]), by [@dependabot]

## [`6.30.0`][6.30.0]

For a full diff see [`6.29.0...6.30.0`][6.29.0...6.30.0].

### Changed

- Updated `friendsofphp/php-cs-fixer` ([#1072]), by [@dependabot]

## [`6.29.0`][6.29.0]

For a full diff see [`6.28.1...6.29.0`][6.28.1...6.29.0].

### Changed

- Updated `friendsofphp/php-cs-fixer` ([#1065]), by [@dependabot]
- Enabled parallel runner  ([#1066]), by [@localheinz]

## [`6.28.1`][6.28.1]

For a full diff see [`6.28.0...6.28.1`][6.28.0...6.28.1].

### Fixed

- Updated `friendsofphp/php-cs-fixer` ([#1062]), by [@dependabot]

## [`6.28.0`][6.28.0]

For a full diff see [`6.27.0...6.28.0`][6.27.0...6.28.0].

### Changed

- Updated `friendsofphp/php-cs-fixer` ([#1061]), by [@dependabot]

## [`6.27.0`][6.27.0]

For a full diff see [`6.26.0...6.27.0`][6.26.0...6.27.0].

### Changed

- Updated `friendsofphp/php-cs-fixer` ([#1058]), by [@dependabot]
- Enabled and configured the `ordered_attributes` fixer ([#1060]), by [@localheinz]

## [`6.26.0`][6.26.0]

For a full diff see [`6.25.1...6.26.0`][6.25.1...6.26.0].

### Changed

- Updated `friendsofphp/php-cs-fixer` ([#1051]), by [@dependabot]

## [`6.25.1`][6.25.1]

For a full diff see [`6.25.0...6.25.1`][6.25.0...6.25.1].

### Fixed

- Updated `friendsofphp/php-cs-fixer` ([#1039]), by [@dependabot]

## [`6.25.0`][6.25.0]

For a full diff see [`6.24.0...6.25.0`][6.24.0...6.25.0].

### Changed

- Updated `friendsofphp/php-cs-fixer` ([#1037]), by [@dependabot]

## [`6.24.0`][6.24.0]

For a full diff see [`6.23.0...6.24.0`][6.23.0...6.24.0].

### Changed

- Updated `kubawerlos/php-cs-fixer-custom-fixers` ([#1025]), by [@dependabot]
- Updated `friendsofphp/php-cs-fixer` ([#1026]), by [@dependabot]
- Enabled the `namespaces` option of `no_uneeded_braces` fixer ([#1036]), by [@localheinz]

## [`6.23.0`][6.23.0]

For a full diff see [`6.22.0...6.23.0`][6.22.0...6.23.0].

### Changed

- Updated `friendsofphp/php-cs-fixer` ([#1021]), by [@dependabot]
- Enabled the `phpdoc_array_type` instead of the `PhpCsFixerCustomFixers/phpdoc_array_style` fixer ([#1023]), by [@localheinz]

## [`6.22.0`][6.22.0]

For a full diff see [`6.21.0...6.22.0`][6.21.0...6.22.0].

### Changed

- Updated `kubawerlos/php-cs-fixer-custom-fixers` ([#1009]), by [@dependabot]
- Disabled the `fully_qualified_strict_types` fixer ([#1010]), by [@localheinz]
- Enabled and configured the `global_namespace_import` instead of the `PhpCsFixerCustomFixers/no_import_from_global_namespace` fixer ([#1011]), by [@localheinz]

## [`6.21.0`][6.21.0]

For a full diff see [`6.20.0...6.21.0`][6.20.0...6.21.0].

### Changed

- Updated `kubawerlos/php-cs-fixer-custom-fixers` ([#996]), by [@dependabot]
- Updated `friendsofphp/php-cs-fixer` ([#1005]), by [@dependabot]
- Enabled the `phpdoc_list_type` instead of the `PhpCsFixerCustomFixers/phpdoc_type_list` fixer ([#1006]), by [@localheinz]

### Fixed

- Updated `kubawerlos/php-cs-fixer-custom-fixers` ([#997]), by [@dependabot]

## [`6.20.0`][6.20.0]

For a full diff see [`6.19.0...6.20.0`][6.19.0...6.20.0].

### Changed

- Updated `erickskrauch/php-cs-fixer-custom-fixers` ([#984]), by [@dependabot]
- Updated `friendsofphp/php-cs-fixer` ([#993]), by [@dependabot]
- Enabled the `multiline_string_to_heredoc` fixer ([#994]), by [@localheinz]

## [`6.19.0`][6.19.0]

For a full diff see [`6.18.0...6.19.0`][6.18.0...6.19.0].

### Changed

- Enabled the `PhpCsFixerCustomFixers/multiline_comment_opening_closing_alone` fixer ([#974]), by [@localheinz]
- Enabled the `PhpCsFixerCustomFixers/multiline_promoted_properties` fixer ([#975]), by [@localheinz]
- Enabled the `PhpCsFixerCustomFixers/no_duplicated_array_key` fixer ([#976]), by [@localheinz]
- Enabled the `PhpCsFixerCustomFixers/no_duplicated_imports` fixer ([#977]), by [@localheinz]
- Enabled the `PhpCsFixerCustomFixers/no_import_from_global_namespace` fixer ([#978]), by [@localheinz]
- Enabled the `PhpCsFixerCustomFixers/phpdoc_types_comma_spaces` fixer ([#979]), by [@localheinz]

## [`6.18.0`][6.18.0]

For a full diff see [`6.17.0...6.18.0`][6.17.0...6.18.0].

### Changed

- Updated `kubawerlos/php-cs-fixer-custom-fixers` ([#970]), by [@dependabot]
- Updated `friendsofphp/php-cs-fixer` ([#972]), by [@dependabot]
- Enabled the `PhpCsFixerCustomFixers/phpdoc_type_list` fixer ([#973]), by [@localheinz]

## [`6.17.0`][6.17.0]

For a full diff see [`6.16.1...6.17.0`][6.16.1...6.17.0].

### Changed

- Updated `friendsofphp/php-cs-fixer` ([#969]), by [@dependabot]

## [`6.16.1`][6.16.1]

For a full diff see [`6.16.0...6.16.1`][6.16.0...6.16.1].

### Fixed

- Updated `friendsofphp/php-cs-fixer` ([#968]), by [@dependabot]

## [`6.16.0`][6.16.0]

For a full diff see [`6.15.0...6.16.0`][6.15.0...6.16.0].

### Changed

- Updated `friendsofphp/php-cs-fixer` ([#967]), by [@dependabot]

## [`6.15.0`][6.15.0]

For a full diff see [`6.14.0...6.15.0`][6.14.0...6.15.0].

### Changed

- Updated `friendsofphp/php-cs-fixer` ([#963]), by [@dependabot]

### Fixed

- Updated `kubawerlos/php-cs-fixer-custom-fixers` ([#962]), by [@dependabot]

## [`6.14.0`][6.14.0]

For a full diff see [`6.13.1...6.14.0`][6.13.1...6.14.0].

### Changed

- Updated `friendsofphp/php-cs-fixer` ([#956]), by [@localheinz]

## [`6.13.1`][6.13.1]

For a full diff see [`6.13.0...6.13.1`][6.13.0...6.13.1].

### Fixed

- Updated `friendsofphp/php-cs-fixer` ([#955]), by [@localheinz]

## [`6.13.0`][6.13.0]

For a full diff see [`6.12.0...6.13.0`][6.12.0...6.13.0].

### Added

- Added support for PHP 8.0 ([#951]), by [@localheinz]
- Added support for PHP 7.4 ([#952]), by [@localheinz]

## [`6.12.0`][6.12.0]

For a full diff see [`6.11.0...6.12.0`][6.11.0...6.12.0].

### Changed

- Updated `friendsofphp/php-cs-fixer` ([#942]), by [@dependabot]

## [`6.11.0`][6.11.0]

For a full diff see [`6.10.0...6.11.0`][6.10.0...6.11.0].

### Changed

- Updated `friendsofphp/php-cs-fixer` ([#930]), by [@dependabot]

## [`6.10.0`][6.10.0]

For a full diff see [`6.9.0...6.10.0`][6.9.0...6.10.0].

### Changed

- Updated `friendsofphp/php-cs-fixer` ([#928]), by [@dependabot]

## [`6.9.0`][6.9.0]

For a full diff see [`6.8.1...6.9.0`][6.8.1...6.9.0].

### Changed

- Configured `case` option of `elements` option of `class_attributes_separation` fixer ([#922]), by [@localheinz]
- Enabled `@all` instead of individual sets for `sets` option of `no_alias_functions` fixer ([#923]), by [@localheinz]
- Updated `friendsofphp/php-cs-fixer` ([#927]), by [@dependabot]

### Fixed

- Removed `get_called_class` and `get_class` options from `functions` option of `function_to_constant` fixer where the resulting code would be incompatible with the target PHP version ([#923]), by [@localheinz]

## [`6.8.1`][6.8.1]

For a full diff see [`6.8.0...6.8.1`][6.8.0...6.8.1].

### Fixed

- Updated `friendsofphp/php-cs-fixer` ([#918]), by [@dependabot]

## [`6.8.0`][6.8.0]

For a full diff see [`6.7.0...6.8.0`][6.7.0...6.8.0].

### Changed

- Updated `friendsofphp/php-cs-fixer` ([#917]), by [@dependabot]

## [`6.7.0`][6.7.0]

For a full diff see [`6.6.0...6.7.0`][6.6.0...6.7.0].

### Added

- Added `Config\Ruleset\Php83` rule set factory ([#914]), by [@localheinz]

### Changed

- Updated `friendsofphp/php-cs-fixer` ([#908]), by [@dependabot]
- Added support for PHP 8.3 ([#913]), by [@localheinz]

## [`6.6.0`][6.6.0]

For a full diff see [`6.5.0...6.6.0`][6.5.0...6.6.0].

### Changed

- Updated `friendsofphp/php-cs-fixer` ([#904]), by [@dependabot]

## [`6.5.0`][6.5.0]

For a full diff see [`6.4.0...6.5.0`][6.4.0...6.5.0].

### Changed

- Updated `friendsofphp/php-cs-fixer` ([#902]), by [@dependabot]
- Updated `friendsofphp/php-cs-fixer` ([#903]), by [@dependabot]

## [`6.4.0`][6.4.0]

For a full diff see [`6.3.0...6.4.0`][6.3.0...6.4.0].

### Changed

- Updated `friendsofphp/php-cs-fixer` ([#900]), by [@dependabot]
- Enabled and configured the `attribute_empty_parentheses` fixer ([#901]), by [@localheinz]

## [`6.3.0`][6.3.0]

For a full diff see [`6.2.0...6.3.0`][6.2.0...6.3.0].

### Changed

- Updated `friendsofphp/php-cs-fixer` ([#896]), by [@dependabot]
- Updated `friendsofphp/php-cs-fixer` ([#899]), by [@dependabot]

## [`6.2.0`][6.2.0]

For a full diff see [`6.1.0...6.2.0`][6.1.0...6.2.0].

### Changed

- Required `kubawerlos/php-cs-fixer-custom-fixers` and enabled the `PhpCsFixerCustomFixers/phpdoc_array_style` fixer ([#894]), by [@localheinz]

## [`6.1.0`][6.1.0]

For a full diff see [`6.0.0...6.1.0`][6.0.0...6.1.0].

### Changed

- Required `erickskrauch/php-cs-fixer-custom-fixers` and enabled the `ErickSkrauch/line_break_after_statements` fixer ([#889]), by [@localheinz]

## [`6.0.0`][6.0.0]

For a full diff see [`5.16.0...6.0.0`][5.16.0...6.0.0].

### Added

- Extracted `Config\Name` as a value object ([#870]), by [@localheinz]
- Extracted `Config\PhpVersion` as a value object ([#871]), by [@localheinz]
- Extracted `Config\Rules` as a value object ([#874]), by [@localheinz]
- Extracted `Config\Fixers` as a value object ([#883]), by [@localheinz]
- Added `Config\RuleSet::withRules()` to allow overriding `Config\Rules` ([#891]), by [@localheinz]
- Added `Config\RuleSet::withCustomFixers()` to allow registering additional `Config\Fixers` ([#893]), by [@localheinz]

### Changed

- Allow implementations of `Config\RuleSet` to declare and configure custom fixers ([#872]), by [@localheinz]
- Renamed `Config\RuleSet::targetPhpVersion()` to `Config\RuleSet::phpVersion()` ([#878]), by [@localheinz]
- Reduced visibility of constructors and extracted named constructors `Config\RuleSet\Php53::create()`, `Config\RuleSet\Php54::create()`, `Config\RuleSet\Php55::create()`, `Config\RuleSet\Php56::create()`, `Config\RuleSet\Php70::create()`, `Config\RuleSet\Php71::create()`, `Config\RuleSet\Php72::create()`, `Config\RuleSet\Php73::create()`, `Config\RuleSet\Php74::create()`, `Config\RuleSet\Php80::create()`,  `Config\RuleSet\Php81::create()`,  `Config\RuleSet\Php82::create()` ([#886]), by [@localheinz]
- Turned `Config\RuleSet` into a value object returned from named constructors `Config\RuleSet\Php53::create()`, `Config\RuleSet\Php54::create()`, `Config\RuleSet\Php55::create()`, `Config\RuleSet\Php56::create()`, `Config\RuleSet\Php70::create()`, `Config\RuleSet\Php71::create()`, `Config\RuleSet\Php72::create()`, `Config\RuleSet\Php73::create()`, `Config\RuleSet\Php74::create()`, `Config\RuleSet\Php80::create()`,  `Config\RuleSet\Php81::create()`,  `Config\RuleSet\Php82::create()` ([#888]), by [@localheinz]

### Fixed

- Fixed target PHP versions in `Config\Ruleset\Php53`, `Config\Ruleset\Php54`, `Config\Ruleset\Php55`, `Config\Ruleset\Php56`, and `Config\Ruleset\Php70` ([#864]), by [@localheinz]

### Removed

- Removed `$name` field from `Config\Ruleset\AbstractRuleSet` ([#865]), by [@localheinz]
- Removed `$targetPhpVersion` field and `targetPhpVersion()` method from `Config\Ruleset\AbstractRuleSet` ([#866]), by [@localheinz]
- Removed `name()` method from `Config\Ruleset\AbstractRuleSet` ([#867]), by [@localheinz]
- Removed `rules()` method from `Config\Ruleset\AbstractRuleSet` ([#868]), by [@localheinz]
- Removed `DOCTRINE_IGNORED_TAGS` constant from `Config\Ruleset\AbstractRuleSet` ([#875]), by [@localheinz]
- Removed constructor from `Config\Ruleset\AbstractRuleSet` ([#876]), by [@localheinz]
- Removed `Config\Ruleset\AbstractRuleSet` ([#877]), by [@localheinz]
- Removed `Config\RuleSet\ExplicitRuleSet` ([#885]), by [@localheinz]
- Removed optional `$header` parameter from `Config\RuleSet\Php53::create()`, `Config\RuleSet\Php54::create()`, `Config\RuleSet\Php55::create()`, `Config\RuleSet\Php56::create()`, `Config\RuleSet\Php70::create()`, `Config\RuleSet\Php71::create()`, `Config\RuleSet\Php72::create()`, `Config\RuleSet\Php73::create()`, `Config\RuleSet\Php74::create()`, `Config\RuleSet\Php80::create()`,  `Config\RuleSet\Php81::create()`,  `Config\RuleSet\Php82::create()` and added `Config\RuleSet\Php53::withHeader()`, `Config\RuleSet\Php54::withHeader()`, `Config\RuleSet\Php55::withHeader()`, `Config\RuleSet\Php56::withHeader()`, `Config\RuleSet\Php70::withHeader()`, `Config\RuleSet\Php71::withHeader()`, `Config\RuleSet\Php72::withHeader()`, `Config\RuleSet\Php73::withHeader()`, `Config\RuleSet\Php74::withHeader()`, `Config\RuleSet\Php80::withHeader()`,  `Config\RuleSet\Php81::withHeader()`,  `Config\RuleSet\Php82::withHeader()` mutators ([#887]), by [@localheinz]
- Removed optional `$overrideRules` parameter from `Config\Factory::fromRuleSet()` ([#892]), by [@localheinz]

## [`5.16.0`][5.16.0]

For a full diff see [`5.15.1...5.16.0`][5.15.1...5.16.0].

## Changed

- Updated `friendsofphp/php-cs-fixer` ([#880]), by [@dependabot]
- Enabled `long_to_shorthand_operator` fixer ([#881]), by [@localheinz]

## [`5.15.1`][5.15.1]

For a full diff see [`5.15.0...5.15.1`][5.15.0...5.15.1].

### Fixed

- Updated `friendsofphp/php-cs-fixer` ([#857]), by [@dependabot]

## [`5.15.0`][5.15.0]

For a full diff see [`5.14.2...5.15.0`][5.14.2...5.15.0].

### Changed

- Updated `friendsofphp/php-cs-fixer` ([#856]), by [@dependabot]

## [`5.14.2`][5.14.2]

For a full diff see [`5.14.1...5.14.2`][5.14.1...5.14.2].

### Changed

- Updated `friendsofphp/php-cs-fixer` ([#850]), by [@dependabot]

## [`5.14.1`][5.14.1]

For a full diff see [`5.14.0...5.14.1`][5.14.0...5.14.1].

### Changed

- Updated `friendsofphp/php-cs-fixer` ([#849]), by [@dependabot]

## [`5.14.0`][5.14.0]

For a full diff see [`5.13.0...5.14.0`][5.13.0...5.14.0].

### Changed

- Updated `friendsofphp/php-cs-fixer` ([#848]), by [@dependabot]

## [`5.13.0`][5.13.0]

For a full diff see [`5.12.0...5.13.0`][5.12.0...5.13.0].

### Changed

- Updated `friendsofphp/php-cs-fixer` ([#840]), by [@dependabot]
- Enabled the `return_to_yield_from` fixer ([#841]), by [@localheinz]

## [`5.12.0`][5.12.0]

For a full diff see [`5.11.1...5.12.0`][5.11.1...5.12.0].

### Changed

- Updated `friendsofphp/php-cs-fixer` ([#825]), by [@dependabot]
- Enabled the `php_unit_data_provider_return_type` fixer ([#826]), by [@localheinz]

## [`5.11.1`][5.11.1]

For a full diff see [`5.11.0...5.11.1`][5.11.0...5.11.1].

### Fixed

- Updated `friendsofphp/php-cs-fixer` ([#824]), by [@dependabot]

## [`5.11.0`][5.11.0]

For a full diff see [`5.10.0...5.11.0`][5.10.0...5.11.0].

### Changed

- Updated `friendsofphp/php-cs-fixer` ([#815]), by [@dependabot]
- Enabled and configured the `nullable_type_declaration` fixer ([#816]), by [@localheinz]
- Configured the `type_declaration_spaces` fixer to include `property` in the `elements` option ([#817]), by [@localheinz]

## [`5.10.0`][5.10.0]

For a full diff see [`5.9.2...5.10.0`][5.9.2...5.10.0].

### Changed

- Dropped support for PHP 8.0 ([#805]), by [@localheinz]
- Updated `friendsofphp/php-cs-fixer` ([#810]), by [@dependabot]

## [`5.9.2`][5.9.2]

For a full diff see [`5.9.1...5.9.2`][5.9.1...5.9.2].

### Fixed

- Updated `friendsofphp/php-cs-fixer` ([#804]), by [@dependabot]

## [`5.9.1`][5.9.1]

For a full diff see [`5.9.0...5.9.1`][5.9.0...5.9.1].

### Fixed

- Updated `friendsofphp/php-cs-fixer` ([#803]), by [@dependabot]

## [`5.9.0`][5.9.0]

For a full diff see [`5.8.0...5.9.0`][5.8.0...5.9.0].

### Changed

- Updated `friendsofphp/php-cs-fixer` ([#802]), by [@dependabot]

## [`5.8.0`][5.8.0]

For a full diff see [`5.7.0...5.8.0`][5.7.0...5.8.0].

### Changed

- Updated `friendsofphp/php-cs-fixer` ([#800]), by [@dependabot]

## [`5.7.0`][5.7.0]

For a full diff see [`5.6.0...5.7.0`][5.6.0...5.7.0].

### Changed

- Updated `friendsofphp/php-cs-fixer` ([#787]), by [@dependabot]
- Enabled and configured `ordered_types` fixer ([#788]), by [@localheinz]
- Enabled `phpdoc_param_order` fixer ([#789]), by [@localheinz]

## [`5.6.0`][5.6.0]

For a full diff see [`5.5.2...5.6.0`][5.5.2...5.6.0].

### Added

- Reverted removal of `Config\Ruleset\Php74` rule set ([#773]), by [@localheinz]
- Reverted removal of `Config\Ruleset\Php73` rule set ([#774]), by [@localheinz]
- Reverted removal of `Config\Ruleset\Php72` rule set ([#775]), by [@localheinz]
- Reverted removal of `Config\Ruleset\Php71` rule set ([#776]), by [@localheinz]
- Added `Config\Ruleset\Php70` rule set ([#777]), by [@localheinz]
- Added `Config\Ruleset\Php56` rule set ([#783]), by [@localheinz]
- Added `Config\Ruleset\Php55` rule set ([#784]), by [@localheinz]
- Added `Config\Ruleset\Php54` rule set ([#785]), by [@localheinz]
- Added `Config\Ruleset\Php53` rule set ([#786]), by [@localheinz]

## [`5.5.2`][5.5.2]

For a full diff see [`5.5.1...5.5.2`][5.5.1...5.5.2].

### Changed

- Disabled `php_unit_test_class_requires_covers` fixer ([#765]), by [@localheinz]

## [`5.5.1`][5.5.1]

For a full diff see [`5.5.0...5.5.1`][5.5.0...5.5.1].

### Changed

- Disabled `php_unit_internal_class` fixer ([#764]), by [@localheinz]

## [`5.5.0`][5.5.0]

For a full diff see [`5.4.0...5.5.0`][5.4.0...5.5.0].

### Changed

- Configured `phpdoc_separation` fixer to group `@deprecated` annotations into a separate group ([#751]), by [@localheinz]

## [`5.4.0`][5.4.0]

For a full diff see [`5.3.3...5.4.0`][5.3.3...5.4.0].

### Changed

- Updated `friendsofphp/php-cs-fixer` ([#746]), by [@dependabot]
- Enabled and configured the `single_space_around_construct` fixer as a replacement for the deprecated `single_space_after_construct` fixer ([#746]), by [@localheinz]
- Configured `constructs_contain_a_single_space` option of the `single_space_around_construct` fixer to enforce a single space in `yield from` constructs ([#747]), by [@localheinz]
- Configured `constructs_followed_by_a_single_space` option of the `single_space_around_construct` fixer to include additional constructs ([#748]), by [@localheinz]

### Fixed

- Stopped configuring the deprecated `braces` fixer ([#746]), by [@localheinz]
- Stopped configuring the deprecated `single_space_after_construct` fixer ([#746]), by [@localheinz]
- Configured the newly added `force` option of the `php_unit_data_provider_static` fixer ([#746]), by [@localheinz]

## [`5.3.3`][5.3.3]

For a full diff see [`5.3.2...5.3.3`][5.3.2...5.3.3].

### Changed

- Updated `friendsofphp/php-cs-fixer` ([#738]), by [@dependabot]

## [`5.3.2`][5.3.2]

For a full diff see [`5.3.1...5.3.2`][5.3.1...5.3.2].

### Changed

- Updated `friendsofphp/php-cs-fixer` ([#737]), by [@dependabot]

## [`5.3.1`][5.3.1]

For a full diff see [`5.3.0...5.3.1`][5.3.0...5.3.1].

### Changed

- Updated `friendsofphp/php-cs-fixer` ([#718]), by [@dependabot]

## [`5.3.0`][5.3.0]

For a full diff see [`5.2.0...5.3.0`][5.2.0...5.3.0].

### Changed

- Updated `friendsofphp/php-cs-fixer` ([#710]), by [@dependabot]
- Enabled `no_multiple_statements_per_line` fixer ([#711]), by [@localheinz]

## [`5.2.0`][5.2.0]

For a full diff see [`5.1.1...5.2.0`][5.1.1...5.2.0].

### Changed

- Configured the `phpdoc_order` fixer to order additional annotations ([#694]), by [@localheinz]

## [`5.1.1`][5.1.1]

For a full diff see [`5.1.0...5.1.1`][5.1.0...5.1.1].

### Fixed

- Updated `friendsofphp/php-cs-fixer` ([#693]), by [@dependabot]

## [`5.1.0`][5.1.0]

For a full diff see [`5.0.1...5.1.0`][5.0.1...5.1.0].

### Added

- Added `Config\Ruleset\Php82` rule set ([#690]), by [@localheinz]

## [`5.0.1`][5.0.1]

For a full diff see [`5.0.0...5.0.1`][5.0.0...5.0.1].

### Fixed

- Updated `friendsofphp/php-cs-fixer` ([#684]), by [@dependabot]

## [`5.0.0`][5.0.0]

For a full diff see [`4.11.0...5.0.0`][4.11.0...5.0.0].

### Changed

- Dropped support for PHP 7.4 ([#672]), by [@localheinz]

### Removed

- Removed `Php74` rule set ([#673]), by [@localheinz]

## [`4.11.0`][4.11.0]

For a full diff see [`4.10.0...4.11.0`][4.10.0...4.11.0].

### Changed

- Updated `friendsofphp/php-cs-fixer` ([#667]), by [@dependabot]

## [`4.10.0`][4.10.0]

For a full diff see [`4.9.0...4.10.0`][4.9.0...4.10.0].

### Changed

- Updated `friendsofphp/php-cs-fixer` ([#661]), by [@dependabot]
- Enabled and configured `no_useless_concat_operator` fixer ([#662]), by [@localheinz]

## [`4.9.0`][4.9.0]

For a full diff see [`4.8.0...4.9.0`][4.8.0...4.9.0].

### Changed

- Configured `no_trailing_comma_in_singleline` fixer to include `group_import`  ([#655]), by [@dependabot]

## [`4.8.0`][4.8.0]

For a full diff see [`4.7.0...4.8.0`][4.7.0...4.8.0].

### Changed

- Updated `friendsofphp/php-cs-fixer` ([#651]), by [@dependabot]

## [`4.7.0`][4.7.0]

For a full diff see [`4.6.0...4.7.0`][4.6.0...4.7.0].

### Changed

- Updated `friendsofphp/php-cs-fixer` ([#642]), by [@dependabot]
- Configured the `whitespace_after_comma_in_array` fixer to ensure a single space using the `ensure_single_space` option ([#645]), by [@localheinz]
- Configured the `no_alternative_syntax` fixer to ensure a single space using the `fix_non_monolithic_code` option ([#646]), by [@localheinz]

### Fixed

- Require all configurable rules to be explicitly configured when enabled and part of an `ExplicitRuleSet` ([#644]), by [@localheinz]

## [`4.6.0`][4.6.0]

For a full diff see [`4.5.3...4.6.0`][4.5.3...4.6.0].

### Changed

- Enabled `no_multiple_statements_per_line` fixer ([#637]), by [@localheinz]

### Fixed

- Updated `friendsofphp/php-cs-fixer` ([#636]), by [@dependabot]

## [`4.5.3`][4.5.3]

For a full diff see [`4.5.2...4.5.3`][4.5.2...4.5.3].

### Fixed

- Updated `friendsofphp/php-cs-fixer` ([#633]), by [@dependabot]

## [`4.5.2`][4.5.2]

For a full diff see [`4.5.1...4.5.2`][4.5.1...4.5.2].

### Fixed

- Updated `friendsofphp/php-cs-fixer` ([#632]), by [@dependabot]

## [`4.5.1`][4.5.1]

For a full diff see [`4.5.0...4.5.1`][4.5.0...4.5.1].

### Fixed

- Updated `friendsofphp/php-cs-fixer` ([#630]), by [@dependabot]

## [`4.5.0`][4.5.0]

For a full diff see [`4.4.0...4.5.0`][4.4.0...4.5.0].

### Changed

- Updated `friendsofphp/php-cs-fixer` ([#620]), by [@dependabot]
- Enabled `control_structure_braces` fixer ([#621]), by [@localheinz]
- Enabled and configured `curly_braces_position` fixer ([#622]), by [@localheinz]
- Enabled `no_useless_nullsafe_operator` fixer ([#623]), by [@localheinz]
- Enabled `statement_indentation` fixer ([#624]), by [@localheinz]
- Configured `no_unneeded_control_parentheses` fixer to include `negative_instanceof` and `others` in the `statements` option ([#625]), by [@localheinz]
- Configured `trailing_comma_in_multiline` fixer to include `match` in the `elements` option ([#626]), by [@localheinz]
- Configured `single_space_after_construct` fixer to include `type_colon` in the `constructs` option ([#627]), by [@localheinz]
- Configured `phpdoc_order_by_value` fixer to include `mixin` in the `annotations` option ([#628]), by [@localheinz]
- Configured `no_extra_blank_lines` fixer to include `attribute` in the `tokens` option ([#629]), by [@localheinz]

## [`4.4.0`][4.4.0]

For a full diff see [`4.3.0...4.4.0`][4.3.0...4.4.0].

### Changed

- Updated `friendsofphp/php-cs-fixer` ([#591]), by [@dependabot]
- Enabled `date_time_create_from_format_call` fixer ([#592]), by [@localheinz]
- Configured `types_spaces` fixer to enforce no spaces between exception types when catching multiple exceptions with one `catch` statement ([#593]), by [@localheinz]

## [`4.3.0`][4.3.0]

For a full diff see [`4.2.0...4.3.0`][4.2.0...4.3.0].

### Changed

- Configured `blank_line_before_statement` fixer to include additional statements ([#581]), by [@localheinz]
- Configured `no_unneeded_control_parentheses` fixer to include additional statements ([#583]), by [@localheinz]
- Configured `ordered_class_elements` fixer to order more elements ([#584]), by [@localheinz]
- Configured `phpdoc_align` fixer to align more tags ([#586]), by [@localheinz]
- Configured `single_class_element_per_statement` fixer to enforce single class element for `const` statements ([#587]), by [@localheinz]
- Configured `single_space_after_construct` fixer to enforce a single space after additional constructs ([#588]), by [@localheinz]

## [`4.2.0`][4.2.0]

For a full diff see [`4.1.0...4.2.0`][4.1.0...4.2.0].

### Changed

- Updated `friendsofphp/php-cs-fixer` ([#578]), by [@dependabot]
- Enabled `no_trailing_comma_in_singleline_function_call` fixer ([#579]), by [@localheinz]
- Enabled `single_line_comment_spacing` fixer ([#580]), by [@localheinz]

## [`4.1.0`][4.1.0]

For a full diff see [`4.0.0...4.1.0`][4.0.0...4.1.0].

### Changed

- Updated `friendsofphp/php-cs-fixer` ([#565]), by [@dependabot]
- Enabled `class_reference_name_casing` fixer ([#566]), by [@localheinz]
- Enabled `no_unneeded_import_alias` fixer ([#567]), by [@localheinz]

## [`4.0.0`][4.0.0]

For a full diff see [`3.4.0...4.0.0`][3.4.0...4.0.0].

### Changed

- Updated `friendsofphp/php-cs-fixer` ([#545]), by [@dependabot]
- Enabled `get_class_to_class_keyword` fixer ([#553]), by [@localheinz]

### Fixed

- Dropped support for PHP 7.3 ([#540]), by [@localheinz]

### Removed

- Removed `Php73` rule set ([#544]), by [@localheinz]

## [`3.4.0`][3.4.0]

For a full diff see [`3.3.0...3.4.0`][3.3.0...3.4.0].

### Changed

- Updated `friendsofphp/php-cs-fixer` ([#527]), by [@dependabot]

## [`3.3.0`][3.3.0]

For a full diff see [`3.2.0...3.3.0`][3.2.0...3.3.0].

### Added

- Added `Config\Ruleset\Php81` rule set ([#521]), by [@localheinz]

### Changed

- Updated `friendsofphp/php-cs-fixer` ([#510]), by [@dependabot]
- Updated `friendsofphp/php-cs-fixer` ([#513]), by [@dependabot]

## [`3.2.0`][3.2.0]

For a full diff see [`3.1.0...3.2.0`][3.1.0...3.2.0].

### Changed

- Updated `friendsofphp/php-cs-fixer` ([#495]), by [@dependabot]
- Enabled `assign_null_coalescing_to_coalesce_equal` fixer in `Php74` and `Php80` rule sets ([#497]), by [@localheinz]
- Enabled and configured `control_structure_continuation_position` fixer ([#498]), by [@localheinz]
- Enabled and configured `empty_loop_condition` fixer ([#499]), by [@localheinz]
- Enabled `integer_literal_case` fixer ([#500]), by [@localheinz]
- Enabled `modernize_strpos` fixer for `Php80` rule set ([#501]), by [@localheinz]
- Enabled `no_space_around_double_colon` fixer ([#502]), by [@localheinz]
- Enabled `string_length_to_empty` fixer ([#503]), by [@localheinz]

### Fixed

- Stopped using deprecated `use_trait` option for `no_extra_blank_lines` fixer ([#496]), by [@localheinz]

## [`3.1.0`][3.1.0]

For a full diff see [`3.0.2...3.1.0`][3.0.2...3.1.0].

### Changed

- Updated `friendsofphp/php-cs-fixer` ([#475]), by [@dependabot]
- Enabled `declare_parentheses` fixer ([#476]), by [@localheinz]
- Enabled and configured `empty_loop_body` fixer ([#477]), by [@localheinz]
- Enabled and configured `types_spaces` fixer ([#478]), by [@localheinz]
- Configured `class_attributes_separation` fixer to use newly added `only_if_meta` option for elements `const` and `property` ([#479]), by [@localheinz]
- Configured `class_attributes_separation` fixer to use `none` option for element `trait_import` ([#480]), by [@localheinz]
- Added `template` to `ignored_tags` configuration of `doctrine_*` fixers ([#481]), by [@localheinz]
- Configured `single_space_after_construct` fixer to enforce single space after additional constructs ([#483]), by [@localheinz]

## [`3.0.2`][3.0.2]

For a full diff see [`3.0.1...3.0.2`][3.0.1...3.0.2].

### Fixed

- Updated `friendsofphp/php-cs-fixer` ([#462]), by [@dependabot]

## [`3.0.1`][3.0.1]

For a full diff see [`3.0.0...3.0.1`][3.0.0...3.0.1].

### Fixed

- Fixed invalid configuration of `phpdoc_to_property_type` fixer in `Php74` and `Php80` rule sets ([#428]), by [@OskarStark]

## [`3.0.0`][3.0.0]

For a full diff see [`2.14.0...3.0.0`][2.14.0...3.0.0].

### Changed

- Updated `friendsofphp/php-cs-fixer` ([#420]), by [@localheinz]
- Configured `function_to_constant` fixer to include `get_called_class()` ([#421]), by [@localheinz]
- Configured `phpdoc_align` fixer to include `@method` and `@property` annotations ([#422]), by [@localheinz]
- Configured `phpdoc_scalar` fixer to include `callback` ([#424]), by [@localheinz]

### Fixed

- Dropped support for PHP 7.2 ([#407]), by [@localheinz]
- Removed `Php71` rule set ([#409]), by [@localheinz]
- Removed `Php72` rule set ([#410]), by [@localheinz]
- Removed `Laravel6` rule set ([#413]), by [@localheinz]
- Removed `Faker` rule set ([#415]), by [@localheinz]
- Removed `PhpUnit` rule set ([#416]), by [@localheinz]

## [`2.14.0`][2.14.0]

For a full diff see [`2.13.1...2.14.0`][2.13.1...2.14.0].

### Changed

- Updated `friendsofphp/php-cs-fixer` ([#400]), by [@dependabot]
- Configured `trailing_comma_in_multiline` fixer to add trailing commas for arguments in `Php73`, `Php74`, and `Php80` rule sets ([#403]), by [@localheinz]
- Configured `trailing_comma_in_multiline` fixer to add trailing commas for parameters in `Php80` rule set ([#404]), by [@localheinz]
- Enabled and configured `phpdoc_to_property_type` fixer in `Php74` and `Php80` rule sets ([#406]), by [@localheinz]

## [`2.13.1`][2.13.1]

For a full diff see [`2.13.0...2.13.1`][2.13.0...2.13.1].

### Fixed

- Stopped using deprecated configuration for `class_attributes_separation` fixer ([#354]), by [@localheinz]
- Updated `friendsofphp/php-cs-fixer` ([#392]), by [@dependabot]

## [`2.13.0`][2.13.0]

For a full diff see [`2.12.1...2.13.0`][2.12.1...2.13.0].

### Added

- Added `Config\RuleSet\Php80`, a rule set for PHP 8.0 ([#350]), by [@localheinz]
- Added `Config\RuleSet\Php72`, a rule set for PHP 7.2 ([#352]), by [@localheinz]

## [`2.12.1`][2.12.1]

For a full diff see [`2.12.0...2.12.1`][2.12.0...2.12.1].

### Fixed

- Updated `friendsofphp/php-cs-fixer` ([#348]), by [@dependabot]

## [`2.12.0`][2.12.0]

For a full diff see [`2.11.0...2.12.0`][2.11.0...2.12.0].

### Changed

- Configured `phpdoc_order_by_value` fixer to sort `@method`, `@property`, `@property-read`, and `@property-write` annotations in the `Php71`, `Php73`, `Php74` rule sets ([#344]), by [@localheinz]

### Fixed

- Updated `friendsofphp/php-cs-fixer` ([#343]), by [@dependabot]

## [`2.11.0`][2.11.0]

For a full diff see [`2.10.0...2.11.0`][2.10.0...2.11.0].

### Added

- Added `Config\RuleSet\Faker`, a rule set for `fakerphp/faker` ([#323]), by [@localheinz]

### Changed

- Updated `friendsofphp/php-cs-fixer` ([#337]), by [@dependabot]

## [`2.10.0`][2.10.0]

For a full diff see [`2.9.0...2.10.0`][2.9.0...2.10.0].

### Added

- Added `Config\RuleSet\ExplicitRuleSet` marker interface for rule-sets that should  be configured explicitly ([#311]), by [@localheinz]

### Changed

- Required only implementations of `Config\RuleSet\ExplicitRuleSet` not to configure any rules for rule sets ([#313]), by [@localheinz]
- Required implementations of `Config\RuleSet\ExplicitRuleSet` to configure non-deprecated rules that are configurable with an explicit configuration when enabled ([#314]), by [@localheinz]
- Required implementations of `Config\RuleSet\ExplicitRuleSet` to configure non-deprecated rules that are configurable with all non-deprecated configuration options when enabled ([#320]), by [@localheinz]
- Required only implementations of `Config\RuleSet\ExplicitRuleSet` to configure all non-deprecated rules ([#321]), by [@localheinz]

### Fixed

- Stopped configuring rules using deprecated configuration options ([#319]), by [@localheinz]

## [`2.9.0`][2.9.0]

For a full diff see [`2.8.0...2.9.0`][2.8.0...2.9.0].

### Changed

- Enabled and configured `php_unit_test_case_static_method_calls` fixer for `Config\RuleSet\PhpUnit` ([#301]), by [@localheinz]
- Configured `phpdoc_order_by_value` fixer to order `@throws` annotations ([#302]), by [@localheinz]
- Enabled `php_unit_set_up_tear_down_visibility` fixer for `Config\RuleSet\PhpUnit` ([#303]), by [@localheinz]
- Enabled `allow_single_line_anonymous_class_with_empty_body` option for `braces` fixer ([#306]), by [@localheinz]
- Configured `phpdoc_order_by_value` fixer to order `@throws` annotations for `Config\RuleSet\PhpUnit` ([#310]), by [@localheinz]

### Fixed

- Updated `friendsofphp/php-cs-fixer` ([#304]), by [@dependabot]
- Updated `friendsofphp/php-cs-fixer` ([#309]), by [@dependabot]

## [`2.8.0`][2.8.0]

For a full diff see [`2.7.0...2.8.0`][2.7.0...2.8.0].

### Added

- Added `Config\RuleSet\PhpUnit`, a rule set for `phpunit/phpunit` ([#300]), by [@localheinz]

## [`2.7.0`][2.7.0]

For a full diff see [`2.6.1...2.7.0`][2.6.1...2.7.0].

### Changed

- Enabled `array_push` fixer ([#279]), by [@localheinz]
- Enabled `clean_namespace` fixer ([#280]), by [@localheinz]
- Enabled `lambda_not_used_import` fixer ([#281]), by [@localheinz]
- Enabled `no_alias_language_construct_call` fixer ([#282]), by [@localheinz]
- Enabled `no_trailing_whitespace_in_string` fixer ([#283]), by [@localheinz]
- Enabled `no_useless_sprintf` fixer ([#284]), by [@localheinz]
- Enabled and configured `operator_linebreak` fixer ([#285]), by [@localheinz]
- Enabled and configured `phpdoc_inline_tag_normalizer` fixer ([#286]), by [@localheinz]
- Enabled and configured `phpdoc_tag_casing` fixer ([#287]), by [@localheinz]
- Enabled `regular_callable_call` fixer ([#288]), by [@localheinz]
- Enabled and configured `single_space_after_construct` fixer ([#289]), by [@localheinz]
- Enabled `switch_continue_to_break` fixer ([#290]), by [@localheinz]
- Enabled `ternary_to_elvis_operator` fixer ([#291]), by [@localheinz]

## [`2.6.1`][2.6.1]

For a full diff see [`2.6.0...2.6.1`][2.6.0...2.6.1].

### Fixed

- Updated `friendsofphp/php-cs-fixer` ([#276]), by [@localheinz]

## [`2.6.0`][2.6.0]

For a full diff see [`2.5.3...2.6.0`][2.5.3...2.6.0].

### Changed

- Updated `friendsofphp/php-cs-fixer` ([#255]), by [@localheinz]
- Configured `phpdoc_order_by_value` fixer to order `@dataProvider` annotations by value ([#257]), by [@localheinz]
- Configured `phpdoc_order_by_value` fixer to order `@uses` annotations by value ([#258]), by [@localheinz]
- Configured `phpdoc_order_by_value` fixer to order `@author` annotations by value ([#259]), by [@localheinz]
- Configured `phpdoc_order_by_value` fixer to order `@coversNothing` annotations by value ([#260]), by [@localheinz]
- Configured `phpdoc_order_by_value` fixer to order `@depends` annotations by value ([#261]), by [@localheinz]
- Configured `phpdoc_order_by_value` fixer to order `@group` annotations by value ([#262]), by [@localheinz]
- Configured `phpdoc_order_by_value` fixer to order `@internal` annotations by value ([#263]), by [@localheinz]
- Configured `phpdoc_order_by_value` fixer to order `@requires` annotations by value ([#264]), by [@localheinz]
- Allowed installation on PHP 8.0 ([#265]), by [@Nyholm]

## [`2.5.3`][2.5.3]

For a full diff see [`2.5.2...2.5.3`][2.5.2...2.5.3].

### Fixed

- Disabled `heredoc_indentaton` fixer ([#247]), by [@localheinz]

## [`2.5.2`][2.5.2]

For a full diff see [`2.5.1...2.5.2`][2.5.1...2.5.2].

### Fixed

- Enabled and configured proxied instead of deprecated fixers ([#241]), by [@localheinz]

## [`2.5.1`][2.5.1]

For a full diff see [`2.5.0...2.5.1`][2.5.0...2.5.1].

### Fixed

- Updated `friendsofphp/php-cs-fixer` ([#226]), by [@dependabot]

## [`2.5.0`][2.5.0]

For a full diff see [`2.4.0...2.5.0`][2.4.0...2.5.0].

### Changed

- Configured the `phpdoc_add_missing_param_annotation` fixer to add annotation for untyped parameters only ([#220]), by [@localheinz]

## [`2.4.0`][2.4.0]

For a full diff see [`2.3.0...2.4.0`][2.3.0...2.4.0].

### Changed

- Enabled `no_superfluous_phpdoc_tags` fixer ([#215]), by [@localheinz]

## [`2.3.0`][2.3.0]

For a full diff see [`2.2.2...2.3.0`][2.2.2...2.3.0].

### Added

- Added `Config\RuleSet\Php74` for use with PHP 7.4 ([#200]), by [@localheinz]

## [`2.2.2`][2.2.2]

For a full diff see [`2.2.1...2.2.2`][2.2.1...2.2.2].

### Changed

- Dropped support for PHP 7.1 ([#168]), by [@localheinz]

## [`2.2.1`][2.2.1]

For a full diff see [`2.2.0...2.2.1`][2.2.0...2.2.1].

### Fixed

- Updated `friendsofphp/php-cs-fixer` ([#135]), by [@dependabot]

## [`2.2.0`][2.2.0]

For a full diff see [`2.1.0...2.2.0`][2.1.0...2.2.0].

### Changed

- Configured `ordered_imports` fixer to group imports by kind ([#133]), by [@localheinz]

## [`2.1.0`][2.1.0]

For a full diff see [`2.0.0...2.1.0`][2.0.0...2.1.0].

### Changed

- Configured `php_unit_dedicate_assert` fixer to target `newest` versions of `phpunit/phpunit` ([#73]), by [@localheinz]

## [`2.0.0`][2.0.0]

For a full diff see [`1.1.3...2.0.0`][1.1.3...2.0.0].

### Removed

- Removed classes uses for construction of header, use [`ergebnis/license`](https://github.com/ergebnis/license) instead ([#50]), by [@localheinz]

## [`1.1.3`][1.1.3]

For a full diff see [`1.1.2...1.1.3`][1.1.2...1.1.3].

### Added

- Allowed construction of header ([#23]), by [@localheinz]

## [`1.1.2`][1.1.2]

For a full diff see [`1.1.1...1.1.2`][1.1.1...1.1.2].

### Fixed

- Brought back support for PHP 7.1 ([#17]), by [@localheinz]

## [`1.1.1`][1.1.1]

For a full diff see [`1.1.0...1.1.1`][1.1.0...1.1.1].

### Fixed

- Removed an inappropriate `replace` configuration from `composer.json` ([#14]), by [@localheinz]

## [`1.1.0`][1.1.0]

For a full diff see [`1.0.0...1.1.0`][1.0.0...1.1.0].

### Added

- Added `Config\RuleSet\Laravel6`, a rule set for Laravel 6 ([#3]), by [@linuxjuggler]

## [`1.0.0`][1.0.0]

For a full diff see [`d899e77...1.0.0`][d899e77...1.0.0].

[1.0.0]: https://github.com/ergebnis/php-cs-fixer-config/releases/tag/1.0.0
[1.1.0]: https://github.com/ergebnis/php-cs-fixer-config/releases/tag/1.1.0
[1.1.1]: https://github.com/ergebnis/php-cs-fixer-config/releases/tag/1.1.1
[1.1.2]: https://github.com/ergebnis/php-cs-fixer-config/releases/tag/1.1.2
[1.1.3]: https://github.com/ergebnis/php-cs-fixer-config/releases/tag/1.1.3
[2.0.0]: https://github.com/ergebnis/php-cs-fixer-config/releases/tag/2.0.0
[2.1.0]: https://github.com/ergebnis/php-cs-fixer-config/releases/tag/2.1.0
[2.2.0]: https://github.com/ergebnis/php-cs-fixer-config/releases/tag/2.2.0
[2.2.1]: https://github.com/ergebnis/php-cs-fixer-config/releases/tag/2.2.1
[2.2.2]: https://github.com/ergebnis/php-cs-fixer-config/releases/tag/2.2.2
[2.3.0]: https://github.com/ergebnis/php-cs-fixer-config/releases/tag/2.3.0
[2.4.0]: https://github.com/ergebnis/php-cs-fixer-config/releases/tag/2.4.0
[2.5.0]: https://github.com/ergebnis/php-cs-fixer-config/releases/tag/2.5.0
[2.5.1]: https://github.com/ergebnis/php-cs-fixer-config/releases/tag/2.5.1
[2.5.2]: https://github.com/ergebnis/php-cs-fixer-config/releases/tag/2.5.2
[2.5.3]: https://github.com/ergebnis/php-cs-fixer-config/releases/tag/2.5.3
[2.6.0]: https://github.com/ergebnis/php-cs-fixer-config/releases/tag/2.6.0
[2.6.1]: https://github.com/ergebnis/php-cs-fixer-config/releases/tag/2.6.1
[2.7.0]: https://github.com/ergebnis/php-cs-fixer-config/releases/tag/2.7.0
[2.8.0]: https://github.com/ergebnis/php-cs-fixer-config/releases/tag/2.8.0
[2.9.0]: https://github.com/ergebnis/php-cs-fixer-config/releases/tag/2.9.0
[2.10.0]: https://github.com/ergebnis/php-cs-fixer-config/releases/tag/2.10.0
[2.11.0]: https://github.com/ergebnis/php-cs-fixer-config/releases/tag/2.11.0
[2.12.0]: https://github.com/ergebnis/php-cs-fixer-config/releases/tag/2.12.0
[2.12.1]: https://github.com/ergebnis/php-cs-fixer-config/releases/tag/2.12.1
[2.13.0]: https://github.com/ergebnis/php-cs-fixer-config/releases/tag/2.13.0
[2.13.1]: https://github.com/ergebnis/php-cs-fixer-config/releases/tag/2.13.1
[2.14.0]: https://github.com/ergebnis/php-cs-fixer-config/releases/tag/2.14.0
[3.0.0]: https://github.com/ergebnis/php-cs-fixer-config/releases/tag/3.0.0
[3.0.1]: https://github.com/ergebnis/php-cs-fixer-config/releases/tag/3.0.1
[3.0.2]: https://github.com/ergebnis/php-cs-fixer-config/releases/tag/3.0.2
[3.1.0]: https://github.com/ergebnis/php-cs-fixer-config/releases/tag/3.1.0
[3.2.0]: https://github.com/ergebnis/php-cs-fixer-config/releases/tag/3.2.0
[3.3.0]: https://github.com/ergebnis/php-cs-fixer-config/releases/tag/3.3.0
[3.4.0]: https://github.com/ergebnis/php-cs-fixer-config/releases/tag/3.4.0
[4.0.0]: https://github.com/ergebnis/php-cs-fixer-config/releases/tag/4.0.0
[4.1.0]: https://github.com/ergebnis/php-cs-fixer-config/releases/tag/4.1.0
[4.2.0]: https://github.com/ergebnis/php-cs-fixer-config/releases/tag/4.2.0
[4.3.0]: https://github.com/ergebnis/php-cs-fixer-config/releases/tag/4.3.0
[4.4.0]: https://github.com/ergebnis/php-cs-fixer-config/releases/tag/4.4.0
[4.5.0]: https://github.com/ergebnis/php-cs-fixer-config/releases/tag/4.5.0
[4.5.1]: https://github.com/ergebnis/php-cs-fixer-config/releases/tag/4.5.1
[4.5.2]: https://github.com/ergebnis/php-cs-fixer-config/releases/tag/4.5.2
[4.5.3]: https://github.com/ergebnis/php-cs-fixer-config/releases/tag/4.5.3
[4.6.0]: https://github.com/ergebnis/php-cs-fixer-config/releases/tag/4.6.0
[4.7.0]: https://github.com/ergebnis/php-cs-fixer-config/releases/tag/4.7.0
[4.8.0]: https://github.com/ergebnis/php-cs-fixer-config/releases/tag/4.8.0
[4.9.0]: https://github.com/ergebnis/php-cs-fixer-config/releases/tag/4.9.0
[4.10.0]: https://github.com/ergebnis/php-cs-fixer-config/releases/tag/4.10.0
[4.11.0]: https://github.com/ergebnis/php-cs-fixer-config/releases/tag/4.11.0
[5.0.0]: https://github.com/ergebnis/php-cs-fixer-config/releases/tag/5.0.0
[5.0.1]: https://github.com/ergebnis/php-cs-fixer-config/releases/tag/5.0.1
[5.1.0]: https://github.com/ergebnis/php-cs-fixer-config/releases/tag/5.1.0
[5.1.1]: https://github.com/ergebnis/php-cs-fixer-config/releases/tag/5.1.1
[5.2.0]: https://github.com/ergebnis/php-cs-fixer-config/releases/tag/5.2.0
[5.3.0]: https://github.com/ergebnis/php-cs-fixer-config/releases/tag/5.3.0
[5.3.1]: https://github.com/ergebnis/php-cs-fixer-config/releases/tag/5.3.1
[5.3.2]: https://github.com/ergebnis/php-cs-fixer-config/releases/tag/5.3.2
[5.3.3]: https://github.com/ergebnis/php-cs-fixer-config/releases/tag/5.3.3
[5.4.0]: https://github.com/ergebnis/php-cs-fixer-config/releases/tag/5.4.0
[5.5.0]: https://github.com/ergebnis/php-cs-fixer-config/releases/tag/5.5.0
[5.5.1]: https://github.com/ergebnis/php-cs-fixer-config/releases/tag/5.5.1
[5.5.2]: https://github.com/ergebnis/php-cs-fixer-config/releases/tag/5.5.2
[5.6.0]: https://github.com/ergebnis/php-cs-fixer-config/releases/tag/5.6.0
[5.7.0]: https://github.com/ergebnis/php-cs-fixer-config/releases/tag/5.7.0
[5.8.0]: https://github.com/ergebnis/php-cs-fixer-config/releases/tag/5.8.0
[5.9.0]: https://github.com/ergebnis/php-cs-fixer-config/releases/tag/5.9.0
[5.9.1]: https://github.com/ergebnis/php-cs-fixer-config/releases/tag/5.9.1
[5.9.2]: https://github.com/ergebnis/php-cs-fixer-config/releases/tag/5.9.2
[5.10.0]: https://github.com/ergebnis/php-cs-fixer-config/releases/tag/5.10.0
[5.11.0]: https://github.com/ergebnis/php-cs-fixer-config/releases/tag/5.11.0
[5.11.1]: https://github.com/ergebnis/php-cs-fixer-config/releases/tag/5.11.1
[5.12.0]: https://github.com/ergebnis/php-cs-fixer-config/releases/tag/5.12.0
[5.13.0]: https://github.com/ergebnis/php-cs-fixer-config/releases/tag/5.13.0
[5.14.0]: https://github.com/ergebnis/php-cs-fixer-config/releases/tag/5.14.0
[5.14.1]: https://github.com/ergebnis/php-cs-fixer-config/releases/tag/5.14.1
[5.14.2]: https://github.com/ergebnis/php-cs-fixer-config/releases/tag/5.14.2
[5.15.0]: https://github.com/ergebnis/php-cs-fixer-config/releases/tag/5.15.0
[5.15.1]: https://github.com/ergebnis/php-cs-fixer-config/releases/tag/5.15.1
[5.16.0]: https://github.com/ergebnis/php-cs-fixer-config/releases/tag/5.16.0
[6.0.0]: https://github.com/ergebnis/php-cs-fixer-config/releases/tag/6.0.0
[6.1.0]: https://github.com/ergebnis/php-cs-fixer-config/releases/tag/6.1.0
[6.2.0]: https://github.com/ergebnis/php-cs-fixer-config/releases/tag/6.2.0
[6.3.0]: https://github.com/ergebnis/php-cs-fixer-config/releases/tag/6.3.0
[6.4.0]: https://github.com/ergebnis/php-cs-fixer-config/releases/tag/6.4.0
[6.5.0]: https://github.com/ergebnis/php-cs-fixer-config/releases/tag/6.5.0
[6.6.0]: https://github.com/ergebnis/php-cs-fixer-config/releases/tag/6.6.0
[6.7.0]: https://github.com/ergebnis/php-cs-fixer-config/releases/tag/6.7.0
[6.8.0]: https://github.com/ergebnis/php-cs-fixer-config/releases/tag/6.8.0
[6.8.1]: https://github.com/ergebnis/php-cs-fixer-config/releases/tag/6.8.1
[6.9.0]: https://github.com/ergebnis/php-cs-fixer-config/releases/tag/6.9.0
[6.10.0]: https://github.com/ergebnis/php-cs-fixer-config/releases/tag/6.10.0
[6.11.0]: https://github.com/ergebnis/php-cs-fixer-config/releases/tag/6.11.0
[6.12.0]: https://github.com/ergebnis/php-cs-fixer-config/releases/tag/6.12.0
[6.13.0]: https://github.com/ergebnis/php-cs-fixer-config/releases/tag/6.13.0
[6.13.1]: https://github.com/ergebnis/php-cs-fixer-config/releases/tag/6.13.1
[6.14.0]: https://github.com/ergebnis/php-cs-fixer-config/releases/tag/6.14.0
[6.15.0]: https://github.com/ergebnis/php-cs-fixer-config/releases/tag/6.15.0
[6.16.0]: https://github.com/ergebnis/php-cs-fixer-config/releases/tag/6.16.0
[6.16.1]: https://github.com/ergebnis/php-cs-fixer-config/releases/tag/6.16.1
[6.17.0]: https://github.com/ergebnis/php-cs-fixer-config/releases/tag/6.17.0
[6.18.0]: https://github.com/ergebnis/php-cs-fixer-config/releases/tag/6.18.0
[6.19.0]: https://github.com/ergebnis/php-cs-fixer-config/releases/tag/6.19.0
[6.20.0]: https://github.com/ergebnis/php-cs-fixer-config/releases/tag/6.20.0
[6.21.0]: https://github.com/ergebnis/php-cs-fixer-config/releases/tag/6.21.0
[6.22.0]: https://github.com/ergebnis/php-cs-fixer-config/releases/tag/6.22.0
[6.23.0]: https://github.com/ergebnis/php-cs-fixer-config/releases/tag/6.23.0
[6.24.0]: https://github.com/ergebnis/php-cs-fixer-config/releases/tag/6.24.0
[6.25.0]: https://github.com/ergebnis/php-cs-fixer-config/releases/tag/6.25.0
[6.25.1]: https://github.com/ergebnis/php-cs-fixer-config/releases/tag/6.25.1
[6.26.0]: https://github.com/ergebnis/php-cs-fixer-config/releases/tag/6.26.0
[6.27.0]: https://github.com/ergebnis/php-cs-fixer-config/releases/tag/6.27.0
[6.28.0]: https://github.com/ergebnis/php-cs-fixer-config/releases/tag/6.28.0
[6.28.1]: https://github.com/ergebnis/php-cs-fixer-config/releases/tag/6.28.1
[6.29.0]: https://github.com/ergebnis/php-cs-fixer-config/releases/tag/6.29.0
[6.30.0]: https://github.com/ergebnis/php-cs-fixer-config/releases/tag/6.30.0
[6.30.1]: https://github.com/ergebnis/php-cs-fixer-config/releases/tag/6.30.1
[6.31.0]: https://github.com/ergebnis/php-cs-fixer-config/releases/tag/6.31.0
[6.32.0]: https://github.com/ergebnis/php-cs-fixer-config/releases/tag/6.32.0
[6.33.0]: https://github.com/ergebnis/php-cs-fixer-config/releases/tag/6.33.0
[6.34.0]: https://github.com/ergebnis/php-cs-fixer-config/releases/tag/6.34.0
[6.35.0]: https://github.com/ergebnis/php-cs-fixer-config/releases/tag/6.35.0
[6.36.0]: https://github.com/ergebnis/php-cs-fixer-config/releases/tag/6.36.0
[6.37.0]: https://github.com/ergebnis/php-cs-fixer-config/releases/tag/6.37.0
[6.38.0]: https://github.com/ergebnis/php-cs-fixer-config/releases/tag/6.38.0
[6.39.0]: https://github.com/ergebnis/php-cs-fixer-config/releases/tag/6.39.0
[6.40.0]: https://github.com/ergebnis/php-cs-fixer-config/releases/tag/6.40.0
[6.41.0]: https://github.com/ergebnis/php-cs-fixer-config/releases/tag/6.41.0
[6.42.0]: https://github.com/ergebnis/php-cs-fixer-config/releases/tag/6.42.0
[6.42.1]: https://github.com/ergebnis/php-cs-fixer-config/releases/tag/6.42.1
[6.42.2]: https://github.com/ergebnis/php-cs-fixer-config/releases/tag/6.42.2
[6.42.3]: https://github.com/ergebnis/php-cs-fixer-config/releases/tag/6.42.3
[6.43.0]: https://github.com/ergebnis/php-cs-fixer-config/releases/tag/6.43.0
[6.43.1]: https://github.com/ergebnis/php-cs-fixer-config/releases/tag/6.43.1
[6.44.0]: https://github.com/ergebnis/php-cs-fixer-config/releases/tag/6.44.0
[6.44.1]: https://github.com/ergebnis/php-cs-fixer-config/releases/tag/6.44.1
[6.45.0]: https://github.com/ergebnis/php-cs-fixer-config/releases/tag/6.45.0
[6.46.0]: https://github.com/ergebnis/php-cs-fixer-config/releases/tag/6.46.0
[6.47.0]: https://github.com/ergebnis/php-cs-fixer-config/releases/tag/6.47.0
[6.48.0]: https://github.com/ergebnis/php-cs-fixer-config/releases/tag/6.48.0
[6.49.0]: https://github.com/ergebnis/php-cs-fixer-config/releases/tag/6.49.0
[6.50.0]: https://github.com/ergebnis/php-cs-fixer-config/releases/tag/6.50.0
[6.51.0]: https://github.com/ergebnis/php-cs-fixer-config/releases/tag/6.51.0
[6.52.0]: https://github.com/ergebnis/php-cs-fixer-config/releases/tag/6.52.0
[6.53.0]: https://github.com/ergebnis/php-cs-fixer-config/releases/tag/6.53.0
[6.54.0]: https://github.com/ergebnis/php-cs-fixer-config/releases/tag/6.54.0
[6.55.0]: https://github.com/ergebnis/php-cs-fixer-config/releases/tag/6.55.0
[6.56.0]: https://github.com/ergebnis/php-cs-fixer-config/releases/tag/6.56.0
[6.56.1]: https://github.com/ergebnis/php-cs-fixer-config/releases/tag/6.56.1
[6.57.0]: https://github.com/ergebnis/php-cs-fixer-config/releases/tag/6.57.0
[6.57.1]: https://github.com/ergebnis/php-cs-fixer-config/releases/tag/6.57.1
[6.58.0]: https://github.com/ergebnis/php-cs-fixer-config/releases/tag/6.58.0
[6.58.1]: https://github.com/ergebnis/php-cs-fixer-config/releases/tag/6.58.1
[6.58.2]: https://github.com/ergebnis/php-cs-fixer-config/releases/tag/6.58.2
[6.59.0]: https://github.com/ergebnis/php-cs-fixer-config/releases/tag/6.59.0
[6.60.0]: https://github.com/ergebnis/php-cs-fixer-config/releases/tag/6.60.0
[6.60.1]: https://github.com/ergebnis/php-cs-fixer-config/releases/tag/6.60.1
[6.60.2]: https://github.com/ergebnis/php-cs-fixer-config/releases/tag/6.60.2
[6.61.0]: https://github.com/ergebnis/php-cs-fixer-config/releases/tag/6.61.0
[6.61.1]: https://github.com/ergebnis/php-cs-fixer-config/releases/tag/6.61.1
[6.62.0]: https://github.com/ergebnis/php-cs-fixer-config/releases/tag/6.62.0
[6.62.1]: https://github.com/ergebnis/php-cs-fixer-config/releases/tag/6.62.1
[6.62.2]: https://github.com/ergebnis/php-cs-fixer-config/releases/tag/6.62.2
[6.62.3]: https://github.com/ergebnis/php-cs-fixer-config/releases/tag/6.62.3
[6.63.0]: https://github.com/ergebnis/php-cs-fixer-config/releases/tag/6.63.0
[6.63.1]: https://github.com/ergebnis/php-cs-fixer-config/releases/tag/6.63.1
[6.63.2]: https://github.com/ergebnis/php-cs-fixer-config/releases/tag/6.63.2
[6.63.3]: https://github.com/ergebnis/php-cs-fixer-config/releases/tag/6.63.3

[d899e77...1.0.0]: https://github.com/ergebnis/php-cs-fixer-config/compare/d899e77...1.0.0
[1.0.0...1.1.0]: https://github.com/ergebnis/php-cs-fixer-config/compare/1.0.0...1.1.0
[1.1.0...1.1.1]: https://github.com/ergebnis/php-cs-fixer-config/compare/1.1.0...1.1.1
[1.1.1...1.1.2]: https://github.com/ergebnis/php-cs-fixer-config/compare/1.1.1...1.1.2
[1.1.2...1.1.3]: https://github.com/ergebnis/php-cs-fixer-config/compare/1.1.2...1.1.3
[1.1.3...2.0.0]: https://github.com/ergebnis/php-cs-fixer-config/compare/1.1.3...2.0.0
[2.0.0...2.1.0]: https://github.com/ergebnis/php-cs-fixer-config/compare/2.0.0...2.1.0
[2.1.0...2.2.0]: https://github.com/ergebnis/php-cs-fixer-config/compare/2.1.0...2.2.0
[2.2.0...2.2.1]: https://github.com/ergebnis/php-cs-fixer-config/compare/2.2.0...2.2.1
[2.2.1...2.2.2]: https://github.com/ergebnis/php-cs-fixer-config/compare/2.2.1...2.2.2
[2.2.2...2.3.0]: https://github.com/ergebnis/php-cs-fixer-config/compare/2.2.2...2.3.0
[2.3.0...2.4.0]: https://github.com/ergebnis/php-cs-fixer-config/compare/2.3.0...2.4.0
[2.4.0...2.5.0]: https://github.com/ergebnis/php-cs-fixer-config/compare/2.4.0...2.5.0
[2.5.0...2.5.1]: https://github.com/ergebnis/php-cs-fixer-config/compare/2.5.0...2.5.1
[2.5.1...2.5.2]: https://github.com/ergebnis/php-cs-fixer-config/compare/2.5.1...2.5.2
[2.5.2...2.5.3]: https://github.com/ergebnis/php-cs-fixer-config/compare/2.5.2...2.5.3
[2.5.3...2.6.0]: https://github.com/ergebnis/php-cs-fixer-config/compare/2.5.3...2.6.0
[2.6.0...2.6.1]: https://github.com/ergebnis/php-cs-fixer-config/compare/2.6.0...2.6.1
[2.6.1...2.7.0]: https://github.com/ergebnis/php-cs-fixer-config/compare/2.6.1...2.7.0
[2.7.0...2.8.0]: https://github.com/ergebnis/php-cs-fixer-config/compare/2.7.0...2.8.0
[2.8.0...2.9.0]: https://github.com/ergebnis/php-cs-fixer-config/compare/2.8.0...2.9.0
[2.9.0...2.10.0]: https://github.com/ergebnis/php-cs-fixer-config/compare/2.9.0...2.10.0
[2.10.0...2.11.0]: https://github.com/ergebnis/php-cs-fixer-config/compare/2.10.0...2.11.0
[2.11.0...2.12.0]: https://github.com/ergebnis/php-cs-fixer-config/compare/2.11.0...2.12.0
[2.12.0...2.12.1]: https://github.com/ergebnis/php-cs-fixer-config/compare/2.12.0...2.12.1
[2.12.1...2.13.0]: https://github.com/ergebnis/php-cs-fixer-config/compare/2.12.1...2.13.0
[2.13.0...2.13.1]: https://github.com/ergebnis/php-cs-fixer-config/compare/2.13.0...2.13.1
[2.13.1...2.14.0]: https://github.com/ergebnis/php-cs-fixer-config/compare/2.13.1...2.14.0
[2.14.0...3.0.0]: https://github.com/ergebnis/php-cs-fixer-config/compare/2.14.0...3.0.0
[3.0.0...3.0.1]: https://github.com/ergebnis/php-cs-fixer-config/compare/3.0.0...3.0.1
[3.0.1...3.0.2]: https://github.com/ergebnis/php-cs-fixer-config/compare/3.0.1...3.0.2
[3.0.2...3.1.0]: https://github.com/ergebnis/php-cs-fixer-config/compare/3.0.2...3.1.0
[3.1.0...3.2.0]: https://github.com/ergebnis/php-cs-fixer-config/compare/3.1.0...3.2.0
[3.2.0...3.3.0]: https://github.com/ergebnis/php-cs-fixer-config/compare/3.2.0...3.3.0
[3.3.0...3.4.0]: https://github.com/ergebnis/php-cs-fixer-config/compare/3.3.0...3.4.0
[3.4.0...4.0.0]: https://github.com/ergebnis/php-cs-fixer-config/compare/3.4.0...4.0.0
[4.0.0...4.1.0]: https://github.com/ergebnis/php-cs-fixer-config/compare/4.0.0...4.1.0
[4.1.0...4.2.0]: https://github.com/ergebnis/php-cs-fixer-config/compare/4.1.0...4.2.0
[4.2.0...4.3.0]: https://github.com/ergebnis/php-cs-fixer-config/compare/4.2.0...4.3.0
[4.3.0...4.4.0]: https://github.com/ergebnis/php-cs-fixer-config/compare/4.3.0...4.4.0
[4.4.0...4.5.0]: https://github.com/ergebnis/php-cs-fixer-config/compare/4.4.0...4.5.0
[4.5.0...4.5.1]: https://github.com/ergebnis/php-cs-fixer-config/compare/4.5.0...4.5.1
[4.5.1...4.5.2]: https://github.com/ergebnis/php-cs-fixer-config/compare/4.5.1...4.5.2
[4.5.2...4.5.3]: https://github.com/ergebnis/php-cs-fixer-config/compare/4.5.2...4.5.3
[4.5.3...4.6.0]: https://github.com/ergebnis/php-cs-fixer-config/compare/4.5.3...4.6.0
[4.6.0...4.7.0]: https://github.com/ergebnis/php-cs-fixer-config/compare/4.6.0...4.7.0
[4.7.0...4.8.0]: https://github.com/ergebnis/php-cs-fixer-config/compare/4.7.0...4.8.0
[4.8.0...4.9.0]: https://github.com/ergebnis/php-cs-fixer-config/compare/4.8.0...4.9.0
[4.9.0...4.10.0]: https://github.com/ergebnis/php-cs-fixer-config/compare/4.9.0...4.10.0
[4.10.0...4.11.0]: https://github.com/ergebnis/php-cs-fixer-config/compare/4.10.0...4.11.0
[4.11.0...5.0.0]: https://github.com/ergebnis/php-cs-fixer-config/compare/4.11.0...5.0.0
[5.0.0...5.0.1]: https://github.com/ergebnis/php-cs-fixer-config/compare/5.0.0...5.0.1
[5.0.1...5.1.0]: https://github.com/ergebnis/php-cs-fixer-config/compare/5.0.1...5.1.0
[5.1.0...5.1.1]: https://github.com/ergebnis/php-cs-fixer-config/compare/5.1.0...5.1.1
[5.1.1...5.2.0]: https://github.com/ergebnis/php-cs-fixer-config/compare/5.1.1...5.2.0
[5.2.0...5.3.0]: https://github.com/ergebnis/php-cs-fixer-config/compare/5.2.0...5.3.0
[5.3.0...5.3.1]: https://github.com/ergebnis/php-cs-fixer-config/compare/5.3.0...5.3.1
[5.3.1...5.3.2]: https://github.com/ergebnis/php-cs-fixer-config/compare/5.3.1...5.3.2
[5.3.2...5.3.3]: https://github.com/ergebnis/php-cs-fixer-config/compare/5.3.2...5.3.3
[5.3.3...5.4.0]: https://github.com/ergebnis/php-cs-fixer-config/compare/5.3.3...5.4.0
[5.4.0...5.5.0]: https://github.com/ergebnis/php-cs-fixer-config/compare/5.4.0...5.5.0
[5.5.0...5.5.1]: https://github.com/ergebnis/php-cs-fixer-config/compare/5.5.0...5.5.1
[5.5.1...5.5.2]: https://github.com/ergebnis/php-cs-fixer-config/compare/5.5.1...5.5.2
[5.5.2...5.6.0]: https://github.com/ergebnis/php-cs-fixer-config/compare/5.5.2...5.6.0
[5.6.0...5.7.0]: https://github.com/ergebnis/php-cs-fixer-config/compare/5.6.0...5.7.0
[5.7.0...5.8.0]: https://github.com/ergebnis/php-cs-fixer-config/compare/5.7.0...5.8.0
[5.8.0...5.9.0]: https://github.com/ergebnis/php-cs-fixer-config/compare/5.8.0...5.9.0
[5.9.0...5.9.1]: https://github.com/ergebnis/php-cs-fixer-config/compare/5.9.0...5.9.1
[5.9.1...5.9.2]: https://github.com/ergebnis/php-cs-fixer-config/compare/5.9.1...5.9.2
[5.9.2...5.10.0]: https://github.com/ergebnis/php-cs-fixer-config/compare/5.9.2...5.10.0
[5.10.0...5.11.0]: https://github.com/ergebnis/php-cs-fixer-config/compare/5.10.0...5.11.0
[5.11.0...5.11.1]: https://github.com/ergebnis/php-cs-fixer-config/compare/5.11.0...5.11.1
[5.11.1...5.12.0]: https://github.com/ergebnis/php-cs-fixer-config/compare/5.11.1...5.12.0
[5.12.0...5.13.0]: https://github.com/ergebnis/php-cs-fixer-config/compare/5.12.0...5.13.0
[5.13.0...5.14.0]: https://github.com/ergebnis/php-cs-fixer-config/compare/5.13.0...5.14.0
[5.14.0...5.14.1]: https://github.com/ergebnis/php-cs-fixer-config/compare/5.14.0...5.14.1
[5.14.1...5.14.2]: https://github.com/ergebnis/php-cs-fixer-config/compare/5.14.1...5.14.2
[5.14.2...5.15.0]: https://github.com/ergebnis/php-cs-fixer-config/compare/5.14.2...5.15.0
[5.15.0...5.15.1]: https://github.com/ergebnis/php-cs-fixer-config/compare/5.15.0...5.15.1
[5.15.1...5.16.0]: https://github.com/ergebnis/php-cs-fixer-config/compare/5.15.1...5.16.0
[5.16.0...6.0.0]: https://github.com/ergebnis/php-cs-fixer-config/compare/5.16.0...6.0.0
[6.0.0...6.1.0]: https://github.com/ergebnis/php-cs-fixer-config/compare/6.0.0...6.1.0
[6.1.0...6.2.0]: https://github.com/ergebnis/php-cs-fixer-config/compare/6.1.0...6.2.0
[6.2.0...6.3.0]: https://github.com/ergebnis/php-cs-fixer-config/compare/6.2.0...6.3.0
[6.3.0...6.4.0]: https://github.com/ergebnis/php-cs-fixer-config/compare/6.3.0...6.4.0
[6.4.0...6.5.0]: https://github.com/ergebnis/php-cs-fixer-config/compare/6.4.0...6.5.0
[6.5.0...6.6.0]: https://github.com/ergebnis/php-cs-fixer-config/compare/6.5.0...6.6.0
[6.6.0...6.7.0]: https://github.com/ergebnis/php-cs-fixer-config/compare/6.6.0...6.7.0
[6.7.0...6.8.0]: https://github.com/ergebnis/php-cs-fixer-config/compare/6.7.0...6.8.0
[6.8.0...6.8.1]: https://github.com/ergebnis/php-cs-fixer-config/compare/6.8.0...6.8.1
[6.8.1...6.9.0]: https://github.com/ergebnis/php-cs-fixer-config/compare/6.8.1...6.9.0
[6.9.0...6.10.0]: https://github.com/ergebnis/php-cs-fixer-config/compare/6.9.0...6.10.0
[6.10.0...6.11.0]: https://github.com/ergebnis/php-cs-fixer-config/compare/6.10.0...6.11.0
[6.11.0...6.12.0]: https://github.com/ergebnis/php-cs-fixer-config/compare/6.11.0...6.12.0
[6.12.0...6.13.0]: https://github.com/ergebnis/php-cs-fixer-config/compare/6.12.0...6.13.0
[6.13.0...6.13.1]: https://github.com/ergebnis/php-cs-fixer-config/compare/6.13.0...6.13.1
[6.13.1...6.14.0]: https://github.com/ergebnis/php-cs-fixer-config/compare/6.13.1...6.14.0
[6.14.0...6.15.0]: https://github.com/ergebnis/php-cs-fixer-config/compare/6.14.0...6.15.0
[6.15.0...6.16.0]: https://github.com/ergebnis/php-cs-fixer-config/compare/6.15.0...6.16.0
[6.16.0...6.16.1]: https://github.com/ergebnis/php-cs-fixer-config/compare/6.16.0...6.16.1
[6.16.1...6.17.0]: https://github.com/ergebnis/php-cs-fixer-config/compare/6.16.1...6.17.0
[6.17.0...6.18.0]: https://github.com/ergebnis/php-cs-fixer-config/compare/6.17.0...6.18.0
[6.18.0...6.19.0]: https://github.com/ergebnis/php-cs-fixer-config/compare/6.18.0...6.19.0
[6.19.0...6.20.0]: https://github.com/ergebnis/php-cs-fixer-config/compare/6.19.0...6.20.0
[6.20.0...6.21.0]: https://github.com/ergebnis/php-cs-fixer-config/compare/6.20.0...6.21.0
[6.21.0...6.22.0]: https://github.com/ergebnis/php-cs-fixer-config/compare/6.21.0...6.22.0
[6.22.0...6.23.0]: https://github.com/ergebnis/php-cs-fixer-config/compare/6.22.0...6.23.0
[6.23.0...6.24.0]: https://github.com/ergebnis/php-cs-fixer-config/compare/6.23.0...6.24.0
[6.24.0...6.25.0]: https://github.com/ergebnis/php-cs-fixer-config/compare/6.24.0...6.25.0
[6.25.0...6.25.1]: https://github.com/ergebnis/php-cs-fixer-config/compare/6.25.0...6.25.1
[6.25.1...6.26.0]: https://github.com/ergebnis/php-cs-fixer-config/compare/6.25.1...6.26.0
[6.26.0...6.27.0]: https://github.com/ergebnis/php-cs-fixer-config/compare/6.26.0...6.27.0
[6.27.0...6.28.0]: https://github.com/ergebnis/php-cs-fixer-config/compare/6.27.0...6.28.0
[6.28.0...6.28.1]: https://github.com/ergebnis/php-cs-fixer-config/compare/6.28.0...6.28.1
[6.28.1...6.29.0]: https://github.com/ergebnis/php-cs-fixer-config/compare/6.28.1...6.29.0
[6.29.0...6.30.0]: https://github.com/ergebnis/php-cs-fixer-config/compare/6.29.0...6.30.0
[6.30.0...6.30.1]: https://github.com/ergebnis/php-cs-fixer-config/compare/6.30.0...6.30.1
[6.30.1...6.31.0]: https://github.com/ergebnis/php-cs-fixer-config/compare/6.30.1...6.31.0
[6.31.0...6.32.0]: https://github.com/ergebnis/php-cs-fixer-config/compare/6.31.0...6.32.0
[6.32.0...6.33.0]: https://github.com/ergebnis/php-cs-fixer-config/compare/6.32.0...6.33.0
[6.33.0...6.34.0]: https://github.com/ergebnis/php-cs-fixer-config/compare/6.33.0...6.34.0
[6.34.0...6.35.0]: https://github.com/ergebnis/php-cs-fixer-config/compare/6.34.0...6.35.0
[6.35.0...6.36.0]: https://github.com/ergebnis/php-cs-fixer-config/compare/6.35.0...6.36.0
[6.36.0...6.37.0]: https://github.com/ergebnis/php-cs-fixer-config/compare/6.36.0...6.37.0
[6.37.0...6.38.0]: https://github.com/ergebnis/php-cs-fixer-config/compare/6.37.0...6.38.0
[6.38.0...6.39.0]: https://github.com/ergebnis/php-cs-fixer-config/compare/6.38.0...6.39.0
[6.39.0...6.40.0]: https://github.com/ergebnis/php-cs-fixer-config/compare/6.39.0...6.40.0
[6.40.0...6.41.0]: https://github.com/ergebnis/php-cs-fixer-config/compare/6.40.0...6.41.0
[6.41.0...6.42.0]: https://github.com/ergebnis/php-cs-fixer-config/compare/6.41.0...6.42.0
[6.42.0...6.42.1]: https://github.com/ergebnis/php-cs-fixer-config/compare/6.42.0...6.42.1
[6.42.1...6.42.2]: https://github.com/ergebnis/php-cs-fixer-config/compare/6.42.1...6.42.2
[6.42.2...6.42.3]: https://github.com/ergebnis/php-cs-fixer-config/compare/6.42.2...6.42.3
[6.42.3...6.43.0]: https://github.com/ergebnis/php-cs-fixer-config/compare/6.42.3...6.43.0
[6.43.0...6.43.1]: https://github.com/ergebnis/php-cs-fixer-config/compare/6.43.0...6.43.1
[6.43.1...6.44.0]: https://github.com/ergebnis/php-cs-fixer-config/compare/6.43.1...6.44.0
[6.44.0...6.44.1]: https://github.com/ergebnis/php-cs-fixer-config/compare/6.44.0...6.44.1
[6.44.1...6.45.0]: https://github.com/ergebnis/php-cs-fixer-config/compare/6.44.1...6.45.0
[6.45.0...6.46.0]: https://github.com/ergebnis/php-cs-fixer-config/compare/6.45.0...6.46.0
[6.46.0...6.47.0]: https://github.com/ergebnis/php-cs-fixer-config/compare/6.46.0...6.47.0
[6.47.0...6.48.0]: https://github.com/ergebnis/php-cs-fixer-config/compare/6.47.0...6.48.0
[6.48.0...6.49.0]: https://github.com/ergebnis/php-cs-fixer-config/compare/6.48.0...6.49.0
[6.49.0...6.50.0]: https://github.com/ergebnis/php-cs-fixer-config/compare/6.49.0...6.50.0
[6.50.0...6.51.0]: https://github.com/ergebnis/php-cs-fixer-config/compare/6.50.0...6.51.0
[6.51.0...6.52.0]: https://github.com/ergebnis/php-cs-fixer-config/compare/6.51.0...6.52.0
[6.52.0...6.53.0]: https://github.com/ergebnis/php-cs-fixer-config/compare/6.52.0...6.53.0
[6.53.0...6.54.0]: https://github.com/ergebnis/php-cs-fixer-config/compare/6.53.0...6.54.0
[6.54.0...6.55.0]: https://github.com/ergebnis/php-cs-fixer-config/compare/6.54.0...6.55.0
[6.55.0...6.56.0]: https://github.com/ergebnis/php-cs-fixer-config/compare/6.55.0...6.56.0
[6.56.0...6.56.1]: https://github.com/ergebnis/php-cs-fixer-config/compare/6.56.0...6.56.1
[6.56.1...6.57.0]: https://github.com/ergebnis/php-cs-fixer-config/compare/6.56.1...6.57.0
[6.57.0...6.57.1]: https://github.com/ergebnis/php-cs-fixer-config/compare/6.57.0...6.57.1
[6.57.1...6.58.0]: https://github.com/ergebnis/php-cs-fixer-config/compare/6.57.1...6.58.0
[6.58.0...6.58.1]: https://github.com/ergebnis/php-cs-fixer-config/compare/6.58.0...6.58.1
[6.58.1...6.58.2]: https://github.com/ergebnis/php-cs-fixer-config/compare/6.58.1...6.58.2
[6.58.2...6.59.0]: https://github.com/ergebnis/php-cs-fixer-config/compare/6.58.2...6.59.0
[6.59.0...6.60.0]: https://github.com/ergebnis/php-cs-fixer-config/compare/6.59.0...6.60.0
[6.60.0...6.60.1]: https://github.com/ergebnis/php-cs-fixer-config/compare/6.60.0...6.60.1
[6.60.1...6.60.2]: https://github.com/ergebnis/php-cs-fixer-config/compare/6.60.1...6.60.2
[6.60.2...6.61.0]: https://github.com/ergebnis/php-cs-fixer-config/compare/6.60.2...6.61.0
[6.61.0...6.61.1]: https://github.com/ergebnis/php-cs-fixer-config/compare/6.61.0...6.61.1
[6.61.1...6.62.0]: https://github.com/ergebnis/php-cs-fixer-config/compare/6.61.1...6.62.0
[6.62.0...6.62.1]: https://github.com/ergebnis/php-cs-fixer-config/compare/6.62.0...6.62.1
[6.62.1...6.62.2]: https://github.com/ergebnis/php-cs-fixer-config/compare/6.62.1...6.62.2
[6.62.2...6.62.3]: https://github.com/ergebnis/php-cs-fixer-config/compare/6.62.2...6.62.3
[6.62.3...6.63.0]: https://github.com/ergebnis/php-cs-fixer-config/compare/6.62.3...6.63.0
[6.63.0...6.63.1]: https://github.com/ergebnis/php-cs-fixer-config/compare/6.63.0...6.63.1
[6.63.1...6.63.2]: https://github.com/ergebnis/php-cs-fixer-config/compare/6.63.1...6.63.2
[6.63.2...6.63.3]: https://github.com/ergebnis/php-cs-fixer-config/compare/6.63.2...6.63.3
[6.63.3...6.64.0]: https://github.com/ergebnis/php-cs-fixer-config/compare/6.63.3...6.64.0
[6.64.0]: https://github.com/ergebnis/php-cs-fixer-config/releases/tag/6.64.0
[6.64.1]: https://github.com/ergebnis/php-cs-fixer-config/releases/tag/6.64.1
[6.64.0...6.64.1]: https://github.com/ergebnis/php-cs-fixer-config/compare/6.64.0...6.64.1
[6.64.2]: https://github.com/ergebnis/php-cs-fixer-config/releases/tag/6.64.2
[6.64.3]: https://github.com/ergebnis/php-cs-fixer-config/releases/tag/6.64.3
[6.65.0]: https://github.com/ergebnis/php-cs-fixer-config/releases/tag/6.65.0
[6.64.1...6.64.2]: https://github.com/ergebnis/php-cs-fixer-config/compare/6.64.1...6.64.2
[6.64.2...6.64.3]: https://github.com/ergebnis/php-cs-fixer-config/compare/6.64.2...6.64.3
[6.64.3...6.65.0]: https://github.com/ergebnis/php-cs-fixer-config/compare/6.64.3...6.65.0
[6.65.0...6.66.0]: https://github.com/ergebnis/php-cs-fixer-config/compare/6.65.0...6.66.0
[6.66.0]: https://github.com/ergebnis/php-cs-fixer-config/releases/tag/6.66.0
[6.66.0...6.67.0]: https://github.com/ergebnis/php-cs-fixer-config/compare/6.66.0...6.67.0
[6.67.0]: https://github.com/ergebnis/php-cs-fixer-config/releases/tag/6.67.0
[6.67.0...6.68.0]: https://github.com/ergebnis/php-cs-fixer-config/compare/6.67.0...6.68.0
[6.68.0]: https://github.com/ergebnis/php-cs-fixer-config/releases/tag/6.68.0
[6.68.0...6.69.0]: https://github.com/ergebnis/php-cs-fixer-config/compare/6.68.0...6.69.0
[6.69.0]: https://github.com/ergebnis/php-cs-fixer-config/releases/tag/6.69.0
[6.69.0...6.69.1]: https://github.com/ergebnis/php-cs-fixer-config/compare/6.69.0...6.69.1
[6.69.1]: https://github.com/ergebnis/php-cs-fixer-config/releases/tag/6.69.1
[6.69.1...7.0.0]: https://github.com/ergebnis/php-cs-fixer-config/compare/6.69.1...7.0.0
[7.0.0]: https://github.com/ergebnis/php-cs-fixer-config/releases/tag/7.0.0
[7.0.0...7.0.1]: https://github.com/ergebnis/php-cs-fixer-config/compare/7.0.0...7.0.1
[7.0.1]: https://github.com/ergebnis/php-cs-fixer-config/releases/tag/7.0.1
[7.0.1...7.0.2]: https://github.com/ergebnis/php-cs-fixer-config/compare/7.0.1...7.0.2
[7.0.2]: https://github.com/ergebnis/php-cs-fixer-config/releases/tag/7.0.2
[7.0.2...main]: https://github.com/ergebnis/php-cs-fixer-config/compare/7.0.2...main

[#3]: https://github.com/ergebnis/php-cs-fixer-config/pull/3
[#14]: https://github.com/ergebnis/php-cs-fixer-config/pull/14
[#17]: https://github.com/ergebnis/php-cs-fixer-config/pull/17
[#23]: https://github.com/ergebnis/php-cs-fixer-config/pull/23
[#50]: https://github.com/ergebnis/php-cs-fixer-config/pull/50
[#73]: https://github.com/ergebnis/php-cs-fixer-config/pull/73
[#133]: https://github.com/ergebnis/php-cs-fixer-config/pull/133
[#135]: https://github.com/ergebnis/php-cs-fixer-config/pull/135
[#168]: https://github.com/ergebnis/php-cs-fixer-config/pull/168
[#200]: https://github.com/ergebnis/php-cs-fixer-config/pull/200
[#215]: https://github.com/ergebnis/php-cs-fixer-config/pull/215
[#220]: https://github.com/ergebnis/php-cs-fixer-config/pull/220
[#226]: https://github.com/ergebnis/php-cs-fixer-config/pull/226
[#241]: https://github.com/ergebnis/php-cs-fixer-config/pull/241
[#247]: https://github.com/ergebnis/php-cs-fixer-config/pull/247
[#255]: https://github.com/ergebnis/php-cs-fixer-config/pull/255
[#257]: https://github.com/ergebnis/php-cs-fixer-config/pull/257
[#258]: https://github.com/ergebnis/php-cs-fixer-config/pull/258
[#259]: https://github.com/ergebnis/php-cs-fixer-config/pull/259
[#260]: https://github.com/ergebnis/php-cs-fixer-config/pull/260
[#261]: https://github.com/ergebnis/php-cs-fixer-config/pull/261
[#262]: https://github.com/ergebnis/php-cs-fixer-config/pull/262
[#263]: https://github.com/ergebnis/php-cs-fixer-config/pull/263
[#264]: https://github.com/ergebnis/php-cs-fixer-config/pull/264
[#265]: https://github.com/ergebnis/php-cs-fixer-config/pull/265
[#276]: https://github.com/ergebnis/php-cs-fixer-config/pull/276
[#279]: https://github.com/ergebnis/php-cs-fixer-config/pull/279
[#280]: https://github.com/ergebnis/php-cs-fixer-config/pull/280
[#281]: https://github.com/ergebnis/php-cs-fixer-config/pull/281
[#282]: https://github.com/ergebnis/php-cs-fixer-config/pull/282
[#283]: https://github.com/ergebnis/php-cs-fixer-config/pull/283
[#284]: https://github.com/ergebnis/php-cs-fixer-config/pull/284
[#285]: https://github.com/ergebnis/php-cs-fixer-config/pull/285
[#286]: https://github.com/ergebnis/php-cs-fixer-config/pull/286
[#287]: https://github.com/ergebnis/php-cs-fixer-config/pull/287
[#288]: https://github.com/ergebnis/php-cs-fixer-config/pull/288
[#289]: https://github.com/ergebnis/php-cs-fixer-config/pull/289
[#290]: https://github.com/ergebnis/php-cs-fixer-config/pull/290
[#291]: https://github.com/ergebnis/php-cs-fixer-config/pull/291
[#300]: https://github.com/ergebnis/php-cs-fixer-config/pull/300
[#301]: https://github.com/ergebnis/php-cs-fixer-config/pull/301
[#302]: https://github.com/ergebnis/php-cs-fixer-config/pull/302
[#303]: https://github.com/ergebnis/php-cs-fixer-config/pull/303
[#304]: https://github.com/ergebnis/php-cs-fixer-config/pull/304
[#306]: https://github.com/ergebnis/php-cs-fixer-config/pull/306
[#309]: https://github.com/ergebnis/php-cs-fixer-config/pull/309
[#310]: https://github.com/ergebnis/php-cs-fixer-config/pull/310
[#311]: https://github.com/ergebnis/php-cs-fixer-config/pull/311
[#313]: https://github.com/ergebnis/php-cs-fixer-config/pull/313
[#314]: https://github.com/ergebnis/php-cs-fixer-config/pull/314
[#319]: https://github.com/ergebnis/php-cs-fixer-config/pull/319
[#320]: https://github.com/ergebnis/php-cs-fixer-config/pull/320
[#321]: https://github.com/ergebnis/php-cs-fixer-config/pull/321
[#323]: https://github.com/ergebnis/php-cs-fixer-config/pull/323
[#337]: https://github.com/ergebnis/php-cs-fixer-config/pull/337
[#343]: https://github.com/ergebnis/php-cs-fixer-config/pull/343
[#344]: https://github.com/ergebnis/php-cs-fixer-config/pull/344
[#348]: https://github.com/ergebnis/php-cs-fixer-config/pull/348
[#350]: https://github.com/ergebnis/php-cs-fixer-config/pull/350
[#352]: https://github.com/ergebnis/php-cs-fixer-config/pull/352
[#354]: https://github.com/ergebnis/php-cs-fixer-config/pull/354
[#392]: https://github.com/ergebnis/php-cs-fixer-config/pull/392
[#400]: https://github.com/ergebnis/php-cs-fixer-config/pull/400
[#403]: https://github.com/ergebnis/php-cs-fixer-config/pull/403
[#404]: https://github.com/ergebnis/php-cs-fixer-config/pull/404
[#406]: https://github.com/ergebnis/php-cs-fixer-config/pull/406
[#407]: https://github.com/ergebnis/php-cs-fixer-config/pull/407
[#409]: https://github.com/ergebnis/php-cs-fixer-config/pull/409
[#410]: https://github.com/ergebnis/php-cs-fixer-config/pull/410
[#413]: https://github.com/ergebnis/php-cs-fixer-config/pull/413
[#415]: https://github.com/ergebnis/php-cs-fixer-config/pull/415
[#416]: https://github.com/ergebnis/php-cs-fixer-config/pull/416
[#420]: https://github.com/ergebnis/php-cs-fixer-config/pull/420
[#421]: https://github.com/ergebnis/php-cs-fixer-config/pull/421
[#422]: https://github.com/ergebnis/php-cs-fixer-config/pull/422
[#424]: https://github.com/ergebnis/php-cs-fixer-config/pull/424
[#428]: https://github.com/ergebnis/php-cs-fixer-config/pull/428
[#462]: https://github.com/ergebnis/php-cs-fixer-config/pull/462
[#475]: https://github.com/ergebnis/php-cs-fixer-config/pull/475
[#476]: https://github.com/ergebnis/php-cs-fixer-config/pull/476
[#477]: https://github.com/ergebnis/php-cs-fixer-config/pull/477
[#478]: https://github.com/ergebnis/php-cs-fixer-config/pull/478
[#479]: https://github.com/ergebnis/php-cs-fixer-config/pull/479
[#480]: https://github.com/ergebnis/php-cs-fixer-config/pull/480
[#481]: https://github.com/ergebnis/php-cs-fixer-config/pull/481
[#483]: https://github.com/ergebnis/php-cs-fixer-config/pull/483
[#495]: https://github.com/ergebnis/php-cs-fixer-config/pull/495
[#496]: https://github.com/ergebnis/php-cs-fixer-config/pull/496
[#497]: https://github.com/ergebnis/php-cs-fixer-config/pull/497
[#498]: https://github.com/ergebnis/php-cs-fixer-config/pull/498
[#499]: https://github.com/ergebnis/php-cs-fixer-config/pull/499
[#500]: https://github.com/ergebnis/php-cs-fixer-config/pull/500
[#501]: https://github.com/ergebnis/php-cs-fixer-config/pull/501
[#502]: https://github.com/ergebnis/php-cs-fixer-config/pull/502
[#503]: https://github.com/ergebnis/php-cs-fixer-config/pull/503
[#510]: https://github.com/ergebnis/php-cs-fixer-config/pull/510
[#513]: https://github.com/ergebnis/php-cs-fixer-config/pull/513
[#521]: https://github.com/ergebnis/php-cs-fixer-config/pull/521
[#527]: https://github.com/ergebnis/php-cs-fixer-config/pull/527
[#540]: https://github.com/ergebnis/php-cs-fixer-config/pull/540
[#544]: https://github.com/ergebnis/php-cs-fixer-config/pull/544
[#545]: https://github.com/ergebnis/php-cs-fixer-config/pull/545
[#553]: https://github.com/ergebnis/php-cs-fixer-config/pull/553
[#565]: https://github.com/ergebnis/php-cs-fixer-config/pull/565
[#566]: https://github.com/ergebnis/php-cs-fixer-config/pull/566
[#567]: https://github.com/ergebnis/php-cs-fixer-config/pull/567
[#578]: https://github.com/ergebnis/php-cs-fixer-config/pull/578
[#579]: https://github.com/ergebnis/php-cs-fixer-config/pull/579
[#580]: https://github.com/ergebnis/php-cs-fixer-config/pull/580
[#581]: https://github.com/ergebnis/php-cs-fixer-config/pull/581
[#583]: https://github.com/ergebnis/php-cs-fixer-config/pull/583
[#584]: https://github.com/ergebnis/php-cs-fixer-config/pull/584
[#586]: https://github.com/ergebnis/php-cs-fixer-config/pull/586
[#587]: https://github.com/ergebnis/php-cs-fixer-config/pull/587
[#588]: https://github.com/ergebnis/php-cs-fixer-config/pull/588
[#591]: https://github.com/ergebnis/php-cs-fixer-config/pull/591
[#592]: https://github.com/ergebnis/php-cs-fixer-config/pull/592
[#593]: https://github.com/ergebnis/php-cs-fixer-config/pull/593
[#620]: https://github.com/ergebnis/php-cs-fixer-config/pull/620
[#621]: https://github.com/ergebnis/php-cs-fixer-config/pull/621
[#622]: https://github.com/ergebnis/php-cs-fixer-config/pull/622
[#623]: https://github.com/ergebnis/php-cs-fixer-config/pull/623
[#624]: https://github.com/ergebnis/php-cs-fixer-config/pull/624
[#625]: https://github.com/ergebnis/php-cs-fixer-config/pull/625
[#626]: https://github.com/ergebnis/php-cs-fixer-config/pull/626
[#627]: https://github.com/ergebnis/php-cs-fixer-config/pull/627
[#628]: https://github.com/ergebnis/php-cs-fixer-config/pull/628
[#629]: https://github.com/ergebnis/php-cs-fixer-config/pull/629
[#630]: https://github.com/ergebnis/php-cs-fixer-config/pull/630
[#632]: https://github.com/ergebnis/php-cs-fixer-config/pull/632
[#633]: https://github.com/ergebnis/php-cs-fixer-config/pull/633
[#636]: https://github.com/ergebnis/php-cs-fixer-config/pull/636
[#637]: https://github.com/ergebnis/php-cs-fixer-config/pull/637
[#642]: https://github.com/ergebnis/php-cs-fixer-config/pull/642
[#644]: https://github.com/ergebnis/php-cs-fixer-config/pull/644
[#645]: https://github.com/ergebnis/php-cs-fixer-config/pull/645
[#646]: https://github.com/ergebnis/php-cs-fixer-config/pull/646
[#651]: https://github.com/ergebnis/php-cs-fixer-config/pull/651
[#655]: https://github.com/ergebnis/php-cs-fixer-config/pull/655
[#661]: https://github.com/ergebnis/php-cs-fixer-config/pull/661
[#662]: https://github.com/ergebnis/php-cs-fixer-config/pull/662
[#667]: https://github.com/ergebnis/php-cs-fixer-config/pull/667
[#672]: https://github.com/ergebnis/php-cs-fixer-config/pull/672
[#673]: https://github.com/ergebnis/php-cs-fixer-config/pull/673
[#684]: https://github.com/ergebnis/php-cs-fixer-config/pull/684
[#690]: https://github.com/ergebnis/php-cs-fixer-config/pull/690
[#693]: https://github.com/ergebnis/php-cs-fixer-config/pull/693
[#694]: https://github.com/ergebnis/php-cs-fixer-config/pull/694
[#710]: https://github.com/ergebnis/php-cs-fixer-config/pull/710
[#711]: https://github.com/ergebnis/php-cs-fixer-config/pull/711
[#718]: https://github.com/ergebnis/php-cs-fixer-config/pull/718
[#737]: https://github.com/ergebnis/php-cs-fixer-config/pull/737
[#738]: https://github.com/ergebnis/php-cs-fixer-config/pull/738
[#746]: https://github.com/ergebnis/php-cs-fixer-config/pull/746
[#747]: https://github.com/ergebnis/php-cs-fixer-config/pull/747
[#748]: https://github.com/ergebnis/php-cs-fixer-config/pull/748
[#751]: https://github.com/ergebnis/php-cs-fixer-config/pull/751
[#764]: https://github.com/ergebnis/php-cs-fixer-config/pull/764
[#765]: https://github.com/ergebnis/php-cs-fixer-config/pull/765
[#773]: https://github.com/ergebnis/php-cs-fixer-config/pull/773
[#774]: https://github.com/ergebnis/php-cs-fixer-config/pull/774
[#775]: https://github.com/ergebnis/php-cs-fixer-config/pull/775
[#776]: https://github.com/ergebnis/php-cs-fixer-config/pull/776
[#777]: https://github.com/ergebnis/php-cs-fixer-config/pull/777
[#783]: https://github.com/ergebnis/php-cs-fixer-config/pull/783
[#784]: https://github.com/ergebnis/php-cs-fixer-config/pull/784
[#785]: https://github.com/ergebnis/php-cs-fixer-config/pull/785
[#786]: https://github.com/ergebnis/php-cs-fixer-config/pull/786
[#787]: https://github.com/ergebnis/php-cs-fixer-config/pull/787
[#788]: https://github.com/ergebnis/php-cs-fixer-config/pull/788
[#789]: https://github.com/ergebnis/php-cs-fixer-config/pull/789
[#800]: https://github.com/ergebnis/php-cs-fixer-config/pull/800
[#802]: https://github.com/ergebnis/php-cs-fixer-config/pull/802
[#803]: https://github.com/ergebnis/php-cs-fixer-config/pull/803
[#804]: https://github.com/ergebnis/php-cs-fixer-config/pull/804
[#805]: https://github.com/ergebnis/php-cs-fixer-config/pull/805
[#810]: https://github.com/ergebnis/php-cs-fixer-config/pull/810
[#815]: https://github.com/ergebnis/php-cs-fixer-config/pull/815
[#816]: https://github.com/ergebnis/php-cs-fixer-config/pull/816
[#817]: https://github.com/ergebnis/php-cs-fixer-config/pull/817
[#824]: https://github.com/ergebnis/php-cs-fixer-config/pull/824
[#825]: https://github.com/ergebnis/php-cs-fixer-config/pull/825
[#826]: https://github.com/ergebnis/php-cs-fixer-config/pull/826
[#840]: https://github.com/ergebnis/php-cs-fixer-config/pull/840
[#841]: https://github.com/ergebnis/php-cs-fixer-config/pull/841
[#848]: https://github.com/ergebnis/php-cs-fixer-config/pull/848
[#849]: https://github.com/ergebnis/php-cs-fixer-config/pull/849
[#850]: https://github.com/ergebnis/php-cs-fixer-config/pull/850
[#856]: https://github.com/ergebnis/php-cs-fixer-config/pull/856
[#857]: https://github.com/ergebnis/php-cs-fixer-config/pull/857
[#864]: https://github.com/ergebnis/php-cs-fixer-config/pull/864
[#865]: https://github.com/ergebnis/php-cs-fixer-config/pull/865
[#866]: https://github.com/ergebnis/php-cs-fixer-config/pull/866
[#867]: https://github.com/ergebnis/php-cs-fixer-config/pull/867
[#868]: https://github.com/ergebnis/php-cs-fixer-config/pull/868
[#870]: https://github.com/ergebnis/php-cs-fixer-config/pull/870
[#871]: https://github.com/ergebnis/php-cs-fixer-config/pull/871
[#872]: https://github.com/ergebnis/php-cs-fixer-config/pull/872
[#874]: https://github.com/ergebnis/php-cs-fixer-config/pull/874
[#875]: https://github.com/ergebnis/php-cs-fixer-config/pull/875
[#876]: https://github.com/ergebnis/php-cs-fixer-config/pull/876
[#877]: https://github.com/ergebnis/php-cs-fixer-config/pull/877
[#878]: https://github.com/ergebnis/php-cs-fixer-config/pull/878
[#880]: https://github.com/ergebnis/php-cs-fixer-config/pull/880
[#881]: https://github.com/ergebnis/php-cs-fixer-config/pull/881
[#883]: https://github.com/ergebnis/php-cs-fixer-config/pull/883
[#885]: https://github.com/ergebnis/php-cs-fixer-config/pull/885
[#886]: https://github.com/ergebnis/php-cs-fixer-config/pull/886
[#887]: https://github.com/ergebnis/php-cs-fixer-config/pull/887
[#888]: https://github.com/ergebnis/php-cs-fixer-config/pull/888
[#889]: https://github.com/ergebnis/php-cs-fixer-config/pull/889
[#891]: https://github.com/ergebnis/php-cs-fixer-config/pull/891
[#892]: https://github.com/ergebnis/php-cs-fixer-config/pull/892
[#893]: https://github.com/ergebnis/php-cs-fixer-config/pull/893
[#894]: https://github.com/ergebnis/php-cs-fixer-config/pull/894
[#896]: https://github.com/ergebnis/php-cs-fixer-config/pull/896
[#899]: https://github.com/ergebnis/php-cs-fixer-config/pull/899
[#900]: https://github.com/ergebnis/php-cs-fixer-config/pull/900
[#901]: https://github.com/ergebnis/php-cs-fixer-config/pull/901
[#902]: https://github.com/ergebnis/php-cs-fixer-config/pull/902
[#903]: https://github.com/ergebnis/php-cs-fixer-config/pull/903
[#904]: https://github.com/ergebnis/php-cs-fixer-config/pull/904
[#908]: https://github.com/ergebnis/php-cs-fixer-config/pull/908
[#913]: https://github.com/ergebnis/php-cs-fixer-config/pull/913
[#914]: https://github.com/ergebnis/php-cs-fixer-config/pull/914
[#917]: https://github.com/ergebnis/php-cs-fixer-config/pull/917
[#918]: https://github.com/ergebnis/php-cs-fixer-config/pull/918
[#922]: https://github.com/ergebnis/php-cs-fixer-config/pull/922
[#923]: https://github.com/ergebnis/php-cs-fixer-config/pull/923
[#924]: https://github.com/ergebnis/php-cs-fixer-config/pull/924
[#927]: https://github.com/ergebnis/php-cs-fixer-config/pull/927
[#928]: https://github.com/ergebnis/php-cs-fixer-config/pull/928
[#930]: https://github.com/ergebnis/php-cs-fixer-config/pull/930
[#942]: https://github.com/ergebnis/php-cs-fixer-config/pull/942
[#951]: https://github.com/ergebnis/php-cs-fixer-config/pull/951
[#952]: https://github.com/ergebnis/php-cs-fixer-config/pull/952
[#955]: https://github.com/ergebnis/php-cs-fixer-config/pull/955
[#956]: https://github.com/ergebnis/php-cs-fixer-config/pull/956
[#962]: https://github.com/ergebnis/php-cs-fixer-config/pull/962
[#963]: https://github.com/ergebnis/php-cs-fixer-config/pull/963
[#967]: https://github.com/ergebnis/php-cs-fixer-config/pull/967
[#968]: https://github.com/ergebnis/php-cs-fixer-config/pull/968
[#969]: https://github.com/ergebnis/php-cs-fixer-config/pull/969
[#970]: https://github.com/ergebnis/php-cs-fixer-config/pull/970
[#971]: https://github.com/ergebnis/php-cs-fixer-config/pull/971
[#972]: https://github.com/ergebnis/php-cs-fixer-config/pull/972
[#973]: https://github.com/ergebnis/php-cs-fixer-config/pull/973
[#974]: https://github.com/ergebnis/php-cs-fixer-config/pull/974
[#975]: https://github.com/ergebnis/php-cs-fixer-config/pull/975
[#976]: https://github.com/ergebnis/php-cs-fixer-config/pull/976
[#977]: https://github.com/ergebnis/php-cs-fixer-config/pull/977
[#978]: https://github.com/ergebnis/php-cs-fixer-config/pull/978
[#979]: https://github.com/ergebnis/php-cs-fixer-config/pull/979
[#984]: https://github.com/ergebnis/php-cs-fixer-config/pull/984
[#993]: https://github.com/ergebnis/php-cs-fixer-config/pull/993
[#994]: https://github.com/ergebnis/php-cs-fixer-config/pull/994
[#996]: https://github.com/ergebnis/php-cs-fixer-config/pull/996
[#997]: https://github.com/ergebnis/php-cs-fixer-config/pull/997
[#1005]: https://github.com/ergebnis/php-cs-fixer-config/pull/1005
[#1006]: https://github.com/ergebnis/php-cs-fixer-config/pull/1006
[#1009]: https://github.com/ergebnis/php-cs-fixer-config/pull/1009
[#1010]: https://github.com/ergebnis/php-cs-fixer-config/pull/1010
[#1011]: https://github.com/ergebnis/php-cs-fixer-config/pull/1011
[#1021]: https://github.com/ergebnis/php-cs-fixer-config/pull/1021
[#1023]: https://github.com/ergebnis/php-cs-fixer-config/pull/1023
[#1025]: https://github.com/ergebnis/php-cs-fixer-config/pull/1025
[#1026]: https://github.com/ergebnis/php-cs-fixer-config/pull/1026
[#1036]: https://github.com/ergebnis/php-cs-fixer-config/pull/1036
[#1037]: https://github.com/ergebnis/php-cs-fixer-config/pull/1037
[#1039]: https://github.com/ergebnis/php-cs-fixer-config/pull/1039
[#1051]: https://github.com/ergebnis/php-cs-fixer-config/pull/1051
[#1058]: https://github.com/ergebnis/php-cs-fixer-config/pull/1058
[#1060]: https://github.com/ergebnis/php-cs-fixer-config/pull/1060
[#1061]: https://github.com/ergebnis/php-cs-fixer-config/pull/1061
[#1062]: https://github.com/ergebnis/php-cs-fixer-config/pull/1062
[#1065]: https://github.com/ergebnis/php-cs-fixer-config/pull/1065
[#1066]: https://github.com/ergebnis/php-cs-fixer-config/pull/1066
[#1072]: https://github.com/ergebnis/php-cs-fixer-config/pull/1072
[#1073]: https://github.com/ergebnis/php-cs-fixer-config/pull/1073
[#1079]: https://github.com/ergebnis/php-cs-fixer-config/pull/1079
[#1084]: https://github.com/ergebnis/php-cs-fixer-config/pull/1084
[#1089]: https://github.com/ergebnis/php-cs-fixer-config/pull/1089
[#1091]: https://github.com/ergebnis/php-cs-fixer-config/pull/1091
[#1093]: https://github.com/ergebnis/php-cs-fixer-config/pull/1093
[#1095]: https://github.com/ergebnis/php-cs-fixer-config/pull/1095
[#1102]: https://github.com/ergebnis/php-cs-fixer-config/pull/1102
[#1103]: https://github.com/ergebnis/php-cs-fixer-config/pull/1103
[#1109]: https://github.com/ergebnis/php-cs-fixer-config/pull/1109
[#1139]: https://github.com/ergebnis/php-cs-fixer-config/pull/1139
[#1140]: https://github.com/ergebnis/php-cs-fixer-config/pull/1140
[#1141]: https://github.com/ergebnis/php-cs-fixer-config/pull/1141
[#1148]: https://github.com/ergebnis/php-cs-fixer-config/pull/1148
[#1150]: https://github.com/ergebnis/php-cs-fixer-config/pull/1150
[#1153]: https://github.com/ergebnis/php-cs-fixer-config/pull/1153
[#1154]: https://github.com/ergebnis/php-cs-fixer-config/pull/1154
[#1156]: https://github.com/ergebnis/php-cs-fixer-config/pull/1156
[#1164]: https://github.com/ergebnis/php-cs-fixer-config/pull/1164
[#1165]: https://github.com/ergebnis/php-cs-fixer-config/pull/1165
[#1169]: https://github.com/ergebnis/php-cs-fixer-config/pull/1169
[#1170]: https://github.com/ergebnis/php-cs-fixer-config/pull/1170
[#1173]: https://github.com/ergebnis/php-cs-fixer-config/pull/1173
[#1177]: https://github.com/ergebnis/php-cs-fixer-config/pull/1177
[#1178]: https://github.com/ergebnis/php-cs-fixer-config/pull/1178
[#1179]: https://github.com/ergebnis/php-cs-fixer-config/pull/1179
[#1183]: https://github.com/ergebnis/php-cs-fixer-config/pull/1183
[#1187]: https://github.com/ergebnis/php-cs-fixer-config/pull/1187
[#1193]: https://github.com/ergebnis/php-cs-fixer-config/pull/1193
[#1199]: https://github.com/ergebnis/php-cs-fixer-config/pull/1199
[#1200]: https://github.com/ergebnis/php-cs-fixer-config/pull/1200
[#1212]: https://github.com/ergebnis/php-cs-fixer-config/pull/1212
[#1215]: https://github.com/ergebnis/php-cs-fixer-config/pull/1215
[#1228]: https://github.com/ergebnis/php-cs-fixer-config/pull/1228
[#1232]: https://github.com/ergebnis/php-cs-fixer-config/pull/1232
[#1233]: https://github.com/ergebnis/php-cs-fixer-config/pull/1233
[#1235]: https://github.com/ergebnis/php-cs-fixer-config/pull/1235
[#1236]: https://github.com/ergebnis/php-cs-fixer-config/pull/1236
[#1237]: https://github.com/ergebnis/php-cs-fixer-config/pull/1237
[#1238]: https://github.com/ergebnis/php-cs-fixer-config/pull/1238
[#1239]: https://github.com/ergebnis/php-cs-fixer-config/pull/1239
[#1240]: https://github.com/ergebnis/php-cs-fixer-config/pull/1240
[#1241]: https://github.com/ergebnis/php-cs-fixer-config/pull/1241
[#1242]: https://github.com/ergebnis/php-cs-fixer-config/pull/1242
[#1243]: https://github.com/ergebnis/php-cs-fixer-config/pull/1243
[#1244]: https://github.com/ergebnis/php-cs-fixer-config/pull/1244
[#1245]: https://github.com/ergebnis/php-cs-fixer-config/pull/1245
[#1249]: https://github.com/ergebnis/php-cs-fixer-config/pull/1249
[#1250]: https://github.com/ergebnis/php-cs-fixer-config/pull/1250
[#1251]: https://github.com/ergebnis/php-cs-fixer-config/pull/1251
[#1252]: https://github.com/ergebnis/php-cs-fixer-config/pull/1252
[#1257]: https://github.com/ergebnis/php-cs-fixer-config/pull/1257
[#1263]: https://github.com/ergebnis/php-cs-fixer-config/pull/1263
[#1266]: https://github.com/ergebnis/php-cs-fixer-config/pull/1266
[#1267]: https://github.com/ergebnis/php-cs-fixer-config/pull/1267
[#1270]: https://github.com/ergebnis/php-cs-fixer-config/pull/1270
[#1280]: https://github.com/ergebnis/php-cs-fixer-config/pull/1280
[#1282]: https://github.com/ergebnis/php-cs-fixer-config/pull/1282
[#1289]: https://github.com/ergebnis/php-cs-fixer-config/pull/1289
[#1296]: https://github.com/ergebnis/php-cs-fixer-config/pull/1296
[#1298]: https://github.com/ergebnis/php-cs-fixer-config/pull/1298
[#1306]: https://github.com/ergebnis/php-cs-fixer-config/pull/1306
[#1309]: https://github.com/ergebnis/php-cs-fixer-config/pull/1309
[#1318]: https://github.com/ergebnis/php-cs-fixer-config/pull/1318
[#1319]: https://github.com/ergebnis/php-cs-fixer-config/pull/1319
[#1321]: https://github.com/ergebnis/php-cs-fixer-config/pull/1321
[#1322]: https://github.com/ergebnis/php-cs-fixer-config/pull/1322
[#1330]: https://github.com/ergebnis/php-cs-fixer-config/pull/1330
[#1336]: https://github.com/ergebnis/php-cs-fixer-config/pull/1336
[#1341]: https://github.com/ergebnis/php-cs-fixer-config/pull/1341
[#1345]: https://github.com/ergebnis/php-cs-fixer-config/pull/1345
[#1350]: https://github.com/ergebnis/php-cs-fixer-config/pull/1350
[#1351]: https://github.com/ergebnis/php-cs-fixer-config/pull/1351
[#1352]: https://github.com/ergebnis/php-cs-fixer-config/pull/1352
[#1360]: https://github.com/ergebnis/php-cs-fixer-config/pull/1360
[#1372]: https://github.com/ergebnis/php-cs-fixer-config/pull/1372
[#1373]: https://github.com/ergebnis/php-cs-fixer-config/pull/1373
[#1377]: https://github.com/ergebnis/php-cs-fixer-config/pull/1377
[#1381]: https://github.com/ergebnis/php-cs-fixer-config/pull/1381
[#1401]: https://github.com/ergebnis/php-cs-fixer-config/pull/1401
[#1402]: https://github.com/ergebnis/php-cs-fixer-config/pull/1402
[#1404]: https://github.com/ergebnis/php-cs-fixer-config/pull/1404
[#1412]: https://github.com/ergebnis/php-cs-fixer-config/pull/1412
[#1415]: https://github.com/ergebnis/php-cs-fixer-config/pull/1415
[#1416]: https://github.com/ergebnis/php-cs-fixer-config/pull/1416
[#1418]: https://github.com/ergebnis/php-cs-fixer-config/pull/1418
[#1433]: https://github.com/ergebnis/php-cs-fixer-config/pull/1433
[#1443]: https://github.com/ergebnis/php-cs-fixer-config/pull/1443
[#1448]: https://github.com/ergebnis/php-cs-fixer-config/pull/1448
[#1450]: https://github.com/ergebnis/php-cs-fixer-config/pull/1450
[#1453]: https://github.com/ergebnis/php-cs-fixer-config/pull/1453
[#1484]: https://github.com/ergebnis/php-cs-fixer-config/pull/1484
[#1487]: https://github.com/ergebnis/php-cs-fixer-config/pull/1487
[#1496]: https://github.com/ergebnis/php-cs-fixer-config/pull/1496
[#1521]: https://github.com/ergebnis/php-cs-fixer-config/pull/1521
[#1528]: https://github.com/ergebnis/php-cs-fixer-config/pull/1528
[#1529]: https://github.com/ergebnis/php-cs-fixer-config/pull/1529
[#1575]: https://github.com/ergebnis/php-cs-fixer-config/pull/1575
[#1577]: https://github.com/ergebnis/php-cs-fixer-config/pull/1577
[#1578]: https://github.com/ergebnis/php-cs-fixer-config/pull/1578
[#1579]: https://github.com/ergebnis/php-cs-fixer-config/pull/1579
[#1580]: https://github.com/ergebnis/php-cs-fixer-config/pull/1580
[#1581]: https://github.com/ergebnis/php-cs-fixer-config/pull/1581
[#1582]: https://github.com/ergebnis/php-cs-fixer-config/pull/1582
[#1583]: https://github.com/ergebnis/php-cs-fixer-config/pull/1583
[#1584]: https://github.com/ergebnis/php-cs-fixer-config/pull/1584
[#1586]: https://github.com/ergebnis/php-cs-fixer-config/pull/1586
[#1587]: https://github.com/ergebnis/php-cs-fixer-config/pull/1587
[#1588]: https://github.com/ergebnis/php-cs-fixer-config/pull/1588
[#1589]: https://github.com/ergebnis/php-cs-fixer-config/pull/1589
[#1590]: https://github.com/ergebnis/php-cs-fixer-config/pull/1590
[#1591]: https://github.com/ergebnis/php-cs-fixer-config/pull/1591
[#1592]: https://github.com/ergebnis/php-cs-fixer-config/pull/1592
[#1596]: https://github.com/ergebnis/php-cs-fixer-config/pull/1596
[#1601]: https://github.com/ergebnis/php-cs-fixer-config/pull/1601
[#1606]: https://github.com/ergebnis/php-cs-fixer-config/pull/1606
[#1607]: https://github.com/ergebnis/php-cs-fixer-config/pull/1607
[#1608]: https://github.com/ergebnis/php-cs-fixer-config/pull/1608
[#1620]: https://github.com/ergebnis/php-cs-fixer-config/pull/1620
[#1632]: https://github.com/ergebnis/php-cs-fixer-config/pull/1632
[#1635]: https://github.com/ergebnis/php-cs-fixer-config/pull/1635
[#1661]: https://github.com/ergebnis/php-cs-fixer-config/pull/1661
[#1662]: https://github.com/ergebnis/php-cs-fixer-config/pull/1662
[#1663]: https://github.com/ergebnis/php-cs-fixer-config/pull/1663
[#1664]: https://github.com/ergebnis/php-cs-fixer-config/pull/1664
[#1666]: https://github.com/ergebnis/php-cs-fixer-config/pull/1666
[#1667]: https://github.com/ergebnis/php-cs-fixer-config/pull/1667
[#1668]: https://github.com/ergebnis/php-cs-fixer-config/pull/1668
[#1669]: https://github.com/ergebnis/php-cs-fixer-config/pull/1669
[#1670]: https://github.com/ergebnis/php-cs-fixer-config/pull/1670
[#1671]: https://github.com/ergebnis/php-cs-fixer-config/pull/1671
[#1672]: https://github.com/ergebnis/php-cs-fixer-config/pull/1672
[#1673]: https://github.com/ergebnis/php-cs-fixer-config/pull/1673
[#1674]: https://github.com/ergebnis/php-cs-fixer-config/pull/1674
[#1675]: https://github.com/ergebnis/php-cs-fixer-config/pull/1675
[#1676]: https://github.com/ergebnis/php-cs-fixer-config/pull/1676
[#1677]: https://github.com/ergebnis/php-cs-fixer-config/pull/1677
[#1678]: https://github.com/ergebnis/php-cs-fixer-config/pull/1678
[#1679]: https://github.com/ergebnis/php-cs-fixer-config/pull/1679
[#1680]: https://github.com/ergebnis/php-cs-fixer-config/pull/1680
[#1681]: https://github.com/ergebnis/php-cs-fixer-config/pull/1681
[#1682]: https://github.com/ergebnis/php-cs-fixer-config/pull/1682
[#1683]: https://github.com/ergebnis/php-cs-fixer-config/pull/1683
[#1684]: https://github.com/ergebnis/php-cs-fixer-config/pull/1684
[#1685]: https://github.com/ergebnis/php-cs-fixer-config/pull/1685
[#1686]: https://github.com/ergebnis/php-cs-fixer-config/pull/1686
[#1687]: https://github.com/ergebnis/php-cs-fixer-config/pull/1687
[#1688]: https://github.com/ergebnis/php-cs-fixer-config/pull/1688
[#1689]: https://github.com/ergebnis/php-cs-fixer-config/pull/1689

[@dependabot]: https://github.com/apps/dependabot
[@linuxjuggler]: https://github.com/linuxjuggler
[@localheinz]: https://github.com/localheinz
[@Nyholm]: https://github.com/Nyholm
[@OskarStark]: https://github.com/OskarStark

<?php

declare(strict_types=1);

/**
 * Copyright (c) 2019-2026 Andreas Möller
 *
 * For the full copyright and license information, please view
 * the LICENSE.md file that was distributed with this source code.
 *
 * @see https://github.com/ergebnis/php-cs-fixer-config
 */

use ShipMonk\ComposerDependencyAnalyser;

$configuration = new ComposerDependencyAnalyser\Config\Configuration();

return $configuration
    // The extension is not used directly.
    ->ignoreErrorsOnExtension(
        'ext-filter',
        [
            ComposerDependencyAnalyser\Config\ErrorType::UNUSED_DEPENDENCY,
        ],
    );

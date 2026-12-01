<?php

declare(strict_types=1);

use Rector\Config\RectorConfig;
use Rector\Set\ValueObject\SetList;
use Rector\CodeQuality\Rector\If_\ExplicitNullableObjectInstanceRector;

/**
 * Pinned to the **php84** set, matching this package's `^8.4.1 || ^8.5` floor — the same choice
 * `laranail/atlas` makes, and for the same reason: the 8.5 set would rewrite code into syntax that
 * parses on the newer CI leg and fails on the older one, which is the quietest way to break a
 * supported version.
 */
return RectorConfig::configure()
    ->withPaths([__DIR__ . '/src', __DIR__ . '/tests'])
    ->withSkip([
        __DIR__ . '/vendor',

        // Rewrites `$x === null` into `! $x instanceof \Fully\Qualified\Name`, inlining an FQCN into
        // a condition that was already clear. For a `?self` parameter the null check *is* the
        // intent, and the instanceof form reads as a type guard that is not what the code means.
        //
        // This rule was `CodeQuality\Rector\Identical\FlipTypeControlToUseExclusiveTypeRector`
        // until rector 2.8 renamed it. Rector refuses any run whose `withSkip()` names a class it
        // cannot find, so only one name can be carried, and 2.9 deleted the old one. Measured per
        // release: 2.7.0 ships the old name only, 2.8.0 both, 2.9.2 the new one only -- which is
        // why `composer.json` floors `rector/rector` at `^2.8`. Below that floor this entry would
        // name nothing and the Rector job would refuse to start.
        ExplicitNullableObjectInstanceRector::class,
    ])
    ->withPhpSets(php84: true)
    ->withSets([
        SetList::CODE_QUALITY,
        SetList::DEAD_CODE,
        SetList::TYPE_DECLARATION,
    ])
    ->withImportNames(removeUnusedImports: true);

<?php

declare(strict_types=1);

use Rector\Config\RectorConfig;
use Rector\ValueObject\PhpVersion;

return RectorConfig::configure()
    ->withPaths([
        __DIR__.'/config',
        __DIR__.'/public',
        __DIR__.'/src',
        __DIR__.'/tests',
    ])
    ->withSkip([
        __DIR__.'/config/secrets',
        __DIR__.'/tests/Behat',
        __DIR__.'/migrations',
    ])
    ->withPreparedSets(
        deadCode: true,
        codeQuality: true,
        typeDeclarations: true,
    )
    ->withPhpVersion(PhpVersion::PHP_84)
    ->withPHPStanConfigs([__DIR__.'/phpstan.dist.neon'])
    ->withCache(cacheDirectory: __DIR__.'/var/cache/rector');

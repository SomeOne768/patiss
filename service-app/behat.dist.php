<?php

declare(strict_types=1);

use Behat\Config\Config;
use Behat\Config\Extension;
use Behat\Config\Profile;
use Behat\Config\Suite;
use Behat\MinkExtension\ServiceContainer\MinkExtension;
use FriendsOfBehat\SymfonyExtension\ServiceContainer\SymfonyExtension;

return (new Config())
    ->withProfile(
        (new Profile('default'))
            ->withSuite(
                (new Suite('default'))
                    ->withContexts(
                        App\Tests\Behat\FeatureContext::class,
                        Behat\MinkExtension\Context\MinkContext::class,
                    )
            )
            ->withExtension(new Extension(SymfonyExtension::class, [
                'bootstrap' => 'tests/bootstrap.php',
                'kernel' => [
                    'environment' => 'test',
                ],
            ]))
            ->withExtension(new Extension(MinkExtension::class, [
                'base_url' => 'http://localhost',
                'sessions' => [
                    'symfony' => [
                        'symfony' => null,
                    ],
                ],
            ]))
    );

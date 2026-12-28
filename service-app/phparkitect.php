<?php

declare(strict_types=1);

use Arkitect\ClassSet;
use Arkitect\CLI\Config;
use Arkitect\Expression\ForClasses\Extend;
use Arkitect\Expression\ForClasses\HaveAttribute;
use Arkitect\Expression\ForClasses\HaveNameMatching;
use Arkitect\Expression\ForClasses\IsEnum;
use Arkitect\Expression\ForClasses\IsFinal;
use Arkitect\Expression\ForClasses\IsNotAbstract;
use Arkitect\Expression\ForClasses\IsNotEnum;
use Arkitect\Expression\ForClasses\IsNotInterface;
use Arkitect\Expression\ForClasses\IsNotTrait;
use Arkitect\Expression\ForClasses\MatchOneOfTheseNames;
use Arkitect\Expression\ForClasses\NotDependsOnTheseNamespaces;
use Arkitect\Expression\ForClasses\ResideInOneOfTheseNamespaces;
use Arkitect\Rules\Rule;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Symfony\Component\HttpKernel\Attribute\AsController;
use Symfony\Component\Security\Core\Authorization\Voter\Voter;

return static function (Config $config): void {
    $classSet = ClassSet::fromDir(__DIR__.'/src');

    $rules = [];

    /* CONTROLLERS (Actions) */

    $rules[] = Rule::allClasses()
        ->that(new ResideInOneOfTheseNamespaces('App\*\Action'))
        ->andThat(new IsNotTrait())
        ->should(new HaveNameMatching('*Action'))
        ->because('Action classes must have a name ending with "Action"')
    ;

    $rules[] = Rule::allClasses()
        ->that(new ResideInOneOfTheseNamespaces('App\*\Action'))
        ->andThat(new IsNotAbstract())
        ->andThat(new IsNotTrait())
        ->should(new HaveAttribute(AsController::class))
        ->because('Action classes must be controllers (#[AsController])')
    ;

    $rules[] = Rule::allClasses()
        ->that(new HaveNameMatching('*Action'))
        ->should(new ResideInOneOfTheseNamespaces('App\*\Action'))
        ->because('Action (controllers) must reside in an "Action" namespace')
    ;

    /* DTO */

    $rules[] = Rule::allClasses()
        ->that(new ResideInOneOfTheseNamespaces('App\*\Dto\*'))
        ->andThat(new IsNotTrait())
        ->andThat(new IsNotInterface())
        ->andThat(new IsNotEnum())
        ->should(new MatchOneOfTheseNames(['*Dto', '*DtoList']))
        ->because('Dto classes must be named "*Dto" or "*DtoList"')
    ;

    /* ENUMS */

    $rules[] = Rule::allClasses()
        ->that(new ResideInOneOfTheseNamespaces('App\*\Enum\*'))
        ->andThat(new IsEnum())
        ->should(new HaveNameMatching('*Enum'))
        ->because('Enum classes must have a name ending with "Enum"')
    ;

    /* REPOSITORIES */

    $rules[] = Rule::allClasses()
        ->that(new ResideInOneOfTheseNamespaces('App\*\Repository\*'))
        ->andThat(new IsNotTrait())
        ->andThat(new IsNotInterface())
        ->andThat(new IsNotEnum())
        ->should(new HaveNameMatching('*Repository'))
        ->because('Repositories must have a name ending with "Repository"')
    ;

    $rules[] = Rule::allClasses()
        ->that(new ResideInOneOfTheseNamespaces('App\*\Repository\*'))
        ->andThat(new IsNotInterface())
        ->should(new Extend(ServiceEntityRepository::class))
        ->because('Repositories must extend ServiceEntityRepository')
    ;

    $rules[] = Rule::allClasses()
        ->that(new ResideInOneOfTheseNamespaces('App\*\Repository\*'))
        ->andThat(new IsNotInterface())
        ->andThat(new IsNotEnum())
        ->andThat(new IsNotTrait())
        ->should(new IsFinal())
        ->because('Repositories must be final (not extended)')
    ;

    $rules[] = Rule::allClasses()
        ->that(new ResideInOneOfTheseNamespaces('App\*\Repository\*'))
        ->should(new NotDependsOnTheseNamespaces(['App\*\Action']))
        ->because('Repositories must not depend on Actions')
    ;

    /* VOTERS */

    $rules[] = Rule::allClasses()
        ->that(new ResideInOneOfTheseNamespaces('App\*\Voter'))
        ->should(new HaveNameMatching('*Voter'))
        ->because('Voter classes must have a name ending with "Voter"')
    ;

    $rules[] = Rule::allClasses()
        ->that(new ResideInOneOfTheseNamespaces('App\*\Voter'))
        ->should(new Extend(Voter::class))
        ->because('Custom voters must extend Symfony Voter')
    ;

    $config->add($classSet, ...$rules);
};

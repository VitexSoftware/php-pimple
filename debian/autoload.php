<?php

declare(strict_types=1);

require_once '/usr/share/php/Psr/Container/autoload.php';

spl_autoload_register(
    function (string $class): void {
        static $classes = null;
        if ($classes === null) {
            $classes = [
                'Pimple\Container' => '/Container.php',
                'Pimple\Exception\ExpectedInvokableException' => '/Exception/ExpectedInvokableException.php',
                'Pimple\Exception\FrozenServiceException' => '/Exception/FrozenServiceException.php',
                'Pimple\Exception\InvalidServiceIdentifierException' => '/Exception/InvalidServiceIdentifierException.php',
                'Pimple\Exception\UnknownIdentifierException' => '/Exception/UnknownIdentifierException.php',
                'Pimple\Psr11\Container' => '/Psr11/Container.php',
                'Pimple\Psr11\ServiceLocator' => '/Psr11/ServiceLocator.php',
                'Pimple\ServiceIterator' => '/ServiceIterator.php',
                'Pimple\ServiceProviderInterface' => '/ServiceProviderInterface.php',
            ];
        }
        $cn = strtolower($class);
        $lc = array_change_key_case($classes, CASE_LOWER);
        if (isset($lc[$cn])) {
            require __DIR__ . $lc[$cn];
        }
    },
    true,
    false
);

<?php
/**
 * This file is part of ssaezba/php-fast-code.
 *
 * @author Sergio Sáez <ssaezba@upv.edu.es>
 * @copyright 2018-2027 Sergio Sáez
 * @license MIT
 */

return [
    'info' => [
        'name' => 'php-fast-code-tests',
        'version' => '0.0.0',
        'date' => '2027-01-01',
        'brief' => 'Test application of php-fast-code.',
        'authors' => [
            'Sergio Sáez',
        ],
    ],
    'log_level' => \Psr\Log\LogLevel::WARNING,
    'singletons' => [
    ],
    'classes' => [
    ],
    'aliases' => [
    ],
    'providers' => [
        \Ssaezba\PhpFastCode\Contracts\CodeInterface::class => \Ssaezba\PhpFastCode\CodeManager::class,
        "code.cdml" => \Ssaezba\PhpFastCode\Cdml\CdmlLangSupport::class,
        "code.c" => \Ssaezba\PhpFastCode\C\CLangSupport::class,
        "code.php" => \Ssaezba\PhpFastCode\Php\PhpLangSupport::class,
    ],
];

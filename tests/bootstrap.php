<?php

declare(strict_types=1);

require dirname(__DIR__).'/vendor/autoload.php';

use Symfony\Bridge\PhpUnit\DeprecationErrorHandler;

// false: read the policy from SYMFONY_DEPRECATIONS_HELPER (phpunit.xml.dist, overridden by the CI
// for end-of-life Symfony minors); register() without argument ignores it and enforces max[total]=0.
DeprecationErrorHandler::register(false);

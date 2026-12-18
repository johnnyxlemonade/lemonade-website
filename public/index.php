<?php

declare(strict_types=1);

use Lemonade\Framework\Core\Context\ApplicationContextFactory;
use Lemonade\Framework\Core\KernelFactory;

$root = dirname(__DIR__);
require $root . '/vendor/autoload.php';

$factory = new ApplicationContextFactory();
$context = $factory->fromGlobals($root);
$kernel = (new KernelFactory())->create($context);
$kernel->handle();

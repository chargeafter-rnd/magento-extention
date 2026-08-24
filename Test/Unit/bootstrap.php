<?php
/**
 * ChargeAfter
 *
 * @category    Payment Gateway
 * @package     Chargeafter_Payment
 * @copyright   Copyright (c) 2021 ChargeAfter.com
 * @license     http://opensource.org/licenses/osl-3.0.php  Open Software License (OSL 3.0)
 * @author      taras@lagan.com.ua
 *
 * Locates the host application by walking up from this file. Inside a Magento
 * installation the framework's own unit bootstrap is used, so tests behave
 * exactly as they do when Magento runs them (deprecations become exceptions).
 * Standalone checkouts fall back to the Composer autoloader.
 */

$directory = __DIR__;

while ($directory !== dirname($directory)) {
    $magentoBootstrap = $directory . '/dev/tests/unit/framework/bootstrap.php';

    if (file_exists($magentoBootstrap)) {
        require $magentoBootstrap;

        return;
    }

    $autoload = $directory . '/vendor/autoload.php';

    if (file_exists($autoload)) {
        require $autoload;

        return;
    }

    $directory = dirname($directory);
}

fwrite(
    STDERR,
    'Unable to locate an autoloader: run the suite from inside a Magento installation'
    . ' or install this module\'s dependencies with Composer.' . PHP_EOL
);

exit(1);

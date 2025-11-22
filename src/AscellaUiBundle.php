<?php

namespace Xirlegna\AscellaUiBundle;

use Symfony\Component\HttpKernel\Bundle\Bundle;

/**
 * The main bundle class for Ascella UI components.
 * 
 * Symfony automatically registers this bundle if composer.json
 * contains the "extra.symfony.bundle" key.
 */
class AscellaUiBundle extends Bundle
{
    public function getPath(): string
    {
        return __DIR__;
    }
}

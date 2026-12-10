<?php

namespace App\Helper;

use Intervention\Image\ImageManager;
use Intervention\Image\Drivers\Gd\Driver;

class LegacyImage
{
    protected static function manager()
    {
        return ImageManager::usingDriver(Driver::class);
    }

    public static function make($source)
    {
        return self::manager()->decode($source);
    }
}
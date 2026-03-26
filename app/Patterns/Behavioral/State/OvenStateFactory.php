<?php

namespace App\Patterns\Behavioral\State;

class OvenStateFactory
{
    private static array $instances = [];

    private function __construct() {}

    public static function get(string $class): OvenStateInterface
    {
        if (!isset(self::$instances[$class])) {
            self::$instances[$class] = new $class();
        }

        return self::$instances[$class];
    }
}
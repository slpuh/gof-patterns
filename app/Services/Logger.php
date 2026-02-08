<?php

namespace App\Services;

use Monolog\Level;
use Monolog\Logger as MonologLogger;
use Monolog\Handler\RotatingFileHandler;

class Logger
{
    private static ?MonologLogger $logger = null;

    private function __construct() {}

    private function __clone() {}

    public static function getLogger(): MonologLogger
    {
        if (self::$logger === null) {
            self::$logger = new MonologLogger('app');
            self::$logger->pushHandler(
                new RotatingFileHandler(__DIR__ . '/../../logs/app.log', 7, Level::Debug)
            );
        }
        return self::$logger;
    }
}
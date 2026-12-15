<?php

declare(strict_types=1);

namespace app\components;

use Dotenv\Dotenv;

final class Environment
{
    private static bool $loaded = false;

    public static function load(): void
    {
        self::loadFromDirectory(dirname(__DIR__, 2));
    }

    public static function loadFromDirectory(string $directory): void
    {
        if (self::$loaded) {
            return;
        }

        $directory = rtrim($directory, DIRECTORY_SEPARATOR);
        if (is_file($directory . DIRECTORY_SEPARATOR . '.env')) {
            Dotenv::createMutable($directory)->safeLoad();
        }

        self::$loaded = true;
    }

    public static function get(string $name): ?string
    {
        self::load();

        $value = $_ENV[$name] ?? $_SERVER[$name] ?? null;

        return is_string($value) ? $value : null;
    }
}

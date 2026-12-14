<?php

declare(strict_types=1);

namespace app\components;

final class LegacySsoRequest
{
    public static function hasValidLevel(mixed $encoded): bool
    {
        if (!is_string($encoded) || !preg_match('/\A\d{1,8}\z/', $encoded)) {
            return false;
        }

        $value = (int) $encoded;
        foreach ([1, 2, 3, 4] as $level) {
            if ($value === 2008 + (1024 * $level)) {
                return true;
            }
        }

        return false;
    }

    public static function hasFreshTimestamp(mixed $raw, ?int $nowSeconds = null): bool
    {
        if (!is_string($raw) || !preg_match('/\A\d{1,5}\z/', $raw)) {
            return false;
        }

        $sentAt = (int) $raw;
        if ($sentAt < 0 || $sentAt >= 86400) {
            return false;
        }

        $now = $nowSeconds ?? (
            ((int) date('G') * 3600)
            + ((int) date('i') * 60)
            + (int) date('s')
        );
        if ($now < 0 || $now >= 86400) {
            return false;
        }

        $age = ($now - $sentAt + 86400) % 86400;
        return $age <= 60;
    }
}

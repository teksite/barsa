<?php

namespace Lareon\CMS\App\Services;

class ModuleDashboardData
{
    /**
     * Registered data (values or callables)
     *
     * @var array<string, mixed>
     */
    protected static array $data = [];

    /**
     * Register a value or callback.
     *
     * @param string $key
     * @param mixed $value value or callable(): mixed
     */
    public static function add(string $key, mixed $value): void
    {
        static::$data[$key] = $value;
    }

    /**
     * Get all registered raw data.
     *
     * @return array<string, mixed>
     */
    public static function all(): array
    {
        return static::$data;
    }

    /**
     * Clear all registrations (optional, for testing)
     */
    public static function clear(): void
    {
        static::$data = [];
    }
}

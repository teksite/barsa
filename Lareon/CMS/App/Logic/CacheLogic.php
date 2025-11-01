<?php

namespace Lareon\CMS\App\Logic;

use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Artisan;
use Teksite\Authorize\Models\Role;
use Teksite\Handler\Actions\ServiceResult;
use Teksite\Handler\Actions\ServiceWrapper;
use Teksite\Handler\Services\FetchDataService;

class CacheLogic
{

    private const COMMAND_TYPES = [
        'artisan' => 'executeArtisanCommand',
        'class' => 'executeClassCommand',
    ];

    private const CACHE_COMMANDS = [

        'optimize' => [
            'optimize' => ['store', 'Cache framework bootstrap, configuration, and metadata', 'optimize', 'artisan'],
            'clear' => ['clear', 'Remove cached bootstrap files', 'optimize:clear', 'artisan'],
        ],
        'cache' => [
            'clear' => ['clear', 'Flush application cache', 'cache:clear', 'artisan'],
            'prune-stale-tags' => ['clear', 'Prune stale cache tags (Redis only)', 'cache:prune-stale-tags', 'artisan'],
            'flush' => ['clear', 'Prune stale cache from file and database', 'cache:flush-all', 'artisan'],
        ],
        'config' => [
            'cache' => ['store', 'Create configuration cache file', 'config:cache', 'artisan'],
            'clear' => ['clear', 'Remove configuration cache file', 'config:clear', 'artisan'],
        ],
        'event' => [
            'cache' => ['store', 'Cache events and listeners', 'event:cache', 'artisan'],
            'clear' => ['clear', 'Clear cached events and listeners', 'event:clear', 'artisan'],
        ],
        'route' => [
            'cache' => ['store', 'Create route cache file', 'route:cache', 'artisan'],
            'clear' => ['clear', 'Remove route cache file', 'route:clear', 'artisan'],
        ],
        'view' => [
            'cache' => ['store', 'Compile Blade templates', 'view:cache', 'artisan'],
            'clear' => ['clear', 'Clear compiled view files', 'view:clear', 'artisan'],
        ],
        'schedule' => [
            'clear-cache' => ['clear', 'Delete scheduler cached mutex files', 'schedule:clear-cache', 'artisan'],
        ],
        'auth' => [
            'clear-resets' => ['clear', 'Flush expired password reset tokens', 'auth:clear-resets', 'artisan'],
        ],
    ];

    public function get(): ServiceResult
    {
        return app(ServiceWrapper::class)(fn() => $this->formatCommands());
    }

    public function runCommand(string $input): ServiceResult
    {
        return app(ServiceWrapper::class)(function () use ($input) {
            [$group, $command] = explode('.', $input, 2);
            $commandData = $this->getCommandData($group, $command);
            $this->validateCommand($commandData);
            $handler = self::COMMAND_TYPES[$commandData[3]];

           return $this->$handler($commandData[2]);
        });
    }

    private function getCommandData(string $group, string $command): ?array
    {
        return self::CACHE_COMMANDS[$group][$command] ?? null;
    }

    private function validateCommand(?array $commandData): void
    {
        if (!$commandData) {
            throw new \Exception("Command not found");
        }
    }

    private function executeArtisanCommand(string $command): void
    {
        Artisan::call($command);
    }

    private function executeClassCommand(array $command): void
    {
        [$class, $method] = $command;
        if (!class_exists($class) || !method_exists($class, $method)) {
            throw new \Exception("Invalid class or method");
        }
        forward_static_call($command);
    }

    private function formatCommands(): array
    {
        $commands = self::CACHE_COMMANDS;

        if (class_exists(\Spatie\ResponseCache\Facades\ResponseCache::class)) {
            $commands['response'] = [
                'clear' => [
                    'clear',
                    'Clear response caches',
                    [\Spatie\ResponseCache\Facades\ResponseCache::class, 'clear'],
                    'class'
                ]
            ];
        }

        return array_map(fn($group) => array_map(
            fn($cmd, $key) => [
                'name' => $key,
                'type' => $cmd[0],
                'desc' => $cmd[1],
                'command' => $cmd[2],
                'command-type' => $cmd[3]
            ],
            $group,
            array_keys($group)
        ), $commands);
    }
}



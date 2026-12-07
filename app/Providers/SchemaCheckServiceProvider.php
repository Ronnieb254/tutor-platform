<?php

namespace App\Providers;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\ServiceProvider;

/**
 * Cache all Schema::hasColumn() calls so they hit the DB only once per deploy
 * instead of on every HTTP request.
 *
 * Usage anywhere in the app:
 *   app('schema.cache')->has('examiner_clinics', 'curriculum_id')
 *
 * The underlying Schema facade is left intact for migrations.
 */
class SchemaCheckServiceProvider extends ServiceProvider
{
    /** Columns we want pre-checked. Add more as needed. */
    private const CHECKS = [
        'examiner_clinics' => [
            'curriculum_id',
            'is_group_session',
            'series_id',
            'paper_type',
            'parent_clinic_id',
        ],
        'blog_posts' => [
            'curriculum_id',
        ],
        'payments' => [
            'commission_rate',
        ],
        'group_session_suggestions' => [
            'ip_address',
        ],
        'users' => [
            'curriculum_preference',
        ],
    ];

    public function register(): void
    {
        $this->app->singleton('schema.cache', function () {
            return new class {
                private array $cache = [];

                public function has(string $table, string $column): bool
                {
                    $key = "{$table}.{$column}";
                    if (!array_key_exists($key, $this->cache)) {
                        $this->cache[$key] = Cache::remember(
                            "schema_check.{$key}",
                            86400,          // 24 hours — cleared on php artisan cache:clear
                            fn () => Schema::hasColumn($table, $column)
                        );
                    }
                    return $this->cache[$key];
                }
            };
        });
    }

    public function boot(): void
    {
        // Pre-warming intentionally disabled — Schema checks are lazy-cached
        // on first use via the `has()` method instead.
    }
}

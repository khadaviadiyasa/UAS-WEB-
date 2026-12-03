<?php

namespace App\Providers;

use App\Models\Carrier;
use App\Models\User;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        // Generate an ephemeral container-local key if APP_KEY was omitted in cloud env vars
        if (empty(config('app.key')) && !$this->app->runningUnitTests()) {
            $key = $this->resolveRuntimeAppKey();
            config(['app.key' => $key]);
        }
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        if (
            str_starts_with((string) config('app.url'), 'https://') ||
            request()->header('x-forwarded-proto') === 'https'
        ) {
            URL::forceScheme('https');
        }

        if (!$this->app->runningInConsole() && !$this->app->runningUnitTests() && $this->app->environment('production')) {
            $this->seedDatabaseOnceIfEmpty();
        }
    }

    protected function resolveRuntimeAppKey(): string
    {
        $keyFile = storage_path('framework/runtime-app.key');

        if (is_file($keyFile)) {
            $stored = trim((string) @file_get_contents($keyFile));
            if ($stored !== '') {
                return $stored;
            }
        }

        $generated = 'base64:' . base64_encode(random_bytes(32));
        $dir = dirname($keyFile);
        if (is_dir($dir) && is_writable($dir)) {
            @file_put_contents($keyFile, $generated);
        }

        return $generated;
    }

    protected function seedDatabaseOnceIfEmpty(): void
    {
        $lockFile = storage_path('framework/seeded.lock');
        if (is_file($lockFile) && filesize($lockFile) > 0) {
            return;
        }

        $handle = @fopen($lockFile, 'c+');
        if ($handle === false) {
            return;
        }

        try {
            if (!flock($handle, LOCK_EX)) {
                return;
            }

            clearstatcache(true, $lockFile);
            if (filesize($lockFile) > 0) {
                return;
            }

            if (Schema::hasTable('users') && Schema::hasTable('carriers')) {
                if (User::count() === 0 && Carrier::count() === 0) {
                    Artisan::call('db:seed', ['--force' => true]);
                }

                fwrite($handle, now()->toIso8601String());
                fflush($handle);
            }
        } catch (\Throwable $e) {
            Log::warning('Production auto-seed skipped: ' . $e->getMessage());
        } finally {
            flock($handle, LOCK_UN);
            fclose($handle);
        }
    }
}

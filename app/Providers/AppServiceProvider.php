<?php

namespace App\Providers;

use App\Models\Booking;
use App\Models\Category;
use App\Models\ContactMessage;
use App\Models\Product;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        if (! $this->app->runningInConsole() && ! $this->app->runningUnitTests()) {
            $this->ensureAppKeyExists();
        }
    }

    public function boot(): void
    {
        Paginator::useBootstrapFive();

        if (! $this->app->runningInConsole() && ! $this->app->runningUnitTests()) {
            $this->ensurePortalBootstrapped();
        }

        View::composer('*', function ($view) {
            $request = request();
            $shared = $request->attributes->get('_portal_shared');

            if ($shared === null) {
                $settings = Setting::allAsMap();
                $navCategories = collect();
                $bannerParts = collect();
                $pendingBookingsCount = 0;
                $unreadMessagesCount = 0;

                try {
                    if (Schema::hasTable('categories')) {
                        $navCategories = Category::active()
                            ->withCount(['activeProducts'])
                            ->get();
                    }
                    if (Schema::hasTable('products')) {
                        $bannerParts = Product::active()
                            ->with('images')
                            ->orderByDesc('is_featured')
                            ->latest()
                            ->take(10)
                            ->get();
                    }
                    if (Schema::hasTable('bookings')) {
                        $pendingBookingsCount = Booking::where('status', 'Pending')->count();
                    }
                    if (Schema::hasTable('contact_messages')) {
                        $unreadMessagesCount = ContactMessage::where('is_read', false)->count();
                    }
                } catch (\Throwable $e) {
                    // Graceful fallback before migrations are run
                }

                $shared = [
                    'siteSettings' => $settings,
                    'navCategories' => $navCategories,
                    'bannerParts' => $bannerParts,
                    'pendingBookingsCount' => $pendingBookingsCount,
                    'unreadMessagesCount' => $unreadMessagesCount,
                ];
                $request->attributes->set('_portal_shared', $shared);
            }

            $view->with($shared);
        });
    }

    /**
     * Ensure an encryption key exists even on zero-SSH shared hosting deployments.
     */
    private function ensureAppKeyExists(): void
    {
        if (! empty(config('app.key'))) {
            return;
        }

        try {
            $envPath = base_path('.env');
            $examplePath = base_path('.env.example');

            if (! is_file($envPath) && is_file($examplePath) && is_writable(base_path())) {
                @copy($examplePath, $envPath);
            }

            $key = 'base64:' . base64_encode(random_bytes(32));
            config(['app.key' => $key]);

            if (is_file($envPath) && is_writable($envPath)) {
                $contents = (string) @file_get_contents($envPath);
                if (preg_match('/^APP_KEY=.*$/m', $contents)) {
                    $updated = preg_replace('/^APP_KEY=.*$/m', 'APP_KEY=' . $key, $contents, 1);
                } else {
                    $updated = rtrim($contents) . PHP_EOL . 'APP_KEY=' . $key . PHP_EOL;
                }
                if (is_string($updated)) {
                    @file_put_contents($envPath, $updated);
                }
            }
        } catch (\Throwable) {
            // Fall through silently if filesystem is read-only
        }
    }

    /**
     * Auto-initialize SQLite file, migrations, seed data, and storage symlink on first HTTP request.
     */
    private function ensurePortalBootstrapped(): void
    {
        $marker = storage_path('framework/.portal_bootstrapped');
        $isSqlite = config('database.default') === 'sqlite';
        $sqlitePath = $isSqlite ? config('database.connections.sqlite.database') : null;
        $sqliteReady = ! $isSqlite || $sqlitePath === ':memory:' || (is_string($sqlitePath) && is_file($sqlitePath) && filesize($sqlitePath) > 0);

        $needsSchemaUpdate = false;
        try {
            $needsSchemaUpdate = ! Schema::hasTable('product_videos') || ! Schema::hasColumn('products', 'stock_quantity');
        } catch (\Throwable) {
            $needsSchemaUpdate = true;
        }

        if (is_file($marker) && $sqliteReady && ! $needsSchemaUpdate) {
            return;
        }

        $directories = [
            database_path(),
            storage_path('app/public/products'),
            storage_path('app/public/products/videos'),
            storage_path('app/public/categories'),
            storage_path('app/public/banners'),
            storage_path('app/public/gallery'),
            storage_path('app/public/branding'),
            storage_path('framework/cache/data'),
            storage_path('framework/sessions'),
            storage_path('framework/views'),
            storage_path('logs'),
            base_path('bootstrap/cache'),
        ];

        foreach ($directories as $dir) {
            if (! is_dir($dir)) {
                @mkdir($dir, 0775, true);
            }
        }

        $lockHandle = @fopen(storage_path('framework/.portal_bootstrap.lock'), 'c');
        if ($lockHandle !== false) {
            @flock($lockHandle, LOCK_EX);
        }

        try {
            $sqliteReady = ! $isSqlite || $sqlitePath === ':memory:' || (is_string($sqlitePath) && is_file($sqlitePath) && filesize($sqlitePath) > 0);
            if (is_file($marker) && $sqliteReady && ! $needsSchemaUpdate) {
                return;
            }

            if ($isSqlite && is_string($sqlitePath) && $sqlitePath !== ':memory:') {
                $sqliteDir = dirname($sqlitePath);
                if (! is_dir($sqliteDir)) {
                    @mkdir($sqliteDir, 0775, true);
                }
                if (! is_file($sqlitePath)) {
                    @touch($sqlitePath);
                }
            }

            if (! Schema::hasTable('users') || ! Schema::hasTable('banners') || ! Schema::hasTable('products') || ! Schema::hasTable('settings') || ! Schema::hasTable('product_videos') || ! Schema::hasColumn('products', 'stock_quantity')) {
                Artisan::call('migrate', ['--force' => true]);
            }

            if (Schema::hasTable('users') && User::query()->count() === 0) {
                Artisan::call('db:seed', ['--force' => true]);
            } elseif ($needsSchemaUpdate && Schema::hasTable('settings')) {
                if (trim((string) Setting::getValue('logo', '')) === '') {
                    Setting::setValue('logo', 'seed/debrup-logo.png', 'general');
                }
                Artisan::call('view:clear');
            }

            if (! file_exists(public_path('storage'))) {
                try {
                    Artisan::call('storage:link');
                } catch (\Throwable) {
                    // /storage/{path} route fallback handles shared hosting without symlinks
                }
            }

            if (Schema::hasTable('users') && User::query()->count() > 0) {
                @file_put_contents($marker, (string) time());
            }
        } catch (\Throwable $e) {
            report($e);
        } finally {
            if ($lockHandle !== false) {
                @flock($lockHandle, LOCK_UN);
                @fclose($lockHandle);
            }
        }
    }
}

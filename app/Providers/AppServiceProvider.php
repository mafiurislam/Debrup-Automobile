<?php

namespace App\Providers;

use App\Models\Booking;
use App\Models\Category;
use App\Models\ContactMessage;
use App\Models\Setting;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        Paginator::useBootstrapFive();

        View::composer('*', function ($view) {
            static $shared = null;

            if ($shared === null) {
                $settings = Setting::allAsMap();
                $navCategories = collect();
                $pendingBookingsCount = 0;
                $unreadMessagesCount = 0;

                try {
                    if (Schema::hasTable('categories')) {
                        $navCategories = Category::active()
                            ->withCount(['activeProducts'])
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
                    'pendingBookingsCount' => $pendingBookingsCount,
                    'unreadMessagesCount' => $unreadMessagesCount,
                ];
            }

            $view->with($shared);
        });
    }
}

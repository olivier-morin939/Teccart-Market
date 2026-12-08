<?php

namespace App\Providers;

use App\Models\Message;
use App\Models\Offer;
use App\Models\User;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Gate::define('admin-panel', fn (User $user) => $user->isAdmin());
        Gate::define('trade', fn (User $user) => !$user->isAdmin());

        View::composer('partials.navbar', function ($view) {
            $showCounters = Auth::user() && !Auth::user()->isAdmin();
            $unreadMessageCount = $showCounters
                ? Message::where('receiver_id', Auth::id())->whereNull('read_at')->count()
                : 0;

            $view->with('unreadMessageCount', $unreadMessageCount);
            $view->with('unreadOfferCount', $showCounters ? Offer::unreadFor(Auth::id())->count() : 0);
        });
    }
}

<?php

namespace App\Providers;

use App\Models\Followup;
use App\Models\Inquiry;
use App\Models\ProjectType;
use App\Models\User;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
    }

    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {
        View::composer('*', function ($view) {
            $view->with('sidebarProjectTypes', ProjectType::all());
            $view->with('sidebarStatuses', Inquiry::STATUSES);
        });

        // The signed-in user, for the app shell and the dashboard greeting.
        View::composer(['layout.master', 'index'], function ($view) {
            static $user = false;
            if ($user === false) {
                $userId = session('user_id');
                $user = $userId ? User::find($userId) : null;
            }
            $view->with('currentUser', $user);
        });

        // Live counts for the sidebar and the phone tab bar.
        View::composer('layout.master', function ($view) {
            $view->with('navCounts', [
                'inquiries' => Inquiry::count(),
                'today' => Followup::whereDate('followup_date', now()->toDateString())->count(),
            ]);
        });

        // @assetVersion('css/app.css') prints the file's modified time, so
        // browsers cache assets until the file actually changes.
        \Illuminate\Support\Facades\Blade::directive('assetVersion', function ($expression) {
            return "<?php echo @filemtime(public_path($expression)) ?: '1'; ?>";
        });

        // Add custom blade directive for robust asset pathing across XAMPP and artisan serve
        \Illuminate\Support\Facades\Blade::directive('modernAsset', function ($expression) {
            return "<?php 
                \$path = $expression;
                \$entryDir = basename(dirname(\$_SERVER['SCRIPT_FILENAME']));
                \$isPublicRoot = (\$entryDir === 'public');
                echo asset(\$isPublicRoot ? \$path : 'public/' . \$path);
            ?>";
        });
    }
}

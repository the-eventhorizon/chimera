<?php

namespace App\Providers;

use App\Models\Page;
use App\Models\Setting;
use App\Models\Template;
use App\Models\Theme;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;

class CmsServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        if (!App::runningInConsole()) {
            $this->passDataToViews();
            $this->registerThemePaths();
        }
    }

    private function passDataToViews(): void
    {
        if (!Schema::hasTable('settings') || !Schema::hasTable('templates') || !Schema::hasTable('pages')) {
            return;
        }

        $settings = Setting::all();
        $templates = Template::all();
        $parents = Page::whereNull('parent_id')->with(['children', 'elements'])->get();
        View::share([
            'settings' => $settings,
            'parents' => $parents,
            'templates' => $templates,
        ]);
    }

    private function registerThemePaths(): void
    {
        if (!Schema::hasTable('themes')) {
            return;
        }

        $theme = Theme::getActiveTheme();
        Blade::anonymousComponentPath(resource_path('views/Frontend/themes/default/components'), 'default');
        if ($theme) {
            Blade::anonymousComponentPath(resource_path('views/Frontend/themes/'.$theme->slug.'/components'), $theme->slug);
        }
    }
}

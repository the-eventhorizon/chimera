<?php

namespace App\Providers;

use App\Models\Page;
use App\Models\Setting;
use App\Models\Template;
use Illuminate\Support\Facades\App;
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
        }
    }

    private function passDataToViews(): void
    {
        $settings = Setting::all();
        $templates = Template::all();
        $parents = Page::whereNull('parent_id')->with(['children', 'elements'])->get();
        View::share([
            'settings' => $settings,
            'parents' => $parents,
            'templates' => $templates,
        ]);
    }
}

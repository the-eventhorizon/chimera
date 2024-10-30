<?php

namespace App\Providers;

use App\Models\Page;
use App\Models\Setting;
use App\Models\Template;
use Illuminate\Support\Facades\App;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Str;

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
            $this->checkTemplateFiles();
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

    private function checkTemplateFiles(): void
    {
        $files = array_map(function ($file) {
            return Str::chopEnd(Str::afterLast($file, '/'), '.blade.php');
        }, glob(resource_path('views/templates/*.blade.php')));
        //dd($files);
        $templates = Template::all();
        $templateFiles = $templates->pluck('file')->toArray();
        $newFiles = array_diff($files, $templateFiles);
        foreach ($newFiles as $file) {
            $this->createTemplateFile($file);
        }
    }

    private function createTemplateFile(string $file): void
    {
        $name = Str::title(Str::replace('-', ' ', $file));
        Template::create([
            'name' => $name,
            'file' => $file,
        ]);
    }
}

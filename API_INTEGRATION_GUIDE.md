# Chimera CMS - API & Integration Guide

## Overview

Chimera CMS provides a comprehensive set of models and controllers for programmatic interaction. While full REST API endpoints are not exposed by default, you can easily add them or interact with models directly.

---

## Direct Model Interaction

### Pages

#### Get All Pages
```php
use App\Models\Page;

$pages = Page::all();
$pages = Page::with('children', 'elements', 'template')->get();
$pages = Page::where('is_active', true)->get();
$pages = Page::whereNull('parent_id')->with('children')->get();
```

#### Get Single Page
```php
$page = Page::find(1);
$page = Page::where('slug', 'about')->first();
$page = Page::findOrFail(1);
```

#### Create Page
```php
$page = Page::create([
    'title' => 'New Page',
    'slug' => 'new-page',  // Auto-generated, but can be overridden
    'parent_id' => null,
    'template_id' => 1,
    'is_active' => true,
    'protected' => false,
]);
```

#### Update Page
```php
$page->update([
    'title' => 'Updated Title',
    'is_active' => false,
]);

// Or
$page->title = 'New Title';
$page->save();
```

#### Delete Page
```php
$page->delete();
// Children and elements cascade-delete automatically
```

#### Get Page Hierarchy
```php
$page->parent;              // Get parent page
$page->children;            // Get child pages
$page->getAllParents();      // Get all ancestors as collection
$page->elements;            // Get page elements
```

---

### Templates

#### Get All Templates
```php
use App\Models\Template;

$templates = Template::all();
$templates = Template::where('theme_id', 1)->get();
$templates = Template::with('theme', 'pages')->get();
```

#### Get Single Template
```php
$template = Template::find(1);
$template = Template::where('file', 'blog-post')->first();
```

#### Create Template
```php
$template = Template::create([
    'name' => 'Blog Post',
    'file' => 'blog-post',
    'theme_id' => 1,
]);

// Manually create blade file
File::put(
    resource_path('views/Frontend/templates/blog-post.blade.php'),
    '<div>Your template here</div>'
);
```

#### Update Template
```php
$template->update([
    'name' => 'Updated Template',
]);

// If renaming file
$oldPath = resource_path('views/Frontend/templates/'.$template->file.'.blade.php');
$newPath = resource_path('views/Frontend/templates/new-name.blade.php');
File::move($oldPath, $newPath);

$template->update(['file' => 'new-name']);
```

#### Delete Template
```php
$file = resource_path('views/Frontend/templates/'.$template->file.'.blade.php');
File::delete($file);
$template->delete();
```

#### Get Template Relations
```php
$template->theme;           // Associated theme
$template->pages;           // Pages using this template
```

---

### Themes

#### Get All Themes
```php
use App\Models\Theme;

$themes = Theme::all();
$themes = Theme::where('active', true)->get();
$themes = Theme::with('templates')->get();
```

#### Get Single Theme
```php
$theme = Theme::find(1);
$theme = Theme::where('slug', 'modern')->first();
$theme = Theme::getActiveTheme();
```

#### Create Theme
```php
$theme = Theme::create([
    'name' => 'Modern',
    'description' => 'A modern theme',
    'author' => 'John Doe',
    'version' => '1.0.0',
    'slug' => 'modern',
    'active' => false,
]);

// Create directory structure
$themePath = resource_path('views/Frontend/themes/'.$theme->slug);
File::ensureDirectoryExists($themePath.'/components/layouts');
File::ensureDirectoryExists($themePath.'/templates');
```

#### Activate Theme
```php
// Deactivate all other themes
Theme::where('active', true)->update(['active' => false]);

// Activate this theme
$theme->update(['active' => true]);

// Update all pages to use theme's default template
$defaultTemplate = $theme->templates()->first();
Page::all()->each(function ($page) use ($defaultTemplate) {
    $page->template()->associate($defaultTemplate);
    $page->save();
});
```

#### Get Active Theme
```php
$activeTheme = Theme::getActiveTheme();
if ($activeTheme->isActive()) {
    echo "Theme is active";
}
```

#### Delete Theme
```php
File::deleteDirectory(resource_path('views/Frontend/themes/'.$theme->slug));
$theme->delete();
```

#### Get Theme Relations
```php
$theme->templates;          // Templates in this theme
```

---

### Elements

#### Get All Elements
```php
use App\Models\Element;

$elements = Element::all();
$elements = Element::where('page_id', 1)->get();
$elements = Element::with('contents', 'page')->get();
```

#### Get Single Element
```php
$element = Element::find(1);
$element = Element::where('name', 'Hero Section')->first();
```

#### Create Element
```php
$element = Element::create([
    'name' => 'Main Content',
    'type' => 'wysiwyg',
    'page_id' => 1,
    'order' => 0,
]);
```

#### Update Element
```php
$element->update([
    'name' => 'Section Title',
    'type' => 'plain-text',
    'order' => 1,
]);
```

#### Add Content to Element
```php
$element->contents()->create([
    'content' => '<h1>Welcome</h1>',
]);

// Or update latest content
$latestContent = $element->contents()->latest()->first();
$latestContent->update(['content' => 'New content']);
```

#### Delete Element
```php
$element->delete();
// Contents cascade-delete automatically
```

#### Get Element Relations
```php
$element->page;             // Parent page
$element->contents;         // Content versions
```

---

### Content

#### Get All Content
```php
use App\Models\Content;

$contents = Content::all();
$contents = Content::where('element_id', 1)->get();
$contents = Content::with('element')->get();
```

#### Get Single Content
```php
$content = Content::find(1);
$content = Content::where('element_id', 1)->latest()->first();
```

#### Create Content
```php
$content = Content::create([
    'content' => 'Your content here',
    'element_id' => 1,
]);
```

#### Update Content
```php
$content->update([
    'content' => 'Updated content',
]);
```

#### Delete Content
```php
$content->delete();
```

#### Get Content Relations
```php
$content->element;          // Parent element
```

---

### Users

#### Get All Users
```php
use App\Models\User;

$users = User::all();
$users = User::where('email', 'user@example.com')->first();
$users = User::paginate(15);
```

#### Get Single User
```php
$user = User::find(1);
$user = auth()->user();
```

#### Create User
```php
$user = User::create([
    'username' => 'johndoe',
    'email' => 'john@example.com',
    'password' => 'secure-password',  // Auto-hashed
]);
```

#### Update User
```php
$user->update([
    'email' => 'newemail@example.com',
]);

// Update password
$user->update(['password' => 'new-password']);
```

#### Delete User
```php
$user->delete();
```

#### Authenticate User
```php
Auth::login($user);
Auth::logout();
$user = Auth::user();
```

---

### Settings

#### Get All Settings
```php
use App\Models\Setting;

$settings = Setting::all();
$settings = Setting::pluck('value', 'slug');
```

#### Get Single Setting
```php
$setting = Setting::where('slug', 'site-title')->first();
$value = $setting->value ?? 'Default';
```

#### Create Setting
```php
$setting = Setting::create([
    'name' => 'Site Title',
    'slug' => 'site-title',
    'value' => 'My Awesome Site',
]);
```

#### Update Setting
```php
$setting->update(['value' => 'New Title']);

// Or find and update
Setting::where('slug', 'site-title')->update(['value' => 'New Title']);
```

#### Delete Setting
```php
$setting->delete();
```

#### Batch Get Settings
```php
$settings = Setting::all();
foreach ($settings as $setting) {
    config(['custom.'.$setting->slug => $setting->value]);
}
```

---

## Creating a REST API

### Generate API Routes

Create `routes/api.php`:
```php
<?php

use App\Http\Controllers\API\PageController;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->group(function () {
    Route::get('/pages', [PageController::class, 'index']);
    Route::get('/pages/{page}', [PageController::class, 'show']);
    Route::post('/pages', [PageController::class, 'store']);
    Route::put('/pages/{page}', [PageController::class, 'update']);
    Route::delete('/pages/{page}', [PageController::class, 'destroy']);
});
```

### Create API Controller

Create `app/Http/Controllers/API/PageController.php`:
```php
<?php

namespace App\Http\Controllers\API;

use App\Models\Page;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class PageController extends Controller
{
    public function index(): JsonResponse
    {
        $pages = Page::with('children', 'elements', 'template')
            ->whereNull('parent_id')
            ->get();
        
        return response()->json([
            'success' => true,
            'data' => $pages,
        ]);
    }

    public function show(Page $page): JsonResponse
    {
        $page->load('children', 'elements', 'template');
        
        return response()->json([
            'success' => true,
            'data' => $page,
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'title' => 'required|string',
            'template_id' => 'required|exists:templates,id',
            'parent_id' => 'nullable|exists:pages,id',
        ]);

        $page = Page::create($validated);

        return response()->json([
            'success' => true,
            'data' => $page,
        ], 201);
    }

    public function update(Request $request, Page $page): JsonResponse
    {
        $validated = $request->validate([
            'title' => 'string',
            'template_id' => 'exists:templates,id',
        ]);

        $page->update($validated);

        return response()->json([
            'success' => true,
            'data' => $page,
        ]);
    }

    public function destroy(Page $page): JsonResponse
    {
        $page->delete();

        return response()->json([
            'success' => true,
            'message' => 'Page deleted',
        ]);
    }
}
```

### API Response Format

**Success Response:**
```json
{
  "success": true,
  "data": {
    "id": 1,
    "title": "About Us",
    "slug": "about-us",
    "is_active": true,
    "protected": false,
    "template_id": 1,
    "created_at": "2024-01-01T00:00:00Z",
    "updated_at": "2024-01-01T00:00:00Z"
  }
}
```

**Error Response:**
```json
{
  "success": false,
  "message": "Validation failed",
  "errors": {
    "title": ["Title is required"]
  }
}
```

---

## Using Artisan Commands

### Create Database Records via Console

```bash
# Access tinker (interactive console)
php artisan tinker

# Create a page
>>> use App\Models\Page;
>>> $page = Page::create(['title' => 'New Page']);
>>> $page->id

# Get a page
>>> $page = Page::find(1);
>>> $page->title

# Create with relations
>>> use App\Models\Template;
>>> $template = Template::find(1);
>>> $page = Page::create(['title' => 'My Page', 'template_id' => $template->id]);

# Update
>>> $page->update(['is_active' => true]);

# Delete
>>> $page->delete();
```

---

## Querying Data

### Filters

```php
// Published pages only
$pages = Page::where('is_active', true)->get();

// Public pages
$pages = Page::where('protected', false)->get();

// Pages in hierarchy
$pages = Page::whereNull('parent_id')->get();  // Root pages
$pages = $page->children;                      // Child pages

// Order by
$pages = Page::orderBy('created_at', 'desc')->get();
$pages = Page::orderBy('title', 'asc')->get();
```

### Conditions

```php
// Multiple conditions
$pages = Page::where('is_active', true)
    ->where('protected', false)
    ->get();

// OR conditions
$pages = Page::where('is_active', true)
    ->orWhere('protected', false)
    ->get();

// IN condition
$pages = Page::whereIn('id', [1, 2, 3])->get();

// Like
$pages = Page::where('title', 'like', '%about%')->get();
```

### Aggregation

```php
$count = Page::count();
$latest = Page::latest()->first();
$oldest = Page::oldest()->first();
$first = Page::first();
$last = Page::latest()->first();
```

---

## Event Hooks

### Listen to Model Events

```php
namespace App\Observers;

use App\Models\Page;

class PageObserver
{
    public function created(Page $page)
    {
        // Fire notification
        Notification::send($users, new PageCreated($page));
    }

    public function updated(Page $page)
    {
        // Log change
        Log::info('Page updated', ['id' => $page->id]);
    }

    public function deleted(Page $page)
    {
        // Clean up files
        File::delete($page->getImagePath());
    }
}

// Register observer in service provider
Page::observe(PageObserver::class);
```

---

## Building Integrations

### Export Pages as JSON

```php
$pages = Page::with('elements', 'template')
    ->where('is_active', true)
    ->get();

$json = json_encode($pages, JSON_PRETTY_PRINT);
file_put_contents(storage_path('exports/pages.json'), $json);
```

### Import Pages from JSON

```php
$json = file_get_contents(storage_path('imports/pages.json'));
$data = json_decode($json, true);

foreach ($data as $pageData) {
    $page = Page::create([
        'title' => $pageData['title'],
        'template_id' => $pageData['template_id'] ?? 1,
    ]);
    
    foreach ($pageData['elements'] ?? [] as $elementData) {
        $element = $page->elements()->create([
            'name' => $elementData['name'],
            'type' => $elementData['type'],
        ]);
        
        if (isset($elementData['content'])) {
            $element->contents()->create([
                'content' => $elementData['content'],
            ]);
        }
    }
}
```

### Export to Static HTML

```php
$pages = Page::where('is_active', true)->get();

foreach ($pages as $page) {
    $view = view('Frontend.templates.'.$page->template->file, compact('page'));
    $html = $view->render();
    
    $path = public_path($page->getAllParents()->reverse()->pluck('slug')->implode('/') . '/' . $page->slug . '/index.html');
    File::ensureDirectoryExists(dirname($path));
    File::put($path, $html);
}
```

---

## Database Seeding

### Create Seeder

```bash
php artisan make:seeder SampleDataSeeder
```

### Example Seeder

```php
<?php

namespace Database\Seeders;

use App\Models\Page;
use App\Models\Template;
use App\Models\Theme;
use Illuminate\Database\Seeder;

class SampleDataSeeder extends Seeder
{
    public function run(): void
    {
        // Create theme
        $theme = Theme::create([
            'name' => 'Default',
            'description' => 'Default theme',
            'author' => 'Admin',
            'version' => '1.0.0',
            'slug' => 'default',
            'active' => true,
        ]);

        // Create template
        $template = Template::create([
            'name' => 'Default',
            'file' => 'default',
            'theme_id' => $theme->id,
        ]);

        // Create pages
        Page::create([
            'title' => 'Home',
            'template_id' => $template->id,
            'is_active' => true,
        ]);

        Page::create([
            'title' => 'About',
            'template_id' => $template->id,
            'is_active' => true,
        ]);
    }
}
```

### Run Seeder

```bash
php artisan db:seed --class=SampleDataSeeder
# or all seeders
php artisan db:seed
```

---

## External Integration Examples

### Webhook to External Service

```php
// In PageController
public function store(Request $request)
{
    $page = Page::create($request->validated());

    // Send webhook
    Http::post('https://external-api.com/pages', [
        'page_id' => $page->id,
        'title' => $page->title,
        'url' => route('frontend.'.$page->slug),
    ]);

    return redirect()->route('pages.index');
}
```

### Sync with External CMS

```php
// Command to sync
php artisan make:command SyncExternalCMS

// In SyncExternalCMS.php
public function handle()
{
    $externalPages = Http::get('https://external-api.com/pages')->json();

    foreach ($externalPages as $externalPage) {
        Page::updateOrCreate(
            ['slug' => Str::slug($externalPage['title'])],
            [
                'title' => $externalPage['title'],
                'template_id' => 1,
                'is_active' => $externalPage['published'],
            ]
        );
    }

    $this->info('Sync completed');
}
```

---

For more information on Laravel model interactions, visit the [Laravel Eloquent Documentation](https://laravel.com/docs/eloquent).


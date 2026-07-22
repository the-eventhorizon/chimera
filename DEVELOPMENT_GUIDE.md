# Chimera CMS - Architecture & Development Guide

## System Architecture

### MVC Architecture

Chimera CMS follows Laravel's Model-View-Controller architecture:

```
┌─────────────────────────────────────────┐
│           Routes (routes/)              │
│  - Incoming HTTP requests are routed    │
└────────────────┬────────────────────────┘
                 │
                 ▼
┌─────────────────────────────────────────┐
│      Controllers (app/Http/)            │
│  - Handle business logic                │
│  - Prepare data for views               │
└────────────────┬────────────────────────┘
                 │
        ┌────────┴────────┐
        ▼                 ▼
┌─────────────┐    ┌─────────────┐
│   Models    │    │    Views    │
│ (app/Models)│    │ (resources/)│
│ - Database  │    │ - Blade     │
│ - Logic     │    │ - HTML      │
└─────────────┘    └─────────────┘
```

### Data Flow

1. **Request** → Route
2. **Route** → Controller
3. **Controller** → Model (Database)
4. **Model** → Controller (Data)
5. **Controller** → View (Template)
6. **View** → Response (HTML/JSON)

---

## Core Models & Relationships

### Entity Relationship Diagram

```
                     ┌─────────┐
                     │  Theme  │
                     └────┬────┘
                          │
                          │ has many
                          ▼
                  ┌────────────────┐
                  │   Template     │
                  └────────┬───────┘
                           │
                           │ has many
                           ▼
            ┌──────────────────────────┐
            │        Page              │
            │ (Hierarchical)           │
            │ parent_id → self         │
            └────┬───────────────┬─────┘
                 │               │
          has many          has many
                 │               │
                 ▼               ▼
            ┌────────┐      ┌─────────┐
            │ Page   │      │ Element │
            │(child) │      │ (WYSIWYG)
            └────────┘      └────┬────┘
                                 │
                            has many
                                 │
                                 ▼
                            ┌─────────┐
                            │ Content │
                            └─────────┘

            ┌────────┐
            │  User  │
            │(Admin) │
            └────────┘

         ┌──────────────┐
         │   Setting    │
         │(Key-Value)   │
         └──────────────┘
```

---

## Model Deep Dive

### Page Model

**Location:** `app/Models/Page.php`

**Features:**
- Hierarchical structure via `parent_id`
- Automatic slug generation from title
- Cascade deletion of children and elements
- Scope ordering support

**Key Methods:**
```php
$page->parent()           // BelongsTo relationship
$page->children()         // HasMany relationship
$page->elements()         // HasMany relationship
$page->template()         // BelongsTo relationship
$page->getAllParents()    // Get all ancestors
$page->slug               // Get route key (slug)
```

**Fillable Fields:**
- `title` - Page title
- `slug` - URL slug (auto-generated)
- `parent_id` - Parent page ID
- `template_id` - Template ID
- `is_active` - Published flag
- `protected` - Auth required flag

### Template Model

**Location:** `app/Models/Template.php`

**Features:**
- Links pages to template files
- Associates with themes
- File-based template system

**Key Methods:**
```php
$template->pages()        // Pages using this template
$template->theme()        // Associated theme
$template->file           // Template filename (slug)
```

### Theme Model

**Location:** `app/Models/Theme.php`

**Features:**
- Multi-theme support
- Active theme management
- Automatic directory structure

**Key Methods:**
```php
$theme->templates()       // Related templates
$theme->isActive()        // Boolean check
Theme::getActiveTheme()   // Static get active
$theme->activate()        // Set as active
```

### Element Model

**Location:** `app/Models/Element.php`

**Features:**
- Content blocks within pages
- Multiple content versions
- Type-based rendering

**Key Methods:**
```php
$element->page()          // Parent page
$element->contents()      // Content versions
$element->type            // Element type
```

### Content Model

**Location:** `app/Models/Content.php`

**Features:**
- Stores actual content data
- Multiple versions per element
- Supports any content type

**Key Methods:**
```php
$content->element()       // Parent element
$content->content         // Content data
```

### User Model

**Location:** `app/Models/User.php`

**Features:**
- Laravel Authenticatable
- Password hashing
- Admin functionality

**Key Methods:**
```php
Auth::user()              // Get current user
$user->password           // Hashed password
```

### Setting Model

**Location:** `app/Models/Setting.php`

**Features:**
- Key-value configuration
- Site-wide settings
- Slug-based access

**Key Methods:**
```php
Setting::where('slug', 'site-name')->first()->value
```

---

## Controllers Breakdown

### PageController

**Methods:**
- `index()` - List all pages (hierarchical)
- `create()` - Create form
- `store(Request $request)` - Save new page
- `show(Page $page)` - Show page details & elements
- `edit(Page $page)` - Edit form
- `update(Request $request, Page $page)` - Update page
- `destroy(Page $page)` - Delete page

**Key Features:**
- Automatic slug generation
- Template creation support
- Element management
- Cascade deletion

### TemplateController

**Methods:**
- `index()` - List templates
- `create()` - Create form
- `store(Request $request)` - Save new template
- `show(Template $template)` - View template
- `edit(Template $template)` - Edit form
- `update(Request $request, Template $template)` - Update template
- `destroy(Template $template)` - Delete template

**Key Features:**
- File creation (Blade templates)
- File renaming on update
- File deletion on destroy

### ThemeController

**Methods:**
- `index()` - List themes
- `create()` - Create form
- `store(Request $request)` - Save new theme
- `show(Theme $theme)` - View theme
- `edit(Theme $theme)` - Edit form
- `update(Request $request, Theme $theme)` - Update theme
- `destroy(Theme $theme)` - Delete theme
- `activate(Theme $theme)` - Set as active

**Key Features:**
- Directory structure creation
- Template copying
- Automatic template record creation
- Page template updates

### ElementController

**Methods:**
- `create(Page $page)` - Create form
- `store(Request $request, Page $page)` - Save element
- `edit(Page $page, Element $element)` - Edit form
- `update(Request $request, Page $page, Element $element)` - Update
- `destroy(Page $page, Element $element)` - Delete

**Key Features:**
- Page validation
- Content creation
- Content updates

### UserController

**Methods:**
- `index()` - List users
- `create()` - Create form
- `store(Request $request)` - Save user
- `show(User $user)` - View user
- `edit(User $user)` - Edit form
- `update(Request $request, User $user)` - Update user
- `destroy(User $user)` - Delete user

**Key Features:**
- Unique validation
- Password confirmation
- Self-deletion prevention

### SettingController

**Methods:**
- `index()` - List settings
- `store(Request $request)` - Create setting
- `update(Request $request)` - Update settings

**Key Features:**
- Batch updates
- Slug auto-generation
- Dynamic setting addition

---

## Route Structure

### Authentication Routes (`routes/chimera/auth.php`)
```php
GET    /login                    → LoginController@index
POST   /login                    → LoginController@login
GET    /register                 → RegisterController@index
POST   /register                 → RegisterController@register
DELETE /logout                   → LoginController@logout
```

### Page Routes (`routes/chimera/page.php`)
```php
GET    /pages                    → PageController@index
GET    /pages/create             → PageController@create
POST   /pages                    → PageController@store
GET    /pages/{page}             → PageController@show
GET    /pages/{page}/edit        → PageController@edit
PUT    /pages/{page}             → PageController@update
DELETE /pages/{page}             → PageController@destroy
```

### Template Routes (`routes/chimera/template.php`)
```php
GET    /templates                → TemplateController@index
GET    /templates/create         → TemplateController@create
POST   /templates                → TemplateController@store
GET    /templates/{template}     → TemplateController@show
GET    /templates/{template}/edit→ TemplateController@edit
PUT    /templates/{template}     → TemplateController@update
DELETE /templates/{template}     → TemplateController@destroy
```

### Theme Routes (`routes/chimera/theme.php`)
```php
GET    /themes                   → ThemeController@index
GET    /themes/create            → ThemeController@create
POST   /themes                   → ThemeController@store
GET    /themes/{theme}           → ThemeController@show
GET    /themes/{theme}/edit      → ThemeController@edit
PATCH  /themes/{theme}           → ThemeController@update
DELETE /themes/{theme}           → ThemeController@destroy
PATCH  /themes/{theme}/activate  → ThemeController@activate
```

### Frontend Routes (`routes/chimera/frontend.php`)
Dynamically generated from pages:
```php
GET    /{page-slug}              → FrontendController@show
GET    /{parent}/{child}         → FrontendController@show
```

---

## Creating Custom Features

### Add a Custom Model

```php
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CustomModel extends Model
{
    protected $fillable = ['name', 'description'];
    
    // Define relationships
    public function pages()
    {
        return $this->hasMany(Page::class);
    }
}
```

### Add a Custom Controller

```php
<?php

namespace App\Http\Controllers;

use App\Models\CustomModel;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class CustomController extends Controller
{
    public function index(): View
    {
        $items = CustomModel::all();
        return view('custom.index', compact('items'));
    }

    public function create(): View
    {
        return view('custom.create');
    }

    public function store(Request $request): RedirectResponse
    {
        CustomModel::create($request->validated());
        return redirect()->route('custom.index');
    }
}
```

### Add Custom Routes

Create `routes/chimera/custom.php`:
```php
<?php

use App\Http\Controllers\CustomController;
use Illuminate\Support\Facades\Route;

Route::middleware('auth')->group(function () {
    Route::resource('custom', CustomController::class);
});
```

Register in `app/Chimera/Chimera.php`:
```php
require base_path('routes/chimera/custom.php');
```

### Add Custom Views

Create view at `resources/views/custom/index.blade.php`:
```blade
<x-layouts.app>
    <x-slot:title>
        | Custom Items
    </x-slot>

    @foreach($items as $item)
        <div>{{ $item->name }}</div>
    @endforeach
</x-layouts.app>
```

---

## Database Migrations

### Creating a Migration

```bash
php artisan make:migration create_custom_table
```

### Example Migration

```php
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('custom', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->text('description')->nullable();
            $table->foreignId('page_id')->constrained()->cascadeOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('custom');
    }
};
```

### Running Migrations

```bash
php artisan migrate              # Run all pending
php artisan migrate:rollback     # Undo last batch
php artisan migrate:reset        # Reset all
php artisan migrate:refresh      # Rollback and rerun
```

---

## View Components

### Creating a Component

```bash
php artisan make:component MyComponent
```

### Example Component

```blade
<!-- resources/views/components/my-component.blade.php -->
@props(['title', 'description'])

<div class="card">
    <h3>{{ $title }}</h3>
    <p>{{ $description }}</p>
    {{ $slot }}
</div>
```

### Using a Component

```blade
<x-my-component 
    title="Hello" 
    description="World"
>
    Extra content here
</x-my-component>
```

---

## Middleware & Policies

### Auth Middleware

Applied to all admin routes:
```php
Route::middleware('auth')->group(function () {
    // Protected routes
});
```

### Creating a Policy

```bash
php artisan make:policy PagePolicy --model=Page
```

### Example Policy

```php
<?php

namespace App\Policies;

use App\Models\Page;
use App\Models\User;

class PagePolicy
{
    public function view(User $user, Page $page): bool
    {
        return true; // Everyone can view
    }

    public function create(User $user): bool
    {
        return true; // Everyone can create
    }

    public function update(User $user, Page $page): bool
    {
        return $user->id === 1; // Only admin
    }
}
```

---

## Validation

### Page Validation Example

```php
$validated = $request->validate([
    'title' => 'required|string|max:255',
    'parent' => 'nullable|exists:pages,id',
    'template' => 'required|exists:templates,id',
    'is_active' => 'boolean',
    'protected' => 'boolean',
]);
```

### Custom Validation Rules

```php
$request->validate([
    'email' => 'required|email|unique:users,email,'.$user->id,
]);
```

---

## Event Listeners

### Boot Methods in Models

```php
class Page extends Model
{
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($page) {
            // Before creating
        });

        static::created(function ($page) {
            // After created
        });

        static::updating(function ($page) {
            // Before updating
        });

        static::updated(function ($page) {
            // After updated
        });

        static::deleting(function ($page) {
            // Before deleting
        });

        static::deleted(function ($page) {
            // After deleted
        });
    }
}
```

---

## Debugging

### Using dd() & dump()

```php
// Dump and die
dd($page);

// Dump only
dump($page);
```

### Logging

```php
use Illuminate\Support\Facades\Log;

Log::info('Page created', ['id' => $page->id]);
Log::warning('Unusual activity', ['user' => auth()->id()]);
Log::error('Something went wrong', ['error' => $e->getMessage()]);
```

### Query Debugging

```php
DB::listen(function ($query) {
    Log::debug($query->sql, $query->bindings);
});
```

---

## Performance Tips

### Eager Loading

```php
// Bad - N+1 problem
$pages = Page::all();
foreach ($pages as $page) {
    echo $page->template->name;
}

// Good - eager loading
$pages = Page::with('template', 'elements')->get();
```

### Caching

```php
$pages = Cache::remember('pages', 3600, function () {
    return Page::with('children', 'elements')->get();
});
```

### Pagination

```php
$pages = Page::paginate(15);
```

---

## Testing

### Create a Test

```bash
php artisan make:test PageTest
```

### Example Test

```php
<?php

namespace Tests\Feature;

use App\Models\Page;
use Tests\TestCase;

class PageTest extends TestCase
{
    public function test_can_create_page()
    {
        $response = $this->post('/pages', [
            'title' => 'Test Page',
            'template_id' => 1,
        ]);

        $this->assertDatabaseHas('pages', [
            'title' => 'Test Page',
        ]);
    }
}
```

### Running Tests

```bash
php artisan test
php artisan test --filter=PageTest
```

---

## Best Practices

1. **Use Models** - Always interact with database through models
2. **Validation** - Always validate user input
3. **Error Handling** - Use try-catch for error-prone code
4. **Logging** - Log important events
5. **Caching** - Cache frequently accessed data
6. **Eager Loading** - Prevent N+1 queries
7. **Policy Authorization** - Use policies for auth
8. **Comments** - Document complex logic
9. **DRY** - Don't repeat yourself
10. **Testing** - Write tests for critical paths

---

For more information, refer to:
- [Laravel Documentation](https://laravel.com/docs)
- [Laravel Best Practices](https://laravel.com/docs/best-practices)


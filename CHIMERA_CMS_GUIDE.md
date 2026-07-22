# Chimera CMS - Complete Guide

## Overview

Chimera CMS is a powerful, Laravel-based content management system designed with a hierarchical architecture for managing pages, templates, themes, and content. It provides a complete admin dashboard with role-based access control for managing all aspects of your website.

## Architecture Overview

### Key Features

✅ **Multi-level Page Hierarchy** - Create parent/child page relationships for organized content structure  
✅ **Template Management** - Create and manage multiple page templates  
✅ **Theme System** - Switch between themes and manage theme templates  
✅ **Elements & Content** - Add multiple elements (WYSIWYG, text, images, etc.) to pages  
✅ **User Management** - Create and manage admin users  
✅ **Settings Management** - Configure site-wide settings  
✅ **Protected Pages** - Mark pages as public or protected (authentication required)  
✅ **Dynamic Frontend Routes** - Automatic route generation based on page hierarchy  
✅ **RESTful API** - JSON API for content manipulation  

## Project Structure

```
chimera/
├── app/
│   ├── Chimera/
│   │   └── Chimera.php                    # CMS Bootstrap class
│   ├── Http/
│   │   └── Controllers/
│   │       ├── HomeController.php         # Dashboard and admin home
│   │       ├── PageController.php         # Page CRUD operations
│   │       ├── TemplateController.php     # Template management
│   │       ├── ThemeController.php        # Theme management
│   │       ├── ElementController.php      # Page element management
│   │       ├── ContentController.php      # Element content (JSON API)
│   │       ├── UserController.php         # User management
│   │       ├── SettingController.php      # Settings management
│   │       ├── LoginController.php        # Authentication
│   │       ├── RegisterController.php     # User registration
│   │       └── FrontendController.php     # Frontend page rendering
│   └── Models/
│       ├── Page.php                       # Page model with hierarchy
│       ├── Template.php                   # Template model
│       ├── Theme.php                      # Theme model
│       ├── Element.php                    # Page element model
│       ├── Content.php                    # Element content model
│       ├── Setting.php                    # Site settings model
│       └── User.php                       # User model
├── database/
│   ├── migrations/                        # Database schema
│   ├── factories/                         # Model factories for testing
│   └── seeders/                           # Database seeders
├── resources/
│   ├── views/
│   │   ├── components/
│   │   │   ├── layouts/
│   │   │   │   ├── app.blade.php         # Main admin layout
│   │   │   │   └── auth.blade.php        # Auth page layout
│   │   │   ├── buttons/                  # Button components
│   │   │   ├── links/                    # Link components
│   │   │   ├── modals/                   # Modal components
│   │   │   ├── svgs/                     # SVG icons
│   │   │   └── *.blade.php               # Other components
│   │   ├── pages/                        # Page management views
│   │   ├── templates/                    # Template management views
│   │   ├── themes/                       # Theme management views
│   │   ├── elements/                     # Element management views
│   │   ├── users/                        # User management views
│   │   ├── settings/                     # Settings views
│   │   ├── dashboard.blade.php           # Main dashboard
│   │   ├── login.blade.php               # Login page
│   │   └── register.blade.php            # Registration page
│   ├── js/                               # JavaScript files
│   └── css/                              # CSS files
├── routes/
│   ├── web.php                           # Main routes file
│   └── chimera/
│       ├── auth.php                      # Authentication routes
│       ├── home.php                      # Dashboard routes
│       ├── page.php                      # Page management routes
│       ├── template.php                  # Template management routes
│       ├── theme.php                     # Theme management routes
│       ├── element.php                   # Element management routes
│       ├── user.php                      # User management routes
│       ├── setting.php                   # Settings routes
│       └── frontend.php                  # Frontend routes (dynamically generated)
├── config/                               # Laravel configuration files
├── bootstrap/                            # Application bootstrap
├── public/                               # Public assets
├── storage/                              # Cache and logs
└── tests/                                # Test files
```

## Database Schema

### Tables Overview

#### `pages`
- `id` - Primary key
- `title` - Page title (used for generation of slug)
- `slug` - URL-friendly page identifier (auto-generated from title)
- `parent_id` - Foreign key for parent page (creates hierarchy)
- `template_id` - Foreign key to selected template
- `is_active` - Boolean flag for published status
- `protected` - Boolean flag for authentication requirement
- `timestamps` - Created and updated timestamps

#### `templates`
- `id` - Primary key
- `name` - Template display name
- `file` - Filename of template blade file
- `theme_id` - Foreign key to associated theme
- `timestamps`

#### `themes`
- `id` - Primary key
- `name` - Theme name
- `description` - Theme description
- `author` - Theme author
- `version` - Theme version
- `slug` - URL-friendly theme identifier
- `active` - Boolean flag for active theme
- `timestamps`

#### `elements`
- `id` - Primary key
- `name` - Element name/label
- `type` - Element type (wysiwyg, plain-text, heading, image, list, table)
- `page_id` - Foreign key to parent page
- `order` - Display order
- `timestamps`

#### `contents`
- `id` - Primary key
- `title` - Content title (optional)
- `body` - Content body
- `content` - Content data
- `element_id` - Foreign key to parent element
- `timestamps`

#### `users`
- `id` - Primary key
- `username` - Unique username
- `email` - Unique email address
- `password` - Hashed password
- `timestamps`

#### `settings`
- `id` - Primary key
- `name` - Setting name
- `slug` - URL-friendly setting identifier
- `value` - Setting value
- `timestamps`

## Setup Instructions

### 1. Prerequisites
- PHP 8.2 or higher
- MySQL/PostgreSQL database
- Composer
- Node.js and npm

### 2. Installation

```bash
# Clone or navigate to the project
cd /home/liz/code/chimera

# Install PHP dependencies
composer install

# Install Node dependencies
npm install

# Generate application key
php artisan key:generate

# Create .env file (if not exists)
cp .env.example .env

# Configure database in .env
# DB_CONNECTION=mysql
# DB_HOST=127.0.0.1
# DB_PORT=3306
# DB_DATABASE=chimera
# DB_USERNAME=root
# DB_PASSWORD=password
```

### 3. Database Setup

```bash
# Run migrations
php artisan migrate

# (Optional) Seed the database with sample data
php artisan db:seed
```

### 4. Build Frontend Assets

```bash
# Development build with watch mode
npm run dev

# Production build
npm run build
```

### 5. Start the Development Server

```bash
# Start Laravel development server
php artisan serve

# In another terminal, start Vite dev server (if not running)
npm run dev

# Access the application
# Navigate to http://localhost:8000
```

## User Guide

### Admin Dashboard

The admin dashboard (`/dashboard`) provides quick access to all CMS functions:

- **Users** - Manage admin accounts
- **Pages** - Create and manage website pages
- **Templates** - Create and manage page templates
- **Themes** - Switch and manage themes
- **Settings** - Configure site settings
- **Media** - Manage media files (stub)
- **Logs** - View application logs
- **Activity** - Track user activity
- **Reports** - Generate reports
- **Help** - Access documentation

### Managing Pages

#### Create a Page

1. Navigate to **Pages** → **Create Page**
2. Enter page **Title** (slug auto-generates from title)
3. Select optional **Parent Page** for hierarchy
4. Choose or create a **Template**
5. Click **Create**

#### Edit a Page

1. Navigate to **Pages**
2. Click on the page to view details
3. Click **Edit Page**
4. Modify title, parent, or template
5. Add **Elements** (WYSIWYG content blocks)
6. Click **Update**

#### Page Elements

Elements are content blocks within a page. Each element has:
- **Name** - Identifier for the element
- **Type** - Content type (wysiwyg, plain-text, heading, image, list, table)
- **Content** - The actual content data

#### Publish/Protect Pages

- **is_active** - Toggle to publish/unpublish page
- **protected** - Toggle to require authentication for access

### Managing Templates

#### Create a Template

1. Navigate to **Templates** → **Create Template**
2. Enter **Name** for the template
3. Click **Create**
4. A Blade template file is automatically created at `resources/views/Frontend/templates/{slug}.blade.php`

#### Edit a Template

1. Navigate to **Templates**
2. Click on a template to view
3. Click **Edit** to modify the name
4. Edit the template file directly in your IDE:
   - Path: `resources/views/Frontend/templates/{slug}.blade.php`
   - The `$page` variable is available in templates
   - Access page elements via: `$page->elements`

### Managing Themes

#### Create a Theme

1. Navigate to **Themes** → **New Theme**
2. Fill in:
   - **Title** - Theme name
   - **Description** - Theme description
   - **Author** - Theme author
   - **Version** - Theme version (e.g., 1.0.0)
3. Click **Create**

The system automatically:
- Creates a directory structure
- Copies default templates to the theme
- Creates template records

#### Activate a Theme

1. Navigate to **Themes**
2. Click **Activate** button on the theme
3. All pages are automatically assigned the theme's default template

#### Theme Structure

```
resources/views/Frontend/themes/{slug}/
├── components/
│   └── layouts/
│       └── app.blade.php
└── templates/
    └── default.blade.php
```

### Managing Users

#### Create a User

1. Navigate to **Users** → **Create User**
2. Enter:
   - **Username** - Unique username
   - **Email** - Unique email address
   - **Password** - Secure password (min 8 characters)
   - **Confirm Password** - Password confirmation
3. Click **Create**

#### Edit a User

1. Navigate to **Users**
2. Click on a user
3. Click **Edit**
4. Modify fields (password is optional)
5. Click **Update**

### Managing Settings

#### Add/Edit Settings

1. Navigate to **Settings**
2. Existing settings are displayed as form fields
3. Modify values
4. Click **Save**

#### Add New Setting

1. Click **New Setting** button
2. Enter **Name** and **Value**
3. Setting slug auto-generates from name
4. The setting is now available globally

Access settings in code:
```php
$value = Setting::where('slug', 'setting-name')->first()?->value;
```

## API Reference

### Content Endpoints

All API endpoints return JSON responses.

#### Store Content

**POST** `/api/content`

```json
{
  "content": "Content here",
  "element_id": 1
}
```

Response:
```json
{
  "id": 1,
  "content": "Content here",
  "element_id": 1,
  "created_at": "2024-01-01T00:00:00Z",
  "updated_at": "2024-01-01T00:00:00Z"
}
```

### Model Relationships

#### Page Model
```php
$page->parent()          // BelongsTo: Parent Page
$page->children()        // HasMany: Child Pages
$page->elements()        // HasMany: Page Elements
$page->template()        // BelongsTo: Template
$page->getAllParents()   // Collection: All parent pages (hierarchy)
```

#### Template Model
```php
$template->pages()       // HasMany: Pages using this template
$template->theme()       // BelongsTo: Associated Theme
```

#### Theme Model
```php
$theme->templates()      // HasMany: Theme templates
$theme->isActive()       // Boolean: Is this theme active?
Theme::getActiveTheme()  // Static: Get currently active theme
```

#### Element Model
```php
$element->page()         // BelongsTo: Parent Page
$element->contents()     // HasMany: Element contents
```

#### Content Model
```php
$content->element()      // BelongsTo: Parent Element
```

## Frontend Integration

### Dynamic Route Generation

The CMS automatically generates routes based on your page hierarchy.

#### Route Generation

- **Single-level page**: `/about` → `frontend.about`
- **Multi-level page**: `/products/electronics` → `frontend.electronics`
- **Protected page**: Only accessible to authenticated users

#### Page Structure Example

```
Home (root - published)
├── About (published)
├── Products (published)
│   ├── Electronics (published)
│   └── Furniture (published)
└── Contact (draft)
```

Generated routes:
- `/` → Home page
- `/about` → About page
- `/products/electronics` → Electronics page
- `/products/furniture` → Furniture page
- Contact page is not routed (draft)
- Protected pages require authentication

### Template Variables

In your Blade templates, the following variables are available:

```php
$page           // Current page model instance
$page->title    // Page title
$page->slug     // Page slug
$page->elements // Collection of page elements
$page->children // Child pages
$page->parent   // Parent page
```

### Rendering Page Elements

```blade
@foreach($page->elements as $element)
    <div class="element element-{{ $element->type }}">
        <h3>{{ $element->name }}</h3>
        @foreach($element->contents as $content)
            <div class="content">
                {!! $content->content !!}
            </div>
        @endforeach
    </div>
@endforeach
```

## Frontend Display

### Default Frontend

When a user accesses a page URL on the frontend:

1. The `FrontendController` intercepts the request
2. Finds the page by slug
3. Retrieves the page's associated template
4. Looks for theme-specific template first
5. Falls back to default template if not found
6. Renders the template with the page data

### Example: Creating a Custom Theme

1. Create theme "Modern" via dashboard
2. Theme structure is created automatically
3. Edit `resources/views/Frontend/themes/modern/templates/default.blade.php`

```blade
<x-layouts.app>
    <x-slot:title>
        | {{ $page->title }}
    </x-slot>

    <article class="page-content">
        <h1>{{ $page->title }}</h1>
        
        @foreach($page->elements as $element)
            <section class="element element-{{ $element->type }}">
                <h2>{{ $element->name }}</h2>
                @foreach($element->contents as $content)
                    <div class="element-content">
                        {!! $content->content !!}
                    </div>
                @endforeach
            </section>
        @endforeach
    </article>
</x-layouts.app>
```

## Component Library

The CMS includes a comprehensive Blade component library:

### Layout Components

- `<x-layouts.app>` - Main admin layout with sidebar
- `<x-layouts.auth>` - Authentication page layout

### UI Components

- `<x-buttons.chimera-full>` - Full-width button
- `<x-buttons.chimera-outline>` - Outline button
- `<x-buttons.chimera-dark-full>` - Dark full-width button
- `<x-buttons.chimera-light-outline>` - Light outline button
- `<x-links.edit>` - Edit link with icon
- `<x-list-item>` - List item component
- `<x-col>` - Column/card component

### Complex Components

- `<x-page-item>` - Hierarchical page list item
- `<x-template-item>` - Template list item
- `<x-theme-item>` - Theme list item

## Advanced Configuration

### Custom Element Types

To add custom element types, edit the element creation form in `resources/views/elements/create.blade.php`:

```blade
<option value="custom-type">Custom Type</option>
```

### Template File Location

- **Default templates**: `resources/views/Frontend/templates/`
- **Theme templates**: `resources/views/Frontend/themes/{slug}/templates/`

### Using Scopes

Pages include an `OrderScope` that automatically sorts pages by order:

```php
$pages = Page::all(); // Already ordered
```

## Troubleshooting

### 404 Pages Not Found

- Ensure page is **published** (is_active = 1)
- Check that the page slug is correct
- Verify the template exists

### Template Not Rendering

- Check template file exists at the specified path
- Verify template filename matches the database record
- Check for syntax errors in the Blade template

### Theme Not Applying

- Ensure theme is marked as **active**
- Verify theme structure exists
- Check template files in theme directory

### Missing Page Elements

- Verify elements are created for the page
- Check that at least one content record exists for each element
- Confirm element type is valid

## Development

### Creating Custom Controllers

```php
<?php

namespace App\Http\Controllers;

use App\Models\Page;
use Illuminate\View\View;

class CustomController extends Controller
{
    public function index(): View
    {
        $pages = Page::all();
        return view('custom.index', compact('pages'));
    }
}
```

### Adding Custom Routes

Edit `routes/chimera/custom.php`:

```php
<?php

use App\Http\Controllers\CustomController;
use Illuminate\Support\Facades\Route;

Route::middleware('auth')->group(function () {
    Route::get('/custom', [CustomController::class, 'index'])->name('custom.index');
});
```

Then include in `app/Chimera/Chimera.php`:

```php
require base_path('routes/chimera/custom.php');
```

### Running Tests

```bash
php artisan test
```

## Security

### Authentication

The CMS uses Laravel's built-in authentication system. All admin routes require authentication.

### Authorization

Extend authorization with policies:

```php
// app/Policies/PagePolicy.php
public function update(User $user, Page $page): bool
{
    return $user->isAdmin();
}
```

### CSRF Protection

All forms automatically include CSRF tokens via Laravel's CSRF middleware.

## Performance Optimization

### Eager Loading

For pages with many relationships:

```php
$pages = Page::with('children', 'elements', 'template', 'theme')->get();
```

### Caching

Cache frequently accessed settings:

```php
$setting = Cache::remember('setting.name', 3600, function () {
    return Setting::where('slug', 'name')->first();
});
```

## Deployment

### Production Build

```bash
# Install dependencies
composer install --optimize-autoloader --no-dev
npm ci --omit=dev

# Build assets
npm run build

# Run migrations
php artisan migrate --force

# Clear caches
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

### Environment Variables

Key `.env` variables for production:

```env
APP_ENV=production
APP_DEBUG=false
APP_URL=https://your-domain.com
DB_CONNECTION=mysql
DB_HOST=your-host
DB_DATABASE=chimera_db
DB_USERNAME=db_user
DB_PASSWORD=db_password
CACHE_DRIVER=redis
SESSION_DRIVER=cookie
```

## Support

For more information or to report issues, refer to the Laravel documentation at https://laravel.com/docs

## License

This CMS is provided as-is for development and educational purposes.

---

**Last Updated**: July 2026  
**Version**: 1.0.0  
**Laravel Version**: 11.x  


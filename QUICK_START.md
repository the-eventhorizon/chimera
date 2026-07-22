# Chimera CMS - Quick Start Guide

## 5-Minute Setup

### Step 1: Environment Setup
```bash
cd /home/liz/code/chimera

# Copy environment file
cp .env.example .env

# Generate app key
php artisan key:generate
```

### Step 2: Database Configuration
Edit `.env`:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=chimera
DB_USERNAME=root
DB_PASSWORD=
```

Create the database (if not exists):
```bash
mysql -u root -e "CREATE DATABASE chimera CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
```

### Step 3: Install Dependencies
```bash
composer install
npm install
```

### Step 4: Run Migrations
```bash
php artisan migrate
```

### Step 5: Start Development Servers
**Terminal 1:**
```bash
php artisan serve
```

**Terminal 2:**
```bash
npm run dev
```

### Step 6: Access the Application
- **Admin**: http://localhost:8000
- **Register**: Create a new admin account at `/register`
- **Dashboard**: Access at `/dashboard` after login

---

## Common Tasks

### Create a Page

```
1. Dashboard → Pages → Create Page
2. Enter title (e.g., "About Us")
3. Select template (or create new)
4. Click Create
5. Edit page to add elements
```

### Add Content to a Page

```
1. Navigate to Pages → Select page → Click "Show"
2. Click "Add Element"
3. Fill in:
   - Name: "Section Title"
   - Type: "WYSIWYG" (or other type)
   - Content: Your content
4. Click "Create"
```

### Create a Theme

```
1. Dashboard → Themes → New Theme
2. Fill in theme details
3. Click Create
4. Edit theme templates at: resources/views/Frontend/themes/{slug}/
5. Activate theme
```

### Publish a Page

```
1. Edit page
2. Set "is_active" to true
3. Set "protected" to false (for public pages)
4. Page is now accessible at frontend URL
```

---

## File Locations

### Templates
```
Default: resources/views/Frontend/templates/
Theme: resources/views/Frontend/themes/{slug}/templates/
```

### Admin Views
```
resources/views/pages/
resources/views/templates/
resources/views/themes/
resources/views/users/
resources/views/settings/
```

### Controllers
```
app/Http/Controllers/PageController.php
app/Http/Controllers/TemplateController.php
app/Http/Controllers/ThemeController.php
app/Http/Controllers/UserController.php
```

---

## API Endpoints

### Get All Pages
```php
GET /api/pages
```

### Create Content
```php
POST /api/content
{
  "content": "Your content",
  "element_id": 1
}
```

---

## Database Models

### Creating Records Programmatically

**Create a Page:**
```php
$page = Page::create([
    'title' => 'My Page',
    'parent_id' => null,
    'template_id' => 1,
    'is_active' => true,
    'protected' => false,
]);
```

**Add Element to Page:**
```php
$element = Element::create([
    'name' => 'Hero Section',
    'type' => 'wysiwyg',
    'page_id' => $page->id,
]);

$element->contents()->create([
    'content' => '<h1>Welcome</h1>',
]);
```

**Create Template:**
```php
$template = Template::create([
    'name' => 'Blog Post',
    'file' => 'blog-post',
    'theme_id' => 1,
]);
```

---

## Key Routes

| Path | Purpose |
|------|---------|
| `/` | Home page |
| `/login` | Admin login |
| `/register` | Admin registration |
| `/dashboard` | Admin dashboard |
| `/pages` | Page management |
| `/templates` | Template management |
| `/themes` | Theme management |
| `/users` | User management |
| `/settings` | Settings |

---

## Troubleshooting

### "Class not found" Error
```bash
composer dump-autoload
```

### Missing Assets
```bash
npm run build
# or for development
npm run dev
```

### Database Connection Error
```bash
# Check .env database settings
# Ensure MySQL is running
# Verify database exists
php artisan migrate
```

### 404 Pages Not Working
- Ensure pages are published (is_active = 1)
- Check page slug is correct
- Verify template exists

---

## Next Steps

1. Create your first page
2. Create a custom template
3. Add content elements to pages
4. Customize the frontend template
5. Add settings for your site
6. Create additional admin users

---

For detailed documentation, see `CHIMERA_CMS_GUIDE.md`


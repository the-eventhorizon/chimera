# Chimera CMS - Feature Checklist & Testing Guide

## Installation Checklist

- [ ] Clone/download project
- [ ] Run `composer install`
- [ ] Run `npm install`
- [ ] Copy `.env.example` to `.env`
- [ ] Run `php artisan key:generate`
- [ ] Configure database in `.env`
- [ ] Run `php artisan migrate`
- [ ] Run `npm run dev` (in separate terminal)
- [ ] Run `php artisan serve`
- [ ] Access http://localhost:8000

## Authentication Testing

### User Registration
- [ ] Navigate to `/register`
- [ ] Fill in valid username, email, password
- [ ] Create account successfully
- [ ] Redirect to dashboard
- [ ] Can logout successfully

### User Login
- [ ] Logout current user
- [ ] Navigate to `/login`
- [ ] Enter valid credentials
- [ ] Login successful and redirected to dashboard
- [ ] Try invalid credentials - see error message

### Dashboard Access
- [ ] Dashboard visible when authenticated
- [ ] Cannot access dashboard when not authenticated (redirect to login)
- [ ] Sidebar visible for authenticated users
- [ ] Navbar shows logout button

## Page Management Testing

### Create Page
- [ ] Navigate to Pages → Create Page
- [ ] Enter title "Test Page"
- [ ] Slug auto-generates correctly
- [ ] Select or create template
- [ ] Click Create
- [ ] Redirected to Pages list
- [ ] New page appears in list

### View Page Details
- [ ] Click on created page
- [ ] Page title displays correctly
- [ ] Can see "Edit Page" button
- [ ] Can see "Add Element" button
- [ ] Elements list is empty (for new page)

### Edit Page
- [ ] Click "Edit Page"
- [ ] Modify title
- [ ] Update successfully
- [ ] Changes reflected in page list

### Page Hierarchy
- [ ] Create parent page "Products"
- [ ] Create child page "Electronics" with parent "Products"
- [ ] Parent page shows children in hierarchy
- [ ] Slug includes parent: `/products/electronics`
- [ ] Delete parent cascades to children (optional test)

### Publish/Draft Pages
- [ ] Create unpublished page
- [ ] Slug works but page 404s on frontend
- [ ] Publish page (set is_active = true)
- [ ] Frontend page accessible
- [ ] Unpublish again (set is_active = false)
- [ ] Frontend 404s again

### Protected Pages
- [ ] Create public page (protected = false)
- [ ] Frontend accessible without login
- [ ] Create protected page (protected = true)
- [ ] Frontend accessible only when logged in
- [ ] Logout and try accessing - redirect to login

## Template Management Testing

### Create Template
- [ ] Navigate to Templates → Create Template
- [ ] Enter name "Blog Post"
- [ ] Click Create
- [ ] Blade file created at `resources/views/Frontend/templates/blog-post.blade.php`
- [ ] File contains default content

### View Template
- [ ] Click on template in list
- [ ] Template name displays
- [ ] File path shows correctly
- [ ] Can see Edit and Back buttons

### Edit Template
- [ ] Click Edit on template
- [ ] Change name to "Article"
- [ ] File renamed correctly
- [ ] Database updated
- [ ] View still works with new name

### Delete Template
- [ ] Create test template "Delete Me"
- [ ] Delete template
- [ ] Blade file removed from filesystem
- [ ] Database record removed
- [ ] Not in template list

### Use Template for Page
- [ ] Create page with specific template
- [ ] Check page.template_id matches
- [ ] Edit page blade template
- [ ] Changes visible on frontend

## Theme Management Testing

### Create Theme
- [ ] Navigate to Themes → New Theme
- [ ] Fill in all fields:
  - Name: "Modern Design"
  - Description: "Modern theme"
  - Author: "Test"
  - Version: "1.0.0"
- [ ] Click Create
- [ ] Directory structure created at `resources/views/Frontend/themes/modern-design/`
- [ ] Templates folder created
- [ ] Default template copied

### View Theme
- [ ] Click on theme
- [ ] Details display correctly
- [ ] Can see Edit and Delete buttons
- [ ] Can see Activate button

### Activate Theme
- [ ] Click Activate on theme
- [ ] Theme marked as active
- [ ] Previous active theme marked inactive
- [ ] All pages assigned theme's default template
- [ ] Frontend uses theme's templates

### Edit Theme
- [ ] Click Edit on active theme
- [ ] Modify name and version
- [ ] Click Update
- [ ] Changes saved
- [ ] Theme still active

### Delete Theme
- [ ] Create test theme "Delete Me"
- [ ] Delete theme
- [ ] Directory removed
- [ ] Database record removed
- [ ] Not in theme list

## Element Management Testing

### Add Element to Page
- [ ] Edit a page
- [ ] Click "Add Element"
- [ ] Fill in:
  - Name: "Hero Section"
  - Type: "wysiwyg"
  - Content: "<h1>Welcome</h1>"
- [ ] Click Create
- [ ] Element appears on page show page

### Edit Element
- [ ] Click Edit on element
- [ ] Modify name and content
- [ ] Click Update
- [ ] Changes reflected

### View Element on Frontend
- [ ] Element content visible in template
- [ ] HTML content rendered correctly
- [ ] Multiple elements display in order

### Delete Element
- [ ] Click Delete on element
- [ ] Element removed
- [ ] Content records also removed

### Element Types
- [ ] Create wysiwyg element with rich content
- [ ] Create plain-text element
- [ ] Create heading element
- [ ] Create image element (with image URL)
- [ ] Create list element
- [ ] Create table element
- [ ] All display correctly on frontend

## User Management Testing

### Create User
- [ ] Navigate to Users → Create User
- [ ] Fill in:
  - Username: "testuser"
  - Email: "test@example.com"
  - Password: "secure_password_123"
  - Confirm Password: match
- [ ] Click Create
- [ ] User appears in users list

### View User
- [ ] Click on user
- [ ] Details display correctly
- [ ] Email shows correctly
- [ ] Can see Edit button

### Edit User
- [ ] Click Edit on user
- [ ] Modify email
- [ ] Change password (optional)
- [ ] Click Update
- [ ] Changes saved

### Delete User
- [ ] Attempt to delete own account
- [ ] See warning message
- [ ] Cannot delete self
- [ ] Delete other user successfully
- [ ] User removed from list

### User Authentication
- [ ] Login as created user
- [ ] Access dashboard
- [ ] Logout
- [ ] Try login with modified password
- [ ] Login successful

## Settings Management Testing

### View Settings
- [ ] Navigate to Settings
- [ ] Default settings display (if seeded)
- [ ] Each setting has input field

### Add Setting
- [ ] Click "New Setting" button
- [ ] Modal appears
- [ ] Enter:
  - Name: "Site Title"
  - Value: "My Awesome Site"
- [ ] Submit
- [ ] Setting added to form
- [ ] Slug auto-generated as "site-title"

### Update Settings
- [ ] Modify setting values
- [ ] Click Save
- [ ] Changes persisted
- [ ] Can retrieve via database

### Use Settings in Code
```php
$value = Setting::where('slug', 'site-title')->first()->value;
// Should equal "My Awesome Site"
```

## Frontend Display Testing

### Dynamic Route Generation
- [ ] Create page with slug "about"
- [ ] Access `/about` on frontend
- [ ] Page displays with correct template
- [ ] Page elements visible

### Hierarchical Routes
- [ ] Create page structure:
  - Services (parent)
  - Consulting (child)
- [ ] Access `/services/consulting`
- [ ] Correct page displays

### Element Rendering
- [ ] Page with multiple elements
- [ ] All elements display
- [ ] HTML content renders correctly
- [ ] Order is correct

### Template Variables
- [ ] Check `$page` variable available in template
- [ ] Access `$page->title`
- [ ] Access `$page->elements`
- [ ] Access `$page->children`
- [ ] All work correctly

### Theme Support
- [ ] Create custom theme
- [ ] Edit theme template
- [ ] Access page with theme template
- [ ] Custom template applies
- [ ] Switch to different theme
- [ ] New theme template applies

## Admin Interface Testing

### Dashboard
- [ ] All cards display
- [ ] Cards show correct counts:
  - Users count
  - Pages count
  - Templates count
- [ ] Cards link to correct pages

### Navigation
- [ ] Sidebar visible when authenticated
- [ ] All menu items present:
  - Pages
  - Templates
  - Themes
  - Users
  - Settings
  - Media
  - Logs
  - Activity
  - Reports
  - Help
- [ ] Menu items navigate correctly

### Responsive Design
- [ ] Desktop view - sidebar on left
- [ ] Tablet view - responsive
- [ ] Mobile view - responsive (or drawer)
- [ ] All forms visible and usable

### Error Handling
- [ ] Invalid form data shows errors
- [ ] 404 errors display properly
- [ ] Unauthorized access handled
- [ ] CSRF errors displayed

## Database Testing

### Migrations
- [ ] All 13 migrations run successfully
- [ ] All tables created
- [ ] Foreign keys established
- [ ] Cascade deletes work

### Data Integrity
- [ ] Delete page cascades to elements
- [ ] Delete element cascades to content
- [ ] Unique constraints enforced (slug, email, username)
- [ ] Required fields validated

### Query Performance
- [ ] Page list loads with eager loading
- [ ] Page with many elements loads efficiently
- [ ] No N+1 queries detected

## API Testing

### Content Endpoint
- [ ] POST `/api/content` with valid data
- [ ] Response includes created content
- [ ] Content persisted in database
- [ ] Invalid data returns 422 error

## Asset Testing

### CSS
- [ ] TailwindCSS classes apply correctly
- [ ] Responsive design works
- [ ] Dark mode (if implemented) works
- [ ] Custom styles load

### JavaScript
- [ ] Form interactions work (checkboxes, selects)
- [ ] AJAX calls work (if any)
- [ ] Console shows no errors
- [ ] Vue components load (if used)

### Build Process
- [ ] `npm run dev` builds without errors
- [ ] `npm run build` creates production assets
- [ ] Assets load in frontend

## Security Testing

### CSRF Protection
- [ ] POST request without CSRF token fails
- [ ] All forms include @csrf directive
- [ ] Tokens rotate on use

### Authentication
- [ ] Unauthenticated users redirected from admin
- [ ] Session management works
- [ ] Logout invalidates session

### Input Validation
- [ ] SQL injection attempts fail
- [ ] XSS attempts are escaped
- [ ] Invalid data rejected

### Password Security
- [ ] Passwords hashed (not plain text)
- [ ] Password confirmation required on create
- [ ] Weak passwords rejected (validation)

## Performance Testing

### Page Load Time
- [ ] Admin dashboard loads in < 500ms
- [ ] Page list loads in < 300ms
- [ ] Frontend page loads in < 200ms (cached)

### Database Queries
- [ ] Admin dashboard uses < 15 queries
- [ ] Page list uses < 5 queries
- [ ] Frontend page uses < 5 queries

### Memory Usage
- [ ] Each request uses < 10MB memory
- [ ] No memory leaks in long-running processes

## Backup & Recovery

### Backup Process
- [ ] Database can be backed up via `mysqldump`
- [ ] Storage files can be archived
- [ ] Recovery process tested

## Deployment Testing

### Production Build
- [ ] `php artisan config:cache` works
- [ ] `php artisan route:cache` works
- [ ] `npm run build` creates optimized assets
- [ ] APP_DEBUG=false set correctly

### Environment
- [ ] Production `.env` configured
- [ ] Database in production created
- [ ] Migrations run successfully
- [ ] Assets served from public directory

## Final Verification

- [ ] All main features work
- [ ] No console errors
- [ ] No PHP errors in logs
- [ ] All documentation accessible
- [ ] README files present
- [ ] Code follows Laravel standards
- [ ] Database properly structured
- [ ] Authentication secure
- [ ] Frontend renders correctly
- [ ] Admin interface complete

## Sign-Off

```
Date: ________________
Tester: ________________
Status: ________________
Comments: ________________________________________
```

---

## Running Automated Tests

### Create Test Files

```bash
php artisan make:test PageControllerTest
php artisan make:test PageModelTest
php artisan make:test AuthenticationTest
```

### Run Tests

```bash
php artisan test                    # All tests
php artisan test --filter=PageTest  # Specific test
php artisan test --parallel         # Parallel testing
```

### Example Test

```php
<?php

namespace Tests\Feature;

use App\Models\Page;
use Tests\TestCase;

class PageTest extends TestCase
{
    public function test_can_view_pages()
    {
        $response = $this->get('/pages');
        $response->assertStatus(302);  // Redirects to login
    }

    public function test_authenticated_user_can_view_pages()
    {
        $this->actingAs(auth()->user())
            ->get('/pages')
            ->assertStatus(200);
    }

    public function test_can_create_page()
    {
        Page::factory()->create();
        $this->assertDatabaseHas('pages', [
            'title' => $page->title,
        ]);
    }
}
```

---

## Continuous Integration Checklist

- [ ] Set up GitHub Actions / GitLab CI
- [ ] Automated test runs on push
- [ ] Code coverage tracking
- [ ] Linting (PHP_CodeSniffer)
- [ ] Static analysis (PHPStan)
- [ ] Database migration testing
- [ ] Asset build testing

---

**Verify all checks before declaring CMS ready for production!**


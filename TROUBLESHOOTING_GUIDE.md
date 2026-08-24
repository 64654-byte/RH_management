# 🔧 HRFlow - Troubleshooting Guide

## Common Issues & Solutions

---

## 1️⃣ Pages Render Blank or Empty

### Problem
Clicking navbar links shows blank pages instead of content.

### Causes & Solutions

#### **Cause 1: Cache Not Cleared**
```bash
# Clear Symfony cache
php bin/console cache:clear

# Clear in dev environment specifically
php bin/console cache:clear --env=dev
```

#### **Cause 2: Routes Not Configured**
Verify routes are defined in `config/routes.yaml`:
```yaml
app_routes:
    resource: ../src/Controller/
    type: attribute
```

#### **Cause 3: Templates Not Found**
Check template file paths match route configurations:
```
✓ templates/employee/profile/show.html.twig
✓ templates/training/catalog.html.twig
✓ templates/admin/dashboard.html.twig
✓ templates/admin/training/enrollments.html.twig
```

#### **Cause 4: Controller Methods Return Empty Response**
Check controller methods have proper `render()` calls:
```php
return $this->render('employee/profile/show.html.twig', [
    'profile' => $profile,
]);
```

---

## 2️⃣ Database Tables Not Found

### Problem
`SQLSTATE[42P01]: Undefined table`

### Solution: Run Migrations
```bash
# Check pending migrations
php bin/console doctrine:migrations:status

# Execute migrations
php bin/console doctrine:migrations:migrate

# If needed, reset database (DEV ONLY)
php bin/console doctrine:database:drop --force
php bin/console doctrine:database:create
php bin/console doctrine:migrations:migrate
```

---

## 3️⃣ Foreign Key Constraint Errors

### Problem
`Integrity constraint violation: Foreign key constraint failed`

### Solutions

#### **Check Entity Relationships**
```php
// Correct OneToOne relationship
#[ORM\OneToOne(inversedBy: 'employeeProfile', targetEntity: User::class)]
#[ORM\JoinColumn(nullable: false, onDelete: 'CASCADE')]
private ?User $user = null;
```

#### **Verify Foreign Keys in Database**
```sql
-- Check foreign keys
SELECT * FROM information_schema.TABLE_CONSTRAINTS 
WHERE CONSTRAINT_TYPE = 'FOREIGN KEY' AND TABLE_NAME = 'employee_profile';
```

---

## 4️⃣ 403 Forbidden - Access Denied

### Problem
Route returns 403 status code.

### Causes & Solutions

#### **Check @IsGranted Annotations**
```php
#[Route('/profile', name: 'employee_profile_show')]
#[IsGranted('ROLE_EMPLOYEE')]
public function show(Request $request): Response
{
    // ...
}
```

#### **Verify User Roles**
```php
// In template to debug roles
{{ dump(app.user.roles) }}

// In controller
dd($this->getUser()->getRoles());
```

#### **Check Security Configuration**
`config/packages/security.yaml`:
```yaml
access_control:
    - { path: ^/profile, roles: ROLE_EMPLOYEE }
    - { path: ^/admin, roles: ROLE_ADMIN }
    - { path: ^/training, roles: ROLE_EMPLOYEE }
```

---

## 5️⃣ CSRF Token Errors

### Problem
`The CSRF token is invalid. Please try to resubmit the form.`

### Solutions

#### **Verify CSRF Token in Form**
```twig
<form method="POST">
    {{ csrf_token('form_intention_name')|raw }}
    {# or use form helper #}
    {{ form_widget(form._token) }}
</form>
```

#### **Check CSRF Configuration**
`config/packages/csrf.yaml`:
```yaml
framework:
    csrf_protection:
        enabled: true
```

#### **Clear Sessions**
```bash
php bin/console cache:clear --no-warmup
```

---

## 6️⃣ Styles/Design Not Showing

### Problem
Pages look unstyled or Bootstrap not working.

### Solutions

#### **Verify CDN Links**
Check `templates/base.html.twig` includes:
```html
<!-- Bootstrap CSS -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<!-- Bootstrap Icons -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

<!-- Bootstrap JS at end -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
```

#### **Check Content Security Policy**
If using CSP headers, whitelist CDN domains:
```
style-src 'self' https://cdn.jsdelivr.net;
script-src 'self' https://cdn.jsdelivr.net;
font-src 'self' https://cdn.jsdelivr.net https://fonts.googleapis.com https://fonts.gstatic.com;
```

#### **Verify Custom Styles**
Check `base.html.twig` includes `<style>` block with:
- CSS variables (--hr-primary, --hr-primary-dark, etc.)
- Card styling (.card-hrflow)
- Button styling (.btn-hrflow)
- Theme colors

---

## 7️⃣ Navbar Links Don't Show

### Problem
New module links missing from navbar.

### Solutions

#### **Check Role-Based Visibility**
```twig
{% if is_granted('ROLE_ADMIN') %}
    <!-- Admin links -->
    <li class="nav-item">
        <a href="{{ path('training_admin_list') }}">
            Gestion Formations
        </a>
    </li>
{% elseif is_granted('ROLE_EMPLOYEE') %}
    <!-- Employee links -->
    <li class="nav-item">
        <a href="{{ path('training_catalog') }}">
            Catalogue Formations
        </a>
    </li>
{% endif %}
```

#### **Verify Routes Exist**
```bash
php bin/console debug:router | grep training
php bin/console debug:router | grep profile
```

#### **Check User Authentication**
Ensure user is logged in:
```twig
{% if app.user %}
    <!-- Navbar shows only for logged-in users -->
{% endif %}
```

---

## 8️⃣ Enrollment Buttons Not Working

### Problem
Approve/Reject buttons on admin enrollments page not responding.

### Solutions

#### **Verify Form Actions**
```twig
<form method="POST" action="{{ path('training_admin_enrollment_approve', {id: enrollment.id}) }}">
    <input type="hidden" name="_csrf_token" value="{{ csrf_token('approve' ~ enrollment.id) }}">
    <button type="submit">Approuver</button>
</form>
```

#### **Check Routes Defined**
```bash
php bin/console debug:router | grep enrollment
```

#### **Verify Controller Methods**
```php
#[Route('/admin/training/enrollments/{id}/approve', name: 'training_admin_enrollment_approve', methods: ['POST'])]
public function approveEnrollment(TrainingEnrollment $enrollment, EntityManagerInterface $em): Response
{
    // Implementation
}
```

---

## 9️⃣ Form Validation Issues

### Problem
Form fields don't validate or show errors.

### Solutions

#### **Check Form Type Definition**
```php
// src/Form/EmployeeProfileType.php
public function buildForm(FormBuilderInterface $builder, array $options): void
{
    $builder
        ->add('phone', TextType::class, ['constraints' => [new NotBlank()]])
        ->add('address', TextareaType::class)
        // ... other fields
    ;
}
```

#### **Display Form Errors in Template**
```twig
{{ form_start(form) }}
    {% if form.vars.errors|length > 0 %}
        <div class="alert alert-danger">
            {{ form_errors(form) }}
        </div>
    {% endif %}
    {{ form_widget(form) }}
    <button type="submit">Soumettre</button>
{{ form_end(form) }}
```

#### **Test Validation Rules**
```bash
php bin/console debug:config framework validation
```

---

## 🔟 Doctrine/ORM Errors

### Problem
`Class not found: App\Entity\EmployeeProfile` or similar.

### Solutions

#### **Clear Doctrine Cache**
```bash
php bin/console cache:clear
php bin/console doctrine:cache:clear-metadata
php bin/console doctrine:cache:clear-query
php bin/console doctrine:cache:clear-result
```

#### **Verify Entity Namespace**
```php
// File: src/Entity/EmployeeProfile.php
namespace App\Entity;  // ✓ Correct

use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: EmployeeProfileRepository::class)]
class EmployeeProfile
{
    // ...
}
```

#### **Check autoload Configuration**
`composer.json`:
```json
{
    "autoload": {
        "psr-4": {
            "App\\": "src/"
        }
    }
}
```

Run composer dump-autoload:
```bash
composer dump-autoload
```

---

## 🛠️ Performance Issues

### Problem
Pages loading slowly or timeout errors.

### Solutions

#### **Check Database Queries**
Enable Symfony profiler in dev:
```yaml
# config/packages/dev/web_profiler.yaml
web_profiler:
    toolbar: true
    intercept_redirects: false
```

Visit `/_profiler` to analyze queries.

#### **Optimize Queries**
Use eager loading:
```php
$enrollments = $this->trainingEnrollmentRepository
    ->createQueryBuilder('e')
    ->leftJoin('e.user', 'u')
    ->leftJoin('e.training', 't')
    ->addSelect('u, t')
    ->getQuery()
    ->getResult();
```

#### **Enable Query Caching**
```yaml
# config/packages/doctrine.yaml
doctrine:
    orm:
        query_cache_driver: file
```

---

## 📋 Debug Mode

### Enable Detailed Error Messages
```bash
# Development environment (automatic)
APP_ENV=dev php bin/console serve

# Check current environment
php bin/console about
```

### Debug Specific Issues
```bash
# Check routes
php bin/console debug:router

# Check services
php bin/console debug:container

# Check configuration
php bin/console config:dump

# Validate entities
php bin/console doctrine:schema:validate
```

---

## 🆘 Emergency Reset (Development Only)

**WARNING: This will delete all data. Use only in development!**

```bash
# Reset everything
php bin/console doctrine:database:drop --force
php bin/console doctrine:database:create
php bin/console doctrine:migrations:migrate
php bin/console doctrine:fixtures:load  # if using fixtures

# Clear cache
php bin/console cache:clear
```

---

## 📞 Getting Help

### Check Logs
```bash
# View application logs
tail -f var/log/dev.log
tail -f var/log/prod.log

# On Windows
Get-Content var/log/dev.log -Tail 50 -Wait
```

### Useful Commands
```bash
# List all available commands
php bin/console list

# Get help on specific command
php bin/console help doctrine:migrations:migrate

# Run tests (if configured)
php bin/phpunit
```

### Common Log Locations
```
var/log/dev.log       # Development environment
var/log/prod.log      # Production environment
var/log/test.log      # Test environment
```

---

## Checklist Before Support

- [ ] Cleared cache: `php bin/console cache:clear`
- [ ] Ran migrations: `php bin/console doctrine:migrations:migrate`
- [ ] Checked routes: `php bin/console debug:router`
- [ ] Verified user is logged in: `{{ dump(app.user) }}`
- [ ] Checked browser console for JS errors
- [ ] Verified all CDN links load correctly
- [ ] Checked network tab for failed requests
- [ ] Reviewed application logs in `var/log/`

---

*For additional support, check documentation files in the project root.*

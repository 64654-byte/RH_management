# Setup Guide - New Modules Implementation

## Quick Start

Your HRFlow project has been enhanced with two new modules. Follow these steps to activate them:

### Step 1: Run Database Migration

```bash
php bin/console doctrine:migrations:migrate
```

This will create three new tables:
- `employee_profile` - Stores employee profile information
- `training` - Stores training catalog
- `training_enrollment` - Tracks employee training enrollments

### Step 2: Clear Cache

```bash
php bin/console cache:clear
```

### Step 3: Verify Installation

```bash
php bin/console doctrine:schema:validate
```

You should see:
```
[OK] The mapping files are correct.
[OK] The database schema is in sync with the mapping files.
```

---

## What's New

### 1. Employee Profile Management
Employees can now create and manage their detailed profiles including:
- Phone number and address
- Hire date and employment information
- Department and position
- Contract type (CDI, CDD, CIVP, etc.)
- Administrative documents (CIN, Diplôme, etc.)

**Access Points:**
- Employee: `/profile` and `/profile/edit`
- Admin: `/admin/employee/{id}/profile` and `/admin/employee/{id}/profile/edit`

### 2. Training Management System
A complete training management system with:
- Training catalog for employees to browse
- Self-enrollment capabilities
- Admin training management and validation
- Enrollment tracking and certification records

**Access Points:**
- Employee: `/training`, `/training/upcoming`, `/training/my`
- Admin: `/admin/training`, `/admin/training/enrollments`, `/admin/training/history`

---

## File Structure Added

### New Entity Classes
```
src/Entity/
├── EmployeeProfile.php
├── Training.php
└── TrainingEnrollment.php
```

### New Repository Classes
```
src/Repository/
├── EmployeeProfileRepository.php
├── TrainingRepository.php
└── TrainingEnrollmentRepository.php
```

### New Controllers
```
src/Controller/
├── EmployeeProfileController.php
└── TrainingController.php
```

### New Form Types
```
src/Form/
├── EmployeeProfileType.php
├── TrainingType.php
└── TrainingEnrollmentType.php
```

### New Templates
```
templates/
├── employee/profile/
│   ├── show.html.twig
│   └── edit.html.twig
├── training/
│   ├── catalog.html.twig
│   ├── show.html.twig
│   └── my_trainings.html.twig
└── admin/training/
    ├── list.html.twig
    ├── new.html.twig
    ├── enrollments.html.twig
    └── (additional admin views)
```

### Database Migration
```
migrations/
└── Version20260708000000.php
```

---

## User Entity Updates

The `User` entity now includes:
```php
// One-to-One relationship with EmployeeProfile
private ?EmployeeProfile $employeeProfile = null;

// One-to-Many relationship with TrainingEnrollment
private Collection $trainingEnrollments;
```

These relationships maintain data integrity with cascade operations.

---

## Navigation Integration

To integrate these modules into your main navigation, add links to your base template:

### For Employees
```html
<!-- Employee Profile -->
<a href="{{ path('employee_profile_show') }}">My Profile</a>

<!-- Training -->
<a href="{{ path('training_catalog') }}">Training Catalog</a>
<a href="{{ path('training_my_trainings') }}">My Trainings</a>
```

### For Admins
```html
<!-- Employee Management -->
<a href="{{ path('admin_employee_list') }}">Employees</a> <!-- existing route -->

<!-- Training Management -->
<a href="{{ path('training_admin_list') }}">Training Catalog</a>
<a href="{{ path('training_admin_enrollments') }}">Pending Enrollments</a>
<a href="{{ path('training_admin_history') }}">Training History</a>
```

---

## Development Notes

### Key Technologies Used
- **Symfony 7.x** - Web framework
- **Doctrine ORM** - Database mapping
- **Twig 3.x** - Template engine
- **Bootstrap 5** - UI framework
- **PHP 8.2+** - Attributes syntax

### Database Design
- **Relationships**: Proper OneToOne and ManyToOne mappings
- **Constraints**: Unique constraints for EmployeeProfile.user_id
- **Cascade Operations**: Delete operations cascade properly
- **Data Types**: JSON used for flexible document storage

### Security Features
- CSRF token protection on all form submissions
- Role-based access control (@IsGranted attributes)
- Proper data validation on forms
- User isolation (employees can only access their own data)

---

## Testing the Installation

### 1. Test Employee Profile
```bash
# Create a test employee profile
# Navigate to: /profile/edit
# Fill in the form
# Verify data saves to employee_profile table
```

### 2. Test Training Module
```bash
# Create a training (admin only)
# Navigate to: /admin/training/new
# Fill in the form
# Publish the training

# Employee enrollment
# Navigate to: /training
# Click on a training
# Click "S'inscrire" (Enroll)
# Verify enrollment created

# Admin validation
# Navigate to: /admin/training/enrollments
# Approve or reject enrollment
# Verify status updates
```

### 3. Verify Database
```bash
# Check tables created
php bin/console doctrine:query:sql "SHOW TABLES;"

# Verify constraints
php bin/console doctrine:query:sql "SHOW CREATE TABLE employee_profile;"
php bin/console doctrine:query:sql "SHOW CREATE TABLE training;"
php bin/console doctrine:query:sql "SHOW CREATE TABLE training_enrollment;"
```

---

## Troubleshooting

### Migration Failed
```bash
# Check migration status
php bin/console doctrine:migrations:status

# Sync metadata if needed
php bin/console doctrine:migrations:sync-metadata-storage

# Retry migration
php bin/console doctrine:migrations:migrate
```

### Schema Validation Error
```bash
# Validate schema
php bin/console doctrine:schema:validate

# Update schema (development only)
php bin/console doctrine:schema:update --force
```

### Routes Not Working
```bash
# Clear route cache
php bin/console cache:clear

# List all routes
php bin/console debug:router
```

### Template Issues
```bash
# Clear Twig cache
php bin/console cache:clear
```

---

## Next Steps

1. ✅ Run migrations
2. ✅ Clear cache
3. ✅ Verify schema
4. ✅ Test employee profile creation
5. ✅ Test training enrollment
6. ✅ Integrate into main navigation
7. ✅ Customize templates as needed
8. ✅ Add business logic as required

---

## Documentation

For detailed information about each module, see:
- `MODULES_DOCUMENTATION.md` - Complete module documentation

---

## Support

All code follows Symfony best practices and includes:
- Proper error handling
- Validation constraints
- Security checks (CSRF, role-based)
- Type hints and documentation
- Clean code structure

For issues or customization needs, refer to the inline code documentation.


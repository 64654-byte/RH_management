# HRFlow New Modules Documentation

## Overview
Two new major modules have been added to the HRFlow HR management system: **Employee Management** and **Training Management**. These modules are fully integrated with the existing system without breaking any existing functionality.

---

## Module 1: Employee Management (Gestion des employés)

### Description
The Employee Management module extends user profiles to include detailed employee information including contact details, employment dates, position, department, contract type, and administrative documents.

### Entities

#### EmployeeProfile
- **Table**: `employee_profile`
- **Relationships**: OneToOne with `User`
- **Fields**:
  - `id` (int, PK)
  - `user_id` (int, FK) - Unique constraint
  - `phone` (varchar 20, nullable)
  - `address` (varchar 255, nullable)
  - `hire_date` (date, nullable)
  - `department` (varchar 100, nullable)
  - `position` (varchar 100, nullable)
  - `contract_type` (varchar 50, nullable) - Values: CDI, CDD, CIVP, stage, alternance
  - `documents` (JSON, nullable) - Array of file paths

### Controllers & Routes

#### Employee Routes
- `GET /profile` → `employee_profile_show` - View personal profile
- `GET /profile/edit` → `employee_profile_edit` - Edit personal profile (POST also supported)

#### Admin Routes
- `GET /admin/employee/{id}/profile` → `admin_employee_profile_show` - View employee profile (admin)
- `GET /admin/employee/{id}/profile/edit` → `admin_employee_profile_edit` - Edit employee profile (admin)

### Views
- `templates/employee/profile/show.html.twig` - Profile display page
- `templates/employee/profile/edit.html.twig` - Profile edit form

### Form Types
- `EmployeeProfileType` - Form for managing employee profile data

### Repository Methods
```php
findByUser(User $user): ?EmployeeProfile
findByDepartment(string $department): array
findWithDocuments(): array
```

---

## Module 2: Training Management (Gestion des formations)

### Description
The Training Management module provides a complete training catalog system with enrollment capabilities. Employees can browse available trainings and enroll, while admins can manage the training catalog and validate/track enrollments.

### Entities

#### Training
- **Table**: `training`
- **Relationships**: OneToMany with `TrainingEnrollment`
- **Fields**:
  - `id` (int, PK)
  - `title` (varchar 255, not null)
  - `description` (longtext, nullable)
  - `duration_hours` (int, not null)
  - `trainer_name` (varchar 255, nullable)
  - `start_date` (date, not null)
  - `status` (varchar 50) - Values: draft, published, archived
  - `created_at` (datetime)

#### TrainingEnrollment
- **Table**: `training_enrollment`
- **Relationships**: ManyToOne with `User`, ManyToOne with `Training`
- **Fields**:
  - `id` (int, PK)
  - `user_id` (int, FK) - Cascade delete
  - `training_id` (int, FK) - Cascade delete
  - `enrollment_date` (datetime)
  - `status` (varchar 50) - Values: pending, approved, rejected, completed
  - `certification_obtained` (boolean) - Tracks if certification was obtained
  - `created_at` (datetime)

### Controllers & Routes

#### Employee Routes
- `GET /training` → `training_catalog` - Browse published trainings
- `GET /training/upcoming` → `training_upcoming` - View upcoming trainings
- `GET /training/{id}` → `training_show` - View training details
- `POST /training/{id}/enroll` → `training_enroll` - Enroll in training
- `POST /training/{id}/cancel-enrollment` → `training_cancel_enrollment` - Cancel enrollment
- `GET /training/my` → `training_my_trainings` - View personal enrollments

#### Admin Routes
- `GET /admin/training` → `training_admin_list` - Manage trainings
- `GET /admin/training/new` → `training_admin_new` - Create new training (POST also supported)
- `GET /admin/training/{id}/edit` → `training_admin_edit` - Edit training (POST also supported)
- `POST /admin/training/{id}/delete` → `training_admin_delete` - Delete training
- `GET /admin/training/enrollments` → `training_admin_enrollments` - View pending enrollments
- `POST /admin/training/enrollment/{id}/approve` → `training_admin_enrollment_approve` - Approve enrollment
- `POST /admin/training/enrollment/{id}/reject` → `training_admin_enrollment_reject` - Reject enrollment
- `POST /admin/training/enrollment/{id}/complete` → `training_admin_enrollment_complete` - Mark complete
- `GET /admin/training/history` → `training_admin_history` - View completion history
- `GET /admin/training/history/certified` → `training_admin_certified` - View certifications

### Views
- `templates/training/catalog.html.twig` - Training catalog
- `templates/training/show.html.twig` - Training details
- `templates/training/my_trainings.html.twig` - Personal training list
- `templates/admin/training/list.html.twig` - Admin training management
- `templates/admin/training/new.html.twig` - Create new training
- `templates/admin/training/enrollments.html.twig` - Manage enrollments
- `templates/admin/training/history.html.twig` - Training completion history
- `templates/admin/training/certified.html.twig` - Certification tracking

### Form Types
- `TrainingType` - Form for creating/editing trainings
- `TrainingEnrollmentType` - Form for managing enrollment status

### Repository Methods

#### TrainingRepository
```php
findPublished(): array
findUpcoming(): array
findWithEnrollmentCount(): array
findForUser(User $user): array
```

#### TrainingEnrollmentRepository
```php
findByUser(User $user): array
findByTraining(Training $training): array
findByStatus(string $status): array
findCertified(): array
```

---

## Database Migration

### Migration File
- `migrations/Version20260708000000.php` - Creates employee_profile, training, and training_enrollment tables

### Running Migrations
```bash
php bin/console doctrine:migrations:migrate
```

---

## User Entity Updates

The `User` entity has been updated with new relationships:
```php
#[ORM\OneToOne(mappedBy: 'user', targetEntity: EmployeeProfile::class, cascade: ['persist', 'remove'], orphanRemoval: true)]
private ?EmployeeProfile $employeeProfile = null;

/** @var Collection<int, TrainingEnrollment> */
#[ORM\OneToMany(targetEntity: TrainingEnrollment::class, mappedBy: 'user', orphanRemoval: true)]
private Collection $trainingEnrollments;

// Getter/setter methods added
```

---

## Security

### Role-Based Access Control
- **Employee Profile**:
  - Employees can view/edit their own profile
  - Admins can view/edit any employee profile
  - Routes require `ROLE_USER` or `ROLE_ADMIN`

- **Training**:
  - Catalog is public (accessible to all users)
  - Enrollment requires `ROLE_USER`
  - Admin routes require `ROLE_ADMIN`

### CSRF Protection
All POST actions are protected with CSRF tokens for security.

---

## Helper Methods

### Training Entity
```php
getStatusLabel(): string // Returns localized status label
getDurationLabel(): string // Returns formatted duration (e.g., "2j 4h")
```

### TrainingEnrollment Entity
```php
getStatusLabel(): string // Returns localized status
getStatusBadgeClass(): string // Returns Bootstrap badge CSS class
canBeApproved(): bool // Check if status is pending
canBeRejected(): bool // Check if status is pending
canBeCompleted(): bool // Check if status is approved
```

### EmployeeProfile Entity
```php
getContractTypeLabel(): string // Returns localized contract type
addDocument(string $documentPath): static // Add document
removeDocument(string $documentPath): static // Remove document
```

---

## Usage Examples

### Employee Workflow

1. **View Profile**
   ```
   GET /profile
   ```

2. **Update Profile**
   ```
   GET /profile/edit (form display)
   POST /profile/edit (form submission)
   ```

3. **Browse Trainings**
   ```
   GET /training (view catalog)
   GET /training/upcoming (view upcoming)
   GET /training/{id} (view details)
   ```

4. **Enroll in Training**
   ```
   POST /training/{id}/enroll (submit form)
   GET /training/my (view my trainings)
   ```

### Admin Workflow

1. **Manage Trainings**
   ```
   GET /admin/training (list all)
   GET /admin/training/new (create form)
   POST /admin/training/new (create)
   GET /admin/training/{id}/edit (edit form)
   POST /admin/training/{id}/edit (update)
   POST /admin/training/{id}/delete (delete)
   ```

2. **Manage Enrollments**
   ```
   GET /admin/training/enrollments (view pending)
   POST /admin/training/enrollment/{id}/approve
   POST /admin/training/enrollment/{id}/reject
   POST /admin/training/enrollment/{id}/complete
   ```

3. **Track History**
   ```
   GET /admin/training/history (completed trainings)
   GET /admin/training/history/certified (certifications)
   ```

4. **Manage Employee Profiles**
   ```
   GET /admin/employee/{id}/profile (view)
   GET /admin/employee/{id}/profile/edit (edit form)
   POST /admin/employee/{id}/profile/edit (update)
   ```

---

## Notes

- All existing functionality remains unchanged
- Both modules use Doctrine ORM with attributes (PHP 8 syntax)
- Templates use Twig 3.x with Bootstrap 5 styling
- Form validation is implemented via Symfony validators
- All dates use immutable DateTime objects
- Cascade delete is configured for data integrity
- JSON is used for storing document arrays (compatible with Doctrine DBAL 4.0+)

---

## File Structure

```
src/
├── Entity/
│   ├── EmployeeProfile.php
│   ├── Training.php
│   └── TrainingEnrollment.php
├── Repository/
│   ├── EmployeeProfileRepository.php
│   ├── TrainingRepository.php
│   └── TrainingEnrollmentRepository.php
├── Controller/
│   ├── EmployeeProfileController.php
│   └── TrainingController.php
├── Form/
│   ├── EmployeeProfileType.php
│   ├── TrainingType.php
│   └── TrainingEnrollmentType.php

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
    ├── edit.html.twig
    ├── enrollments.html.twig
    ├── history.html.twig
    └── certified.html.twig

migrations/
└── Version20260708000000.php
```

---

## Support & Troubleshooting

If you encounter any issues:

1. **Clear cache**: `php bin/console cache:clear`
2. **Verify schema**: `php bin/console doctrine:schema:validate`
3. **Check migrations**: `php bin/console doctrine:migrations:status`
4. **Review logs**: Check `var/log/dev.log`


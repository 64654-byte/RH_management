# Training Enrollment System - Bug Fix Summary

## Issue Resolved: TableNotFoundException for `training_assigned_users`

### Problem Description
The application was throwing a `TableNotFoundException` when trying to access `/training/admin/new` because:
1. The `Training` entity had a ManyToMany relationship that attempted to use a `training_assigned_users` table that didn't exist in the database
2. The form field configuration was incorrectly set up to map this non-existent relationship

### Root Cause
The database schema does not have a `training_assigned_users` table. Instead of creating one via migrations (which was explicitly forbidden), the business logic was refactored to handle employee enrollment manually through the `TrainingEnrollment` entity.

---

## Changes Made

### 1. **src/Entity/Training.php** - Removed ManyToMany Relationship

**Removed:**
- `#[ORM\ManyToMany(targetEntity: User::class, cascade: ['persist'])]` annotation
- `#[ORM\JoinTable(name: 'training_assigned_users')]` annotation
- `private Collection $assignedUsers` property
- `getAssignedUsers()` method
- `addAssignedUser(User $user)` method
- `removeAssignedUser(User $user)` method

**Updated:**
- Constructor now only initializes `$trainingEnrollments` collection (removed `$assignedUsers` initialization)

**Kept Intact:**
- OneToMany relationship with `TrainingEnrollment`
- All other properties and methods remain unchanged

---

### 2. **src/Form/TrainingType.php** - Fixed Employee Selection Field

**Changed Field Configuration:**
```php
// FROM:
->add('assignedUsers', EntityType::class, [
    // No 'mapped' => false

// TO:
->add('employees', EntityType::class, [
    'label' => 'Employés à inscrire',
    'class' => User::class,
    'choice_label' => 'name',
    'multiple' => true,
    'expanded' => false,
    'required' => false,
    'mapped' => false,  // ← CRITICAL: Not mapped to Training entity
    'attr' => ['class' => 'form-select'],
    'help' => 'Sélectionnez les employés à inscrire automatiquement à cette formation.',
])
```

**Key Fix:**
- Added `'mapped' => false` so the field is NOT automatically saved to the Training entity
- Changed field name from `assignedUsers` to `employees` for clarity
- This field is now manually processed by the controller

---

### 3. **src/Controller/TrainingController.php** - Manual Enrollment Creation

#### adminNew() Method
```php
if ($form->isSubmitted() && $form->isValid()) {
    // Persist the training first
    $em->persist($training);
    $em->flush();

    // Get the unmapped employees field and create approved enrollments
    $selectedEmployees = $form->get('employees')->getData();
    foreach ($selectedEmployees as $employee) {
        $enrollment = new TrainingEnrollment();
        $enrollment->setUser($employee);
        $enrollment->setTraining($training);
        $enrollment->setStatus('approved');
        $em->persist($enrollment);
    }
    $em->flush();
    // ...
}
```

#### adminEdit() Method
```php
if ($form->isSubmitted() && $form->isValid()) {
    // Get existing enrollments for this training
    $existingEnrollments = $enrollmentRepo->findByTraining($training);
    $existingUsers = [];
    foreach ($existingEnrollments as $enrollment) {
        $existingUsers[] = $enrollment->getUser();
    }
    
    // Handle new enrollments for newly assigned users
    $selectedEmployees = $form->get('employees')->getData();
    foreach ($selectedEmployees as $employee) {
        if (!in_array($employee, $existingUsers, true)) {
            // Prevent duplicate enrollments
            $enrollment = new TrainingEnrollment();
            $enrollment->setUser($employee);
            $enrollment->setTraining($training);
            $enrollment->setStatus('approved');
            $em->persist($enrollment);
        }
    }
    
    $em->flush();
    // ...
}
```

**Key Implementation Details:**
- Employees are selected through the form's unmapped 'employees' field
- For each selected employee, a new `TrainingEnrollment` record is created
- Enrollment status is automatically set to `'approved'`
- Duplicate enrollments are prevented during edit operations
- All changes are committed via `$em->flush()`

---

## How It Works Now

### Admin Creates a Training
1. Admin navigates to `/training/admin/new`
2. Fills out form: title, description, duration, trainer, date, and **selects employees**
3. Form is submitted
4. System:
   - Creates Training entity (status: 'draft')
   - For each selected employee:
     - Creates TrainingEnrollment record
     - Sets enrollment status to 'approved'
   - No database table is needed for the relationship

### Admin Edits a Training
1. Admin navigates to `/training/admin/{id}/edit`
2. Can change training details and update employee selection
3. System:
   - Updates training details
   - Identifies newly added employees (not in existing enrollments)
   - Creates TrainingEnrollment for new employees only
   - Prevents duplicate enrollments

### Employee Views Assigned Trainings
1. Employee navigates to `/training`
2. System queries `TrainingEnrollment` table:
   ```sql
   SELECT DISTINCT t.* FROM training t
   INNER JOIN training_enrollment te ON t.id = te.training_id
   WHERE te.user_id = ? AND te.status = 'approved' AND t.status = 'published'
   ```
3. Only shows trainings they're enrolled in

---

## Verification Checklist

✅ **Code Changes:**
- [x] `Training.php` - ManyToMany removed
- [x] `Training.php` - Constructor updated
- [x] `TrainingType.php` - employees field with `mapped: false`
- [x] `TrainingController.php` - adminNew() manual enrollment creation
- [x] `TrainingController.php` - adminEdit() manual enrollment creation

✅ **PHP Syntax:**
- [x] Training.php - No syntax errors
- [x] TrainingType.php - No syntax errors
- [x] TrainingController.php - No syntax errors

✅ **Database Impact:**
- [x] NO migrations needed
- [x] NO database schema changes
- [x] Existing `training_enrollment` table is used
- [x] No attempt to create `training_assigned_users` table

✅ **Business Logic:**
- [x] Employees can be assigned to trainings at creation
- [x] Employees can be assigned to trainings at edit
- [x] Duplicate enrollments are prevented
- [x] Enrollment status automatically set to 'approved'
- [x] No form mapping errors
- [x] No TableNotFoundException

---

## Files Modified

1. `src/Entity/Training.php` - 3 changes (removed ManyToMany + methods)
2. `src/Form/TrainingType.php` - 1 change (employees field configuration)
3. `src/Controller/TrainingController.php` - 2 changes (adminNew + adminEdit methods)

## Files NOT Changed (Already Correct)

- `src/Entity/TrainingEnrollment.php` - Already uses proper ORM mapping
- `src/Repository/TrainingEnrollmentRepository.php` - `findByTraining()` method already exists
- `src/Repository/TrainingRepository.php` - `findAssignedToUser()` correctly queries enrollments
- All templates - Already correct with no references to `$training->getAssignedUsers()`

---

## Next Steps

The system is now ready for:
1. Admin training creation with direct employee assignment
2. Admin training editing with employee updates
3. Employee training catalog viewing (only assigned trainings)
4. Training publication/retraction workflow
5. Training enrollment approval/rejection by admin

All without creating additional database tables or using deprecated ManyToMany relationships!

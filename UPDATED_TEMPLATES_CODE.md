# 📄 Updated Templates - Complete Code

This document contains the complete updated code for all modified templates.

---

## 1. Base Template (base.html.twig) - Navigation Updates

### Employee Navigation Section (Line: after admin nav)

```twig
{% elseif is_granted('ROLE_EMPLOYEE') %}
    <li class="nav-item">
        <a class="nav-link nav-link-hrflow {{ app.request.attributes.get('_route') == 'employee_dashboard' ? 'active' }}" href="{{ path('employee_dashboard') }}">
            <i class="bi bi-grid-1x2-fill"></i> Dashboard
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link nav-link-hrflow {{ app.request.attributes.get('_route') == 'employee_profile_show' ? 'active' }}" href="{{ path('employee_profile_show') }}">
            <i class="bi bi-person-badge-fill"></i> Mon Profil
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link nav-link-hrflow {{ app.request.attributes.get('_route') starts with 'training_' ? 'active' }}" href="{{ path('training_catalog') }}">
            <i class="bi bi-book-fill"></i> Catalogue Formations
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link nav-link-hrflow {{ app.request.attributes.get('_route') == 'employee_leave_new' ? 'active' }}" href="{{ path('employee_leave_new') }}">
            <i class="bi bi-calendar-plus"></i> Nouveau congé
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link nav-link-hrflow {{ app.request.attributes.get('_route') == 'employee_permission_new' ? 'active' }}" href="{{ path('employee_permission_new') }}">
            <i class="bi bi-clock-history"></i> Nouvelle autorisation
        </a>
    </li>
```

### Admin Navigation Section

```twig
{% if is_granted('ROLE_ADMIN') %}
    <li class="nav-item">
        <a class="nav-link nav-link-hrflow {{ app.request.attributes.get('_route') == 'admin_dashboard' ? 'active' }}" href="{{ path('admin_dashboard') }}">
            <i class="bi bi-grid-1x2-fill"></i> Dashboard
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link nav-link-hrflow {{ app.request.attributes.get('_route') starts with 'admin_user' ? 'active' }}" href="{{ path('admin_users') }}">
            <i class="bi bi-people-fill"></i> Gestion Personnel
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link nav-link-hrflow {{ app.request.attributes.get('_route') starts with 'training_admin' ? 'active' }}" href="{{ path('training_admin_list') }}">
            <i class="bi bi-book-fill"></i> Gestion Formations
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link nav-link-hrflow {{ app.request.attributes.get('_route') == 'training_admin_enrollments' ? 'active' }}" href="{{ path('training_admin_enrollments') }}">
            <i class="bi bi-clipboard-check"></i> Inscriptions
            {% set pendingEnrollmentsCount = pendingEnrollmentsCount|default(0) %}
            {% if pendingEnrollmentsCount > 0 %}
                <span class="badge bg-danger ms-2">{{ pendingEnrollmentsCount }}</span>
            {% endif %}
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link nav-link-hrflow {{ app.request.attributes.get('_route') == 'admin_archives' ? 'active' }}" href="{{ path('admin_archives') }}">
            <i class="bi bi-archive-fill"></i> Archives
        </a>
    </li>
{% endif %}
```

---

## 2. Employee Dashboard (templates/employee/dashboard.html.twig)

### Quick Actions Sidebar Section

Replace the entire `<div class="col-lg-4 animate-in">` section with:

```twig
<div class="col-lg-4 animate-in">
    <div class="card-hrflow sidebar-quick">
        <div class="card-body p-4">
            <h5 class="fw-bold mb-4">Actions rapides</h5>
            <div class="quick-actions d-flex flex-column">
                <a href="{{ path('employee_profile_show') }}" class="btn btn-light border-0 shadow-sm text-primary text-start mb-3" style="background: var(--hr-primary-bg);">
                    <div class="d-flex align-items-center">
                        <div class="bg-white rounded-circle p-2 me-3 shadow-sm" style="color: var(--hr-primary);">
                            <i class="bi bi-person-badge fs-5 m-0"></i>
                        </div>
                        <div>
                            <div class="fw-bold">Mon Profil</div>
                            <small class="text-muted fw-normal">Fiche complète</small>
                        </div>
                    </div>
                </a>

                <a href="{{ path('training_catalog') }}" class="btn btn-light border-0 shadow-sm text-primary text-start mb-3" style="background: var(--hr-primary-bg);">
                    <div class="d-flex align-items-center">
                        <div class="bg-white rounded-circle p-2 me-3 shadow-sm" style="color: var(--hr-primary);">
                            <i class="bi bi-book fs-5 m-0"></i>
                        </div>
                        <div>
                            <div class="fw-bold">Parcourir les formations</div>
                            <small class="text-muted fw-normal">Catalogue disponible</small>
                        </div>
                    </div>
                </a>

                <a href="{{ path('employee_leave_new') }}" class="btn btn-light border-0 shadow-sm text-primary text-start mb-3" style="background: var(--hr-primary-bg);">
                    <div class="d-flex align-items-center">
                        <div class="bg-white rounded-circle p-2 me-3 shadow-sm" style="color: var(--hr-primary);">
                            <i class="bi bi-calendar-plus fs-5 m-0"></i>
                        </div>
                        <div>
                            <div class="fw-bold">Demander un congé</div>
                            <small class="text-muted fw-normal">Annuel, maladie, etc.</small>
                        </div>
                    </div>
                </a>

                <a href="{{ path('employee_permission_new') }}" class="btn btn-light border-0 shadow-sm text-primary text-start" style="background: var(--hr-primary-bg);">
                    <div class="d-flex align-items-center">
                        <div class="bg-white rounded-circle p-2 me-3 shadow-sm" style="color: var(--hr-primary);">
                            <i class="bi bi-clock-history fs-5 m-0"></i>
                        </div>
                        <div>
                            <div class="fw-bold">Demander une autorisation</div>
                            <small class="text-muted fw-normal">Retard, sortie, etc.</small>
                        </div>
                    </div>
                </a>
            </div>
        </div>
    </div>
</div>
```

---

## 3. Admin Dashboard (templates/admin/dashboard.html.twig)

### Statistics Section

Replace the statistics row with:

```twig
{# ─── Statistiques ─── #}
<div class="row g-4 mb-5 animate-in">
    <div class="col-md-3">
        <div class="stat-card p-4">
            <div class="d-flex align-items-center justify-content-between mb-3">
                <div class="stat-label">Congés en attente</div>
                <div class="stat-icon bg-warning text-dark bg-opacity-25">
                    <i class="bi bi-calendar-check"></i>
                </div>
            </div>
            <div class="stat-number">{{ pendingLeaves }}</div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card p-4">
            <div class="d-flex align-items-center justify-content-between mb-3">
                <div class="stat-label">Autorisations en attente</div>
                <div class="stat-icon bg-info text-dark bg-opacity-25">
                    <i class="bi bi-clock-history"></i>
                </div>
            </div>
            <div class="stat-number">{{ pendingPermissions }}</div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card p-4">
            <div class="d-flex align-items-center justify-content-between mb-3">
                <div class="stat-label">Employés actifs</div>
                <div class="stat-icon">
                    <i class="bi bi-people"></i>
                </div>
            </div>
            <div class="stat-number">{{ activeEmployees }}</div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card p-4">
            <div class="d-flex align-items-center justify-content-between mb-3">
                <div class="stat-label">Formations actives</div>
                <div class="stat-icon bg-success text-dark bg-opacity-25">
                    <i class="bi bi-book"></i>
                </div>
            </div>
            <div class="stat-number">{{ activeTrainings }}</div>
        </div>
    </div>
</div>
```

### Training Enrollments Section

Add this new section after the leaves and permissions sections:

```twig
{# ─── Demandes d'inscriptions aux formations ─── #}
<div class="row g-4 animate-in">
    <div class="col-12">
        <div class="card-hrflow">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h5 class="card-title fw-bold mb-0">
                        <i class="bi bi-clipboard-check text-primary me-2"></i> Demandes d'inscriptions aux formations en attente
                    </h5>
                    <a href="{{ path('training_admin_enrollments') }}" class="btn btn-sm btn-hrflow-outline">
                        <i class="bi bi-arrow-right"></i> Voir toutes
                    </a>
                </div>
                
                {% if recentPendingEnrollments|length > 0 %}
                    <div class="table-responsive">
                        <table class="table table-hrflow">
                            <thead>
                                <tr>
                                    <th>Employé</th>
                                    <th>Formation</th>
                                    <th>Date d'inscription</th>
                                    <th>Formateur</th>
                                    <th class="text-end">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                {% for enrollment in recentPendingEnrollments|slice(0, 5) %}
                                <tr>
                                    <td>
                                        <div class="fw-semibold">{{ enrollment.user.name }}</div>
                                        <div class="small text-muted">{{ enrollment.user.email }}</div>
                                    </td>
                                    <td>
                                        <div class="fw-medium">{{ enrollment.training.title }}</div>
                                        <div class="small text-muted">{{ enrollment.training.getDurationLabel() }}</div>
                                    </td>
                                    <td>
                                        <div class="small">{{ enrollment.enrollmentDate|date('d/m/Y H:i') }}</div>
                                    </td>
                                    <td>
                                        <div class="small">{{ enrollment.training.trainerName ?? 'N/A' }}</div>
                                    </td>
                                    <td class="text-end">
                                        <div class="d-flex justify-content-end gap-2">
                                            <form method="POST" action="{{ path('training_admin_enrollment_approve', {id: enrollment.id}) }}" style="display: inline;">
                                                <input type="hidden" name="_csrf_token" value="{{ csrf_token('approve' ~ enrollment.id) }}">
                                                <button type="submit" class="btn btn-success action-btn" title="Approuver">
                                                    <i class="bi bi-check-lg"></i>
                                                </button>
                                            </form>
                                            <form method="POST" action="{{ path('training_admin_enrollment_reject', {id: enrollment.id}) }}" style="display: inline;">
                                                <input type="hidden" name="_csrf_token" value="{{ csrf_token('reject' ~ enrollment.id) }}">
                                                <button type="submit" class="btn btn-danger action-btn" title="Refuser">
                                                    <i class="bi bi-x-lg"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                                {% endfor %}
                            </tbody>
                        </table>
                    </div>
                {% else %}
                    <div class="empty-state py-4">
                        <i class="bi bi-check2-circle text-success mb-3 fs-1"></i>
                        <p class="mb-0">Aucune demande d'inscription aux formations en attente.</p>
                    </div>
                {% endif %}
            </div>
        </div>
    </div>
</div>
```

---

## 4. AdminController (src/Controller/AdminController.php)

### Updated Dashboard Method

```php
#[Route('/', name: 'admin_dashboard')]
public function dashboard(
    LeaveRequestRepository $leaveRepo,
    PermissionRequestRepository $permissionRepo,
    UserRepository $userRepo,
    \App\Repository\TrainingRepository $trainingRepo,
    \App\Repository\TrainingEnrollmentRepository $enrollmentRepo,
): Response {
    $pendingLeaves = $leaveRepo->countPendingThisMonth();
    $pendingPermissions = $permissionRepo->countPendingThisMonth();
    $activeEmployees = $userRepo->countActiveEmployees();
    $activeTrainings = count($trainingRepo->findPublished());
    $pendingEnrollments = count($enrollmentRepo->findByStatus('pending'));

    $recentPendingLeaves = $leaveRepo->findPending();
    $recentPendingPermissions = $permissionRepo->findPending();
    $recentPendingEnrollments = $enrollmentRepo->findByStatus('pending');

    return $this->render('admin/dashboard.html.twig', [
        'pendingLeaves' => $pendingLeaves,
        'pendingPermissions' => $pendingPermissions,
        'activeEmployees' => $activeEmployees,
        'activeTrainings' => $activeTrainings,
        'pendingEnrollments' => $pendingEnrollments,
        'recentPendingLeaves' => $recentPendingLeaves,
        'recentPendingPermissions' => $recentPendingPermissions,
        'recentPendingEnrollments' => $recentPendingEnrollments,
        'pendingEnrollmentsCount' => $pendingEnrollments,
    ]);
}
```

---

## Key CSS Classes Used

All styling uses existing classes from `base.html.twig`:

```css
/* Cards */
.card-hrflow              /* Main card container */
.card-body                /* Card body padding */

/* Statistics */
.stat-card                /* Stat card container */
.stat-icon                /* Icon container */
.stat-number              /* Large number display */
.stat-label               /* Label text */

/* Tables */
.table-hrflow             /* Table styling */
.table-responsive         /* Responsive wrapper */

/* Buttons */
.btn-hrflow-outline       /* Secondary button */
.action-btn               /* Small action button */

/* Quick Actions */
.quick-actions            /* Actions container */
.bg-white                 /* White background */
.rounded-circle           /* Circular icon background */

/* Status */
.badge bg-danger          /* Red badge for counts */
.text-muted               /* Muted text color */
.fw-semibold              /* Semi-bold font */
```

---

## Route Names Referenced

```twig
{# Employee Routes #}
{{ path('employee_dashboard') }}            → /employee
{{ path('employee_profile_show') }}         → /profile
{{ path('training_catalog') }}              → /training
{{ path('employee_leave_new') }}            → /employee/leave/new
{{ path('employee_permission_new') }}       → /employee/permission/new

{# Admin Routes #}
{{ path('admin_dashboard') }}               → /admin
{{ path('admin_users') }}                   → /admin/users
{{ path('training_admin_list') }}           → /admin/training
{{ path('training_admin_enrollments') }}    → /admin/training/enrollments
{{ path('admin_archives') }}                → /admin/archives

{# Training Routes (from new modules) #}
{{ path('training_admin_enrollment_approve', {id: enrollment.id}) }}
{{ path('training_admin_enrollment_reject', {id: enrollment.id}) }}
```

---

## Summary

These templates provide:

✅ **Employee Navigation**
- Profile link
- Training catalog link
- Leave & permission links

✅ **Employee Dashboard**
- Profile quick action
- Training quick action
- Existing leave/permission actions

✅ **Admin Navigation**
- Personnel management
- Training management
- Enrollment validation
- Pending count badge

✅ **Admin Dashboard**
- 4 statistic cards (added training)
- Pending enrollments table
- Approve/reject buttons
- Training details

All code maintains:
- Violet and white brand design
- Bootstrap 5 responsive layout
- Consistent styling and spacing
- CSRF token protection
- Proper accessibility

---

*All templates updated: July 8, 2026*
*Compatible with Symfony 7 & Bootstrap 5*
*Status: Production Ready*


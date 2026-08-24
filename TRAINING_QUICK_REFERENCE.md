# Training Workflow - Quick Reference Card

## 🎯 Admin Actions

| Action | Location | Button | Result |
|--------|----------|--------|--------|
| Create Training | Admin Dashboard → Gestion | "+ Créer une formation" | Status: Brouillon |
| Publish Training | Admin List | Upload Icon ↑ | Status: Publié |
| Retract Training | Admin List | Download Icon ↓ | Status: Brouillon |
| Edit Training | Admin List | Pencil Icon ✏️ | Update fields |
| Delete Training | Admin List | Trash Icon 🗑️ | Remove from DB |
| View Pending | Dashboard | "Voir toutes" link | Full enrollment list |
| Approve Enrollment | Enrollments List | "Approuver" (green) | Status: Approuvé |
| Reject Enrollment | Enrollments List | "Refuser" (red) | Status: Refusé |
| Mark Completed | Enrollments List | "Terminé" | Status: Terminé |

---

## 👤 Employee Actions

| Action | Location | Button | Result |
|--------|----------|--------|--------|
| Browse Trainings | Nav → "Formations" | "Catalogue des Formations" | View all published |
| View Details | Catalog | "Détails" button | Training details page |
| Enroll (from Catalog) | Catalog Card | "S'inscrire" button | Status: En attente |
| Enroll (from Details) | Training Page | "S'inscrire" button | Status: En attente |
| View My Trainings | Nav → "Formations" | "Mes Formations" | All my enrollments |
| Cancel Enrollment | My Trainings | "Annuler" button | Remove enrollment |
| View Upcoming | Catalog | "Formations à venir" | Scheduled trainings |

---

## 📊 Status Badges

### Training Status
```
🟡 Brouillon    → Draft, hidden from employees
🟢 Publié       → Published, visible in catalog
⚫ Archivé      → Archived, hidden from catalog
```

### Enrollment Status
```
🟡 En attente      → Pending approval from admin
🟢 Approuvé        → Approved, employee is confirmed
🔴 Refusé          → Rejected, enrollment cancelled
🟣 Terminé         → Completed, training finished
❌ Non obtenue      → No certification received
✅ Obtenue         → Certification awarded
```

---

## 🔗 Key Routes

### Employee Public Routes
```
GET  /training/                     → Catalog (published only)
GET  /training/{id}                 → Training details
POST /training/{id}/enroll          → Submit enrollment
GET  /training/my                   → My enrollments
POST /training/{id}/cancel-enroll   → Cancel enrollment
GET  /training/upcoming             → Upcoming trainings
```

### Admin Routes
```
GET  /training/admin                → All trainings
GET  /training/admin/new            → Create form
POST /training/admin/new            → Save training
GET  /training/admin/{id}/edit      → Edit form
POST /training/admin/{id}/edit      → Update training
POST /training/admin/{id}/toggle    → Publish/retract
POST /training/admin/{id}/delete    → Delete training
GET  /training/admin/enrollments    → Pending enrollments
POST /training/admin/enroll/{id}/approve   → Approve
POST /training/admin/enroll/{id}/reject    → Reject
GET  /training/admin/history        → Completed trainings
GET  /training/admin/certified      → Certified trainings
```

---

## 📋 Dashboard Widgets

### Admin Dashboard
```
┌─────────────────────────────────────────┐
│ Formations actives: [Number]            │
└─────────────────────────────────────────┘

┌─────────────────────────────────────────┐
│ Demandes en attente: [Number]           │
│ ┌─────────────────────────────────────┐ │
│ │ Employee | Formation | [✓] [✗]      │ │
│ │ ...     | ...      | [✓] [✗]      │ │
│ └─────────────────────────────────────┘ │
│ [Voir toutes les demandes]              │
└─────────────────────────────────────────┘
```

---

## 🔐 CSRF Token Keys

```php
// Enrollment
'enroll_' . $training->id

// Cancel Enrollment
'cancel_' . $enrollment->id

// Publish/Retract
'publish' . $training->id

// Approve
'approve' . $enrollment->id

// Reject
'reject' . $enrollment->id

// Delete
'delete' . $training->id
```

---

## 🎨 Design Colors

```
Primary:     #6366f1 (Violet)
Success:     #198754 (Green)
Danger:      #dc3545 (Red)
Warning:     #ffc107 (Yellow)
Info:        #0dcaf0 (Cyan)
Light:       #f8fafc (Light Gray)
```

---

## 📱 Responsive Breakpoints

```
Mobile:      0px - 576px   (1 column)
Tablet:      576px - 768px (2 columns)
Desktop:     768px - 992px (3 columns)
Large:       992px+        (4+ columns)
```

---

## ✅ Test Checklist

Admin:
- [ ] Create training → Defaults to Brouillon
- [ ] Publish training → Visible in employee catalog
- [ ] Retract training → Hidden from employee catalog
- [ ] Edit training → Changes reflected
- [ ] Delete training → Removed from system
- [ ] Approve enrollment → Status changes
- [ ] Reject enrollment → Status changes
- [ ] Dashboard shows pending count

Employee:
- [ ] Login → See navigation
- [ ] Browse catalog → See only published
- [ ] Enroll from catalog → Direct submission works
- [ ] Enroll from details → Submission works
- [ ] View details → All info displays
- [ ] See my trainings → All enrollments show
- [ ] Status badge → Correct color and text
- [ ] Cancel pending → Removes enrollment
- [ ] Cannot enroll twice → Proper warning

Security:
- [ ] CSRF tokens present on all forms
- [ ] Cannot bypass auth requirements
- [ ] Cannot cancel others' enrollments
- [ ] Admin-only pages require admin role
- [ ] Flash messages confirm actions

Design:
- [ ] Violet color scheme consistent
- [ ] Bootstrap 5 spacing correct
- [ ] Icons display properly
- [ ] Hover effects work
- [ ] Mobile layout responsive
- [ ] Tablet layout stacks properly
- [ ] Desktop layout uses full width

---

## 🚀 Quick Start Commands

### Check Syntax
```bash
php -l src/Controller/TrainingController.php
```

### Clear Cache
```bash
php bin/console cache:clear
```

### Run Tests
```bash
php bin/phpunit
```

### Start Server
```bash
php -S localhost:8000 -t public/
```

---

## 📞 Support Resources

- **Main Guide**: `TRAINING_WORKFLOW_GUIDE.md`
- **Implementation Details**: `TRAINING_WORKFLOW_IMPLEMENTATION.md`
- **Database Schema**: See Training & TrainingEnrollment entities
- **Style Reference**: Check `assets/styles/app.css` and Bootstrap 5 docs

---

## 🎓 Learning Path

1. **For Admins**: Start with "Create Training" → "Publish" → "View Enrollments"
2. **For Employees**: Start with "Browse Catalog" → "View Details" → "Enroll"
3. **For Developers**: Check controller methods → repository queries → templates

---

## 🔄 Complete User Flow Diagram

```
EMPLOYEE PATH:
Login → Dashboard → Catalog → Browse/Search → Details Page → Enroll → 
My Trainings → Pending Status → Admin Approves → Approved Status → 
Training Complete → Certification

ADMIN PATH:
Login → Dashboard → Create Training → Edit Details → Publish → 
Catalog Shows → Employees Enroll → Dashboard Notifications → 
Manage Enrollments → Approve/Reject → Mark Completed → History
```

---

## 📞 Common Issues & Solutions

| Issue | Solution |
|-------|----------|
| Draft trainings showing in catalog | Check training.status field, ensure admin published it |
| Enrollment fails silently | Check CSRF token in form, verify user is logged in |
| Admin buttons not appearing | Verify user has ROLE_ADMIN role |
| Pending count not updating | Clear Doctrine cache, check database directly |
| Status badge wrong color | Verify enrollment.status value in database |
| Forms missing CSRF token | Add to template: `{{ csrf_token('token_key') }}` |
| Enrollment not cancelling | Check ownership (user must own enrollment) |
| Mobile layout broken | Test at 375px, check CSS media queries |

---

## 🎁 Bonus Features Ready to Implement

- Email notifications (SendGrid/Symfony Mailer)
- Bulk approval of enrollments
- Training capacity limits & waitlist
- Certificate generation & download
- Training feedback surveys
- Manager approval workflows
- Training compliance tracking
- Attendance/completion records

---

**Last Updated:** July 8, 2026  
**Status:** ✅ Production Ready  
**Version:** 1.0.0


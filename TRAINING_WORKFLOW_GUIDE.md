# Training Publication & Enrollment Workflow Guide

## Overview
This guide documents the complete training publication and enrollment workflow in HRFlow, enabling admins to publish trainings and employees to enroll and manage their training requests.

---

## 1. ADMIN WORKFLOW: Publishing Trainings

### Step 1: Create a Training
1. Go to **Admin Dashboard → Gestion des Formations**
2. Click **"+ Créer une formation"** button
3. Fill in the form:
   - **Titre**: Training title (required)
   - **Description**: Detailed description (optional)
   - **Durée**: Duration in hours (required)
   - **Formateur**: Trainer name (optional)
   - **Date de début**: Start date (required, HTML5 date picker)
   - **Date de fin**: End date (optional, for display)
4. Click **"Enregistrer la formation"**
5. Training is created with status **"Brouillon"** (Draft)

### Step 2: Publish Training
1. Go to **Admin Dashboard → Gestion des Formations**
2. Locate the training in the list
3. Click the **Upload Icon Button** (↑) to publish
4. Training status changes to **"Publié"** (Published)
5. Training now appears in **Employee Catalog** and can be enrolled in

### Step 3: Edit or Retract Training
1. Click the **Pencil Icon** to edit training details
2. To retract from catalog, click the **Download Icon** (↓) to return to draft
3. To delete permanently, click the **Trash Icon** with confirmation

---

## 2. EMPLOYEE WORKFLOW: Discovering & Enrolling

### Step 1: Browse Training Catalog
1. Navigate to **Formations → Catalogue des Formations** (main navigation)
2. See cards for all published trainings with:
   - Training title & status badge
   - Trainer name
   - Duration
   - Start date
   - Description preview
3. Two action buttons on each card:
   - **"Détails"** → View full training page
   - **"S'inscrire"** → Enroll directly

### Step 2: View Training Details
1. Click **"Détails"** on any training card
2. Full training page shows:
   - Complete description
   - All training details (duration, trainer, start date, status)
   - **"S'inscrire"** button (if not enrolled)
   - **"Annuler l'inscription"** button (if already enrolled)

### Step 3: Enroll in Training
**From Catalog Card:**
1. Click **"S'inscrire"** button on training card
2. Enrollment request is submitted
3. Redirect to training details page with success message

**From Training Details Page:**
1. Click **"S'inscrire"** button in sidebar
2. Enrollment request is submitted with proper CSRF protection
3. Status shows **"Vous êtes inscrit"** in green alert

### Step 4: View My Trainings
1. Navigate to **Formations → Mes Formations**
2. See all enrollments with:
   - Training title & trainer
   - Enrollment status badge:
     - **"En attente"** (Pending) - awaiting admin approval
     - **"Approuvé"** (Approved) - admin has approved
     - **"Refusé"** (Rejected) - admin rejected enrollment
     - **"Terminé"** (Completed) - training is finished
   - Certification status badge
   - Action buttons: **"Voir détails"** and **"Annuler"** (if pending)

### Step 5: Cancel Enrollment
1. Go to **Mes Formations**
2. Find pending enrollment
3. Click **"Annuler"** button to cancel enrollment request
4. Enrollment is removed from database

---

## 3. ADMIN WORKFLOW: Manage Enrollment Requests

### Step 1: Dashboard Pending Count
1. **Admin Dashboard** displays:
   - **"Formations actives"** stat card shows count of published trainings
   - **"Demandes d'inscriptions aux formations en attente"** section shows first 5 pending enrollments
   - Quick action buttons: **✓ Approve** and **✗ Reject**

### Step 2: Full Enrollment List
1. Go to **Admin Dashboard → Gestion des Formations → Inscriptions Tab**
2. Alternative: Click **"Voir toutes"** link from dashboard section
3. Display shows:
   - **Total en attente** badge with pending count
   - All pending enrollment requests in reverse chronological order
   - For each enrollment:
     - Employee name & email
     - Formation details (trainer, duration)
     - Enrollment date
     - Status badge: **"En attente de validation"**
     - **Approve** button (green)
     - **Reject** button (red)

### Step 3: Approve Enrollment
1. In enrollment list, locate the request
2. Click **"Approuver"** (green checkmark button)
3. Enrollment status changes to **"Approuvé"**
4. Enrollment moves out of pending list
5. Employee receives notification

### Step 4: Reject Enrollment
1. In enrollment list, locate the request
2. Click **"Refuser"** (red X button)
3. Enrollment status changes to **"Refusé"**
4. Enrollment moves out of pending list
5. Employee receives notification

### Step 5: Track Enrollment Progress
1. **Historique Tab**: View completed trainings
2. **Certifications Tab**: View trainings with certifications obtained

---

## Database Schema

### Training Entity
```
- id (Primary Key)
- title (string, required)
- description (text, nullable)
- durationHours (integer, required)
- trainerName (string, nullable)
- startDate (date, required)
- status (string, default: 'draft')
  - Values: 'draft', 'published', 'archived'
- createdAt (datetime, auto-generated)
- trainingEnrollments (OneToMany → TrainingEnrollment)
```

### TrainingEnrollment Entity
```
- id (Primary Key)
- user (ManyToOne → User, required)
- training (ManyToOne → Training, required)
- enrollmentDate (datetime, auto-generated)
- status (string, default: 'pending')
  - Values: 'pending', 'approved', 'rejected', 'completed'
- certificationObtained (boolean, default: false)
- createdAt (datetime, auto-generated)
```

---

## Routes Summary

### Public/Employee Routes
| Route | Method | Controller | Purpose |
|-------|--------|-----------|---------|
| `/training/` | GET | `catalog()` | View published trainings catalog |
| `/training/{id}` | GET | `show()` | View training details |
| `/training/{id}/enroll` | POST | `enroll()` | Submit enrollment request |
| `/training/my` | GET | `myTrainings()` | View my enrollments |
| `/training/{id}/cancel-enrollment` | POST | `cancelEnrollment()` | Cancel pending enrollment |
| `/training/upcoming` | GET | `upcoming()` | View upcoming published trainings |

### Admin Routes
| Route | Method | Controller | Purpose |
|-------|--------|-----------|---------|
| `/training/admin` | GET | `adminList()` | List all trainings |
| `/training/admin/new` | GET/POST | `adminNew()` | Create training |
| `/training/admin/{id}/edit` | GET/POST | `adminEdit()` | Edit training |
| `/training/admin/{id}/toggle-publish` | POST | `adminTogglePublish()` | Publish/retract training |
| `/training/admin/{id}/delete` | POST | `adminDelete()` | Delete training |
| `/training/admin/enrollments` | GET | `adminEnrollments()` | List pending enrollments |
| `/training/admin/enrollment/{id}/approve` | POST | `adminApproveEnrollment()` | Approve enrollment |
| `/training/admin/enrollment/{id}/reject` | POST | `adminRejectEnrollment()` | Reject enrollment |
| `/training/admin/enrollment/{id}/complete` | POST | `adminCompleteEnrollment()` | Mark training as completed |
| `/training/admin/history` | GET | `adminHistory()` | View completed trainings |
| `/training/admin/history/certified` | GET | `adminCertified()` | View certified trainings |

---

## Security Features

### CSRF Protection
All state-changing operations (POST requests) include CSRF tokens:
- **Enrollment**: `csrf_token('enroll_' ~ training.id)`
- **Cancel Enrollment**: `csrf_token('cancel_' ~ enrollment.id)`
- **Publish/Retract**: `csrf_token('publish' ~ training.id)`
- **Approve**: `csrf_token('approve' ~ enrollment.id)`
- **Reject**: `csrf_token('reject' ~ enrollment.id)`

### Authorization
- **Employee Routes**: Protected with `#[IsGranted('ROLE_USER')]`
- **Admin Routes**: Protected with `#[IsGranted('ROLE_ADMIN')]`
- **Ownership Verification**: 
  - Employees can only cancel their own enrollments
  - Access controlled in controller methods

---

## Templates

### Public/Employee Templates
| Template | Purpose |
|----------|---------|
| `training/catalog.html.twig` | Training catalog grid with enroll buttons |
| `training/show.html.twig` | Training details with enrollment sidebar |
| `training/my_trainings.html.twig` | My enrollments list with status badges |
| `training/upcoming.html.twig` | Upcoming published trainings |

### Admin Templates
| Template | Purpose |
|----------|---------|
| `admin/training/list.html.twig` | All trainings with publish/edit/delete buttons |
| `admin/training/new.html.twig` | Create training form |
| `admin/training/edit.html.twig` | Edit training form |
| `admin/training/enrollments.html.twig` | Pending enrollments with approve/reject buttons |

---

## User Experience Flow

### Employee Journey
```
1. Login/Dashboard
2. Navigate to "Catalogue des Formations"
3. Browse published trainings
4. Click training to see details
5. Click "S'inscrire" to submit enrollment
6. Receive flash: "Votre inscription a été soumise"
7. View enrollment in "Mes Formations" with status "En attente"
8. Wait for admin approval
9. Once approved, status changes to "Approuvé"
10. After training, admin marks as "Terminé"
```

### Admin Journey
```
1. Login/Admin Dashboard
2. Create training → Status: "Brouillon"
3. Configure training details
4. Click publish button → Status: "Publié"
5. Training appears in employee catalog
6. Employees enroll → Enrollments marked "pending"
7. Admin Dashboard shows pending count
8. Go to "Validation des Inscriptions"
9. Review enrollment requests
10. Approve or reject each request
11. Track enrollments through completion
12. Mark training as "Terminé"
```

---

## Status Badges & Colors

### Training Status
- **Brouillon** (Draft) - Warning badge (yellow) - Not visible to employees
- **Publié** (Published) - Success badge (green) - Visible in catalog
- **Archivé** (Archived) - Secondary badge (gray) - Archived

### Enrollment Status
- **En attente** (Pending) - Warning badge (yellow) - Awaiting approval
- **Approuvé** (Approved) - Success badge (green) - Approved by admin
- **Refusé** (Rejected) - Danger badge (red) - Rejected by admin
- **Terminé** (Completed) - Primary badge (violet) - Training finished

---

## Responsive Design

All templates are fully responsive:
- **Mobile (375px)**: Single column, stacked buttons
- **Tablet (768px)**: Two columns, flexed layouts
- **Desktop (1200px+)**: Full multi-column layouts with sidebars

---

## Testing Checklist

- [ ] Admin can create training with all fields
- [ ] Draft trainings don't appear in employee catalog
- [ ] Admin can publish training
- [ ] Published training appears in employee catalog
- [ ] Employee can browse catalog and view details
- [ ] Employee can enroll from catalog card or details page
- [ ] Enrollment creates pending request in database
- [ ] Admin dashboard shows pending enrollment count
- [ ] Admin can view all pending enrollments
- [ ] Admin can approve/reject enrollments
- [ ] Employee's "Mes Formations" updates with enrollment status
- [ ] Employee can cancel pending enrollment
- [ ] Admin can mark training as completed
- [ ] Admin can view training history and certifications
- [ ] CSRF tokens prevent unauthorized submissions
- [ ] Ownership verification prevents tampering
- [ ] Mobile layout is responsive

---

## Implementation Notes

### Key Features
1. **Smart Status Management**: Training status controls visibility (draft vs published)
2. **Real-time Dashboard**: Pending enrollment count updates on admin dashboard
3. **Secure Enrollment**: CSRF tokens and ownership verification on all operations
4. **Beautiful UI**: Violet (#6366f1) design system with responsive cards
5. **Complete Lifecycle**: Track training from creation through certification

### Performance Considerations
- Use repository queries to filter trainings by status
- Dashboard shows first 5 pending enrollments to keep queries efficient
- Enrollments table uses reverse chronological order (newest first)
- Leverage Doctrine relationships for efficient data fetching

### Future Enhancements
- Email notifications when enrollments are approved/rejected
- Bulk enrollment approval for admins
- Training capacity limits and waitlist
- Employee training certificates
- Training completion surveys
- Manager approval workflows


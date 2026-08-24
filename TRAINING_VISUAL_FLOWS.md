# Training Workflow - Visual Flow Diagrams

---

## 📊 Complete System Architecture

```
┌─────────────────────────────────────────────────────────────────┐
│                     HRFlow Training System                       │
├─────────────────────────────────────────────────────────────────┤
│                                                                   │
│  ┌──────────────────────┐          ┌──────────────────────┐     │
│  │   ADMIN INTERFACE    │          │ EMPLOYEE INTERFACE   │     │
│  ├──────────────────────┤          ├──────────────────────┤     │
│  │ • Create Training    │          │ • Browse Catalog     │     │
│  │ • Publish/Retract    │          │ • View Details       │     │
│  │ • Edit Training      │          │ • Enroll             │     │
│  │ • Delete Training    │          │ • Cancel Enrollment  │     │
│  │ • View Enrollments   │          │ • Track Status       │     │
│  │ • Approve/Reject     │          │ • View My Trainings  │     │
│  │ • Track History      │          │                      │     │
│  │ • View Certifications│          │                      │     │
│  └──────────────────────┘          └──────────────────────┘     │
│         ▲                                    ▲                    │
│         │                                    │                    │
│  ┌──────┴──────────────────┬─────────────────┴──────┐           │
│  │                         │                        │           │
│  ▼                         ▼                        ▼           │
│ ┌────────────┐       ┌──────────────┐      ┌─────────────┐     │
│ │ Training   │       │ Training     │      │ Enrollment  │     │
│ │ Controller │──────►│ Entity +     │──────┤ Entity      │     │
│ │            │       │ Repositories │      │             │     │
│ └────────────┘       └──────────────┘      └─────────────┘     │
│         ▲                                    ▲                    │
│         │                                    │                    │
│         └────────────────────┬───────────────┘                   │
│                              │                                    │
│                         ┌────▼────┐                              │
│                         │Database  │                              │
│                         │(Doctrine)│                              │
│                         └──────────┘                              │
│                                                                   │
└─────────────────────────────────────────────────────────────────┘
```

---

## 🏭 Training Creation & Publication Flow

```
ADMIN CREATES TRAINING
         │
         ▼
    ┌─────────────────────────────────┐
    │ /training/admin/new             │
    │ Click "Créer une formation"     │
    └─────────────────────────────────┘
         │
         ▼
    ┌─────────────────────────────────┐
    │ Fill Form:                      │
    │ • Title                         │
    │ • Description                   │
    │ • Duration                      │
    │ • Trainer                       │
    │ • Start Date                    │
    └─────────────────────────────────┘
         │
         ▼
    ┌─────────────────────────────────┐
    │ Submit Form                     │
    │ POST /training/admin/new        │
    │ Save to Database                │
    └─────────────────────────────────┘
         │
         ▼
    ┌──────────────────────────────────────────┐
    │ Training Created with Status: "Brouillon" │
    │ NOT visible to employees yet             │
    │ Badge: 🟡 Brouillon                      │
    └──────────────────────────────────────────┘
         │
         ▼
    ┌──────────────────────────────────────────┐
    │ Admin List Page                          │
    │ See training with Upload Icon ↑          │
    │ Click Upload Icon to PUBLISH             │
    └──────────────────────────────────────────┘
         │
         ▼
    ┌──────────────────────────────────────────┐
    │ POST /training/admin/{id}/toggle-publish │
    │ CSRF Token: publish{id}                  │
    │ Status: draft → published                │
    └──────────────────────────────────────────┘
         │
         ▼
    ┌──────────────────────────────────────────┐
    │ Training Published!                      │
    │ Status: "Publié"                         │
    │ NOW visible in employee catalog          │
    │ Badge: 🟢 Publié                         │
    │ Dashboard stat updates: +1                │
    └──────────────────────────────────────────┘
```

---

## 👤 Employee Enrollment Flow

```
EMPLOYEE BROWSING
         │
         ▼
    ┌─────────────────────────────────┐
    │ Login to HRFlow                 │
    │ Navigate: Formations Menu       │
    └─────────────────────────────────┘
         │
         ▼
    ┌─────────────────────────────────────────────┐
    │ Catalogue des Formations Page               │
    │ /training/                                  │
    │ Shows ONLY Published Trainings              │
    │ findPublished() query filters by status     │
    └─────────────────────────────────────────────┘
         │
         ▼
    ┌────────────────────────────────────────────────────────┐
    │ Training Card Display                                  │
    │ ┌──────────────────────────────────────────────────┐   │
    │ │ Title: Formation XYZ        🟢 Publié           │   │
    │ │ Trainer: John Doe                               │   │
    │ │ Duration: 8h                                    │   │
    │ │ Start: 15/07/2026                              │   │
    │ │ Description: Lorem ipsum...                    │   │
    │ └──────────────────────────────────────────────────┘   │
    │ ┌──────────────────────────────────────────────────┐   │
    │ │ [Détails] [S'inscrire]                          │   │
    │ └──────────────────────────────────────────────────┘   │
    └────────────────────────────────────────────────────────┘
         │
    ┌────┴────────────────────────────┐
    │                                  │
    ▼                                  ▼
PATH A: Direct Enroll             PATH B: View Details
    │                                  │
    ▼                                  ▼
Click "S'inscrire"            Click "Détails"
    │                                  │
    ▼                                  ▼
POST /training/{id}/enroll    GET /training/{id}
    │                                  │
    ▼                                  ▼
CSRF: enroll_{id}             Training Details Page
    │                                  │
    ▼                                  ▼
Create Enrollment             Sidebar: Enrollment Card
Status: pending               ┌──────────────────────┐
    │                         │ [S'inscrire] button  │
    │                         │ CSRF: enroll_{id}    │
    │                         └──────────────────────┘
    │                                  │
    │                                  ▼
    │                            Click "S'inscrire"
    │                                  │
    └────────────┬─────────────────────┘
                 │
                 ▼
    ┌────────────────────────────────────┐
    │ TrainingEnrollment Created!        │
    │ • user_id: Employee ID             │
    │ • training_id: Training ID         │
    │ • status: pending                  │
    │ • enrollmentDate: NOW              │
    └────────────────────────────────────┘
                 │
                 ▼
    ┌────────────────────────────────────┐
    │ Flash Message:                     │
    │ "Votre inscription a été soumise"  │
    │ "avec succès!"                     │
    └────────────────────────────────────┘
                 │
                 ▼
    ┌────────────────────────────────────┐
    │ Redirect to Training Details       │
    │ Show: "Vous êtes inscrit" alert    │
    │ Status badge: 🟡 En attente       │
    └────────────────────────────────────┘
```

---

## 👨‍💼 Admin Enrollment Management Flow

```
ADMIN DASHBOARD
         │
         ▼
    ┌─────────────────────────────────┐
    │ Admin Dashboard                 │
    │ Stat Card: Demandes en attente  │
    │ Shows: [5] pending enrollments  │
    └─────────────────────────────────┘
         │
    ┌────┴────────────────────────────────┐
    │                                     │
    ▼                                     ▼
Option 1: Quick Actions            Option 2: Full List
(Dashboard Table)                  (Dedicated Page)
    │                                     │
    ▼                                     ▼
Shows first 5 pending          Click "Voir toutes"
    │                                     │
    ▼                                     ▼
    │                        /training/admin/enrollments
    │                                     │
    │                                     ▼
    │                        Enrollment List Page
    │                        Shows ALL pending
    │                                     │
    │      ┌──────────────────────────────┤
    │      │                              │
    │      ▼                              ▼
    │   Each Enrollment Card:         Enrollment Card:
    │   ┌──────────────────────┐      ┌──────────────────────┐
    │   │ Employee: Jane Doe   │      │ Employee: Jane Doe   │
    │   │ Formation: XYZ       │      │ Email: jane@...      │
    │   │ Date: 15/07/2026     │      │ Formation: XYZ       │
    │   │ [✓ Approve]          │      │ Duration: 8h         │
    │   │ [✗ Reject]           │      │ Trainer: John        │
    │   └──────────────────────┘      │ Enrolled: 10/07 9am  │
    │      │                          │ Status: En attente   │
    │      │                          │ [✓ Approuver]        │
    │      │                          │ [✗ Refuser]          │
    │      │                          └──────────────────────┘
    │      │                              │
    └──────┼──────────────────────────────┤
           │                              │
           ▼                              ▼
    POST /training/admin/        POST /training/admin/
    enrollment/{id}/approve      enrollment/{id}/reject
    CSRF: approve{id}            CSRF: reject{id}
           │                              │
           ▼                              ▼
    Update status:               Update status:
    pending → approved           pending → rejected
           │                              │
           ▼                              ▼
    ┌──────────────────────┐     ┌──────────────────────┐
    │ Enrollment Approved! │     │ Enrollment Rejected! │
    │ Flash Message:       │     │ Flash Message:       │
    │ "Approuvée"          │     │ "Refusée"            │
    │ Status: 🟢 Approuvé │     │ Status: 🔴 Refusé   │
    │                      │     │                      │
    │ Removed from:        │     │ Removed from:        │
    │ • Pending list       │     │ • Pending list       │
    │ • Dashboard count    │     │ • Dashboard count    │
    └──────────────────────┘     └──────────────────────┘
```

---

## 📱 User Interface Layout - Desktop View

```
┌──────────────────────────────────────────────────────────────────┐
│ Navigation Bar                                                    │
│ Logo | Formations ▼ | Dashboard | Admin ▼ | Profile | Logout    │
└──────────────────────────────────────────────────────────────────┘

TRAINING CATALOG VIEW
┌──────────────────────────────────────────────────────────────────┐
│ Catalogue des Formations                                          │
│ [Mes Formations] [Formations à venir]                            │
├──────────────────────────────────────────────────────────────────┤
│                                                                   │
│ ┌─────────────────┐  ┌─────────────────┐  ┌─────────────────┐  │
│ │  TRAINING 1     │  │  TRAINING 2     │  │  TRAINING 3     │  │
│ │ 🟢 Publié       │  │ 🟢 Publié       │  │ 🟢 Publié       │  │
│ │ Trainer: John   │  │ Trainer: Jane   │  │ Trainer: Bob    │  │
│ │ Duration: 8h    │  │ Duration: 16h   │  │ Duration: 4h    │  │
│ │ Start: 15/7     │  │ Start: 20/7     │  │ Start: 22/7     │  │
│ │ Description...  │  │ Description...  │  │ Description...  │  │
│ │                 │  │                 │  │                 │  │
│ │ [Détails]       │  │ [Détails]       │  │ [Détails]       │  │
│ │ [S'inscrire]    │  │ [S'inscrire]    │  │ [S'inscrire]    │  │
│ └─────────────────┘  └─────────────────┘  └─────────────────┘  │
│                                                                   │
└──────────────────────────────────────────────────────────────────┘

TRAINING DETAILS VIEW
┌──────────────────────────────────────────────────────────────────┐
│ Formation XYZ          [Retour au catalogue]                      │
├────────────────────────────────────┬────────────────────────────┤
│ MAIN CONTENT (8 cols)              │ SIDEBAR (4 cols)           │
│                                    │                            │
│ Description                        │ 🟢 PUBLIÉ                  │
│ ┌───────────────────────┐          │                            │
│ │ Lorem ipsum dolor...  │          │ ┌────────────────────────┐ │
│ │ Sed ut perspiciatis...│          │ │ [S'inscrire]           │ │
│ └───────────────────────┘          │ │ (Large Button Violet)  │ │
│                                    │ └────────────────────────┘ │
│ Details Grid                       │                            │
│ ┌─────┐ ┌─────┐ ┌─────┐ ┌──────┐  │ Status: En attente        │
│ │8h   │ │John │ │15/7 │ │Publié│  │ ┌────────────────────────┐ │
│ │Durée│ │Formateur│Début │Statut│  │ │ [Annuler inscription]  │ │
│ └─────┘ └─────┘ └─────┘ └──────┘  │ └────────────────────────┘ │
│                                    │                            │
│ Metadata                           │ ID Formation: 42           │
│ ┌────────────────────┐             │ Créée: 08/07/2026         │
│ │ ID: 42             │             │                            │
│ │ Created: 08/07/2026│             │                            │
│ └────────────────────┘             │                            │
│                                    │                            │
└────────────────────────────────────┴────────────────────────────┘

MY TRAININGS VIEW
┌──────────────────────────────────────────────────────────────────┐
│ Mes Formations                          [+ Parcourir le catalogue]│
├──────────────────────────────────────────────────────────────────┤
│                                                                   │
│ ┌──────────────────────────────────────────────────────────────┐ │
│ │ Formation XYZ             │  Status:                          │ │
│ │ Trainer: John Doe         │  🟡 En attente                   │ │
│ │ Start: 15/7| Duration: 8h│                                  │ │
│ │                           │  Certification:                  │ │
│ │ [Voir détails] [Annuler]  │  ⚪ Non obtenue                  │ │
│ └──────────────────────────────────────────────────────────────┘ │
│                                                                   │
│ ┌──────────────────────────────────────────────────────────────┐ │
│ │ Formation ABC             │  Status:                          │ │
│ │ Trainer: Jane Smith       │  🟢 Approuvé                     │ │
│ │ Start: 20/7 | Duration: 16h│                                │ │
│ │                           │  Certification:                  │ │
│ │ [Voir détails]            │  ✅ Obtenue                      │ │
│ └──────────────────────────────────────────────────────────────┘ │
│                                                                   │
└──────────────────────────────────────────────────────────────────┘
```

---

## 🔄 Status Progression Diagram

```
TRAINING LIFECYCLE
┌──────────────┐
│  Brouillon   │ (Draft - Not visible to employees)
│  🟡 Drafted  │
└──────┬───────┘
       │ Admin: Click Publish ↑
       ▼
┌──────────────────┐
│  Publié          │ (Published - Visible in catalog)
│  🟢 Published    │
└──────┬───────────┘
       │ Employees enroll
       ▼
ENROLLMENT CREATED (Pending)


ENROLLMENT LIFECYCLE
┌──────────────────┐
│  En attente      │ (Pending - Awaiting approval)
│  🟡 Pending      │
└──────┬───────────┘
       │ Admin: Approve or Reject
       ├─────────────────┬────────────────────┐
       │                 │                    │
       ▼                 ▼                    ▼
┌──────────────┐   ┌──────────────┐   ┌──────────────┐
│  Approuvé    │   │  Refusé      │   │              │
│  🟢 Approved │   │  🔴 Rejected │   │              │
└──────┬───────┘   └──────────────┘   │              │
       │                                │              │
       │ Training completes            │              │
       ▼                                │              │
┌──────────────────┐                   │              │
│  Terminé         │                   │              │
│  🟣 Completed    │                   │              │
│                  │                   │              │
│ Can now award    │                   │              │
│ certification    │                   │              │
└──────────────────┘                   │              │
```

---

## 🔐 Security Token Map

```
REQUEST FLOW WITH CSRF TOKENS

                    ADMIN ACTIONS
        ┌─────────────────────────────────────┐
        │                                     │
        ▼                                     ▼
   Create Training              Publish/Retract
   (GET shows form)             POST /training/admin/{id}/toggle
                                Token: csrf_token('publish{id}')
   Approve Enrollment           
   POST /training/admin/        Reject Enrollment
   enrollment/{id}/approve      POST /training/admin/
   Token: csrf_token('approve') enrollment/{id}/reject
                                Token: csrf_token('reject')

        ┌─────────────────────────────────────┐
        │       EMPLOYEE ACTIONS              │
        │                                     │
        ▼                                     ▼
    Enroll in Training          Cancel Enrollment
    POST /training/{id}/enroll  POST /training/{id}/
    Token: csrf_token('enroll_' cancel-enrollment
    {id}')                      Token: csrf_token('cancel_'
                                {id}')
```

---

## 📊 Database Relationship Diagram

```
┌────────────────────────────┐
│        User Entity         │
├────────────────────────────┤
│ id: int (PK)               │
│ email: string              │
│ password: string           │
│ name: string               │
│ roles: array               │
└──────────┬──────────────────┘
           │ OneToMany
           │ (inverse side)
           ▼
┌────────────────────────────────────┐
│   TrainingEnrollment Entity        │
├────────────────────────────────────┤
│ id: int (PK)                       │
│ user_id: int (FK) ◄────────────────┤
│ training_id: int (FK) ◄────┐       │
│ status: string             │       │
│ enrollmentDate: datetime   │       │
│ certificationObtained: bool│       │
│ createdAt: datetime        │       │
└────────────────────────────────────┘
           ▲
           │ ManyToOne
           │
┌──────────┴──────────────────────┐
│      Training Entity            │
├─────────────────────────────────┤
│ id: int (PK)                    │
│ title: string                   │
│ description: text               │
│ durationHours: int              │
│ trainerName: string             │
│ startDate: date                 │
│ status: string (draft/pub/arch) │
│ createdAt: datetime             │
└─────────────────────────────────┘
```

---

## 🎬 Complete User Journey Timeline

```
TIME     EMPLOYEE                      SYSTEM                  ADMIN
────     ────────                      ──────                  ─────
T0                                                     Logs in
T1                                                     Creates Training
T2                                                     Sets Status: Draft
T3                                                     Sees Draft Badge
T4                                                     Clicks Publish ↑
T5                                     Updates Status: Published
T6       Logs in
T7       Navigates to Catalog          Query: findPublished()
T8       Sees Training                 Returns Published Only
T9       Clicks "Détails"              Shows Full Page
T10      Reviews Details               Displays Sidebar
T11      Clicks "S'inscrire"           POST /training/{id}/enroll
T12                                    Creates Enrollment (pending)
T13      Sees Flash Message            Shows Success Alert
T14      Redirects to Details          Shows "En attente" Badge
T15      Navigates to "Mes Formations" Query: findByUser()
T16      Sees Enrollment               Shows Yellow Status Badge
T17                                                     Checks Dashboard
T18                                    Dashboard Query: pending count
T19                                    Shows: 1 Pending                        
T20                                                     Clicks "Voir toutes"
T21                                    Shows Enrollment List
T22                                                     Reviews Enrollment
T23                                                     Clicks "Approuver"
T24                                    Updates: status → approved
T25                                    Updates: pending count → 0
T26      Navigates to "Mes Formations" Query: findByUser()
T27      Sees Status Updated           Shows Green Badge: Approuvé
T28      Completes Training
T29                                                     Marks as "Terminé"
T30      Sees Certificate              Badge Changes to Purple
```

---

## 📱 Responsive Mobile View

```
MOBILE (375px)
┌─────────────────┐
│ ☰ HRFlow        │
├─────────────────┤
│ Catalogue       │
│                 │
│ ┌─────────────┐ │
│ │ Formation 1 │ │
│ │ 🟢 Publié   │ │
│ │ Trainer: J. │ │
│ │ 8h - 15/7   │ │
│ │             │ │
│ │ Description │ │
│ │             │ │
│ │ [Détails]   │ │
│ │[S'inscrire] │ │
│ └─────────────┘ │
│                 │
│ ┌─────────────┐ │
│ │ Formation 2 │ │
│ │ 🟢 Publié   │ │
│ │ Trainer: J. │ │
│ │ 16h - 20/7  │ │
│ │             │ │
│ │ Description │ │
│ │             │ │
│ │ [Détails]   │ │
│ │[S'inscrire] │ │
│ └─────────────┘ │
│                 │
└─────────────────┘

MOBILE DETAILS
┌─────────────────┐
│ Formation XYZ   │
│ [←]             │
├─────────────────┤
│ Trainer: John   │
│ 8h - 15/7/2026  │
│ 🟢 Publié       │
│                 │
│ Description:    │
│ Lorem ipsum...  │
│                 │
│ [S'inscrire]    │ (Full Width)
│                 │
│ ID: 42          │
│ Created: 8/7    │
└─────────────────┘
```

---

**Visual flows complete! Use these diagrams for presentations, documentation, or team onboarding.**


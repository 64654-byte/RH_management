# 🧭 Navigation Guide - Updated Navbar

## Overview

The navbar has been updated with new links for Employee Profiles and Training Management. The design maintains the violet and white brand aesthetic.

---

## Employee Navbar (ROLE_EMPLOYEE)

```
┌─────────────────────────────────────────────────────────────────────────┐
│ 🟣 HRFlow  │ Dashboard │ Mon Profil │ Catalogue Formations │ Congé │ ... │
└─────────────────────────────────────────────────────────────────────────┘
```

### Links Available

| Link | Icon | Route | Purpose |
|------|------|-------|---------|
| **Dashboard** | grid-1x2-fill | `/employee` | View leave/permission requests |
| **Mon Profil** | person-badge-fill | `/profile` | View/edit personal profile ⭐ NEW |
| **Catalogue Formations** | book-fill | `/training` | Browse training courses ⭐ NEW |
| **Nouveau congé** | calendar-plus | `/employee/leave/new` | Create leave request |
| **Nouvelle autorisation** | clock-history | `/employee/permission/new` | Create permission request |

### Active State

The navbar highlights the current page with:
- Violet background color
- Violet text color
- Updated in real-time based on current route

### Responsive Design

- **Desktop**: All links visible
- **Tablet**: All links visible (wrapped as needed)
- **Mobile**: Hamburger menu ☰ (click to expand/collapse)

---

## Admin Navbar (ROLE_ADMIN)

```
┌─────────────────────────────────────────────────────────────────────────────┐
│ 🟣 HRFlow  │ Dashboard │ Gestion Personnel │ Gestion Formations │ Inscriptions🔔│ ...
└─────────────────────────────────────────────────────────────────────────────┘
```

### Links Available

| Link | Icon | Route | Purpose |
|------|------|-------|---------|
| **Dashboard** | grid-1x2-fill | `/admin` | Overview & pending requests |
| **Gestion Personnel** | people-fill | `/admin/users` | Manage employee list |
| **Gestion Formations** | book-fill | `/admin/training` | Manage training catalog ⭐ NEW |
| **Inscriptions** | clipboard-check | `/admin/training/enrollments` | Validate enrollments 🔔 NEW |
| **Archives** | archive-fill | `/admin/archives` | View history |

### Special Features

#### Inscriptions Badge 🔔
- Shows count of **pending** training enrollments
- Red badge `badge bg-danger`
- Updates in real-time
- Alerts admin to pending requests

**Example:**
```
Inscriptions 5  ← 5 pending enrollments
```

### Active State

The navbar highlights the current section:
- Exact route match for specific pages
- Pattern match for related routes (e.g., all training routes active when on training page)
- Violet background on active link

### Responsive Design

- **Desktop**: All links visible
- **Tablet**: All links visible (may wrap)
- **Mobile**: Hamburger menu ☰ (expands on click)

---

## User Profile Dropdown

Both roles have a dropdown in the top-right:

```
┌──────────────────────┐
│ 👤 John Doe          │  ← Click to expand
└──────────────────────┘

Expanded:
┌──────────────────────────────────────────┐
│ john.doe@company.com                    │
├──────────────────────────────────────────┤
│ 🚪 Déconnexion (Logout)                 │
└──────────────────────────────────────────┘
```

---

## Complete Navigation Trees

### Employee Navigation Tree

```
HRFlow Navbar
├─ Dashboard
│  └─ Shows recent leaves/permissions
├─ Mon Profil ⭐ NEW
│  ├─ View Profile → /profile
│  └─ Edit Profile → /profile/edit
├─ Catalogue Formations ⭐ NEW
│  ├─ Browse Trainings → /training
│  ├─ Upcoming Trainings → /training/upcoming
│  ├─ My Trainings → /training/my
│  └─ Training Details → /training/{id}
├─ Nouveau congé
│  └─ Create Leave → /employee/leave/new
├─ Nouvelle autorisation
│  └─ Create Permission → /employee/permission/new
└─ Profile Menu (dropdown)
   └─ Logout
```

### Admin Navigation Tree

```
HRFlow Navbar
├─ Dashboard
│  ├─ Stats (Leaves, Permissions, Employees, Trainings)
│  └─ Recent Requests (all types including enrollments)
├─ Gestion Personnel
│  ├─ Employee List → /admin/users
│  ├─ Create Employee → /admin/users/new
│  ├─ Edit Employee → /admin/users/{id}/edit
│  └─ Delete Employee → /admin/users/{id}/delete
├─ Gestion Formations ⭐ NEW
│  ├─ Training List → /admin/training
│  ├─ Create Training → /admin/training/new
│  ├─ Edit Training → /admin/training/{id}/edit
│  └─ Delete Training → /admin/training/{id}/delete
├─ Inscriptions 🔔 NEW (with badge)
│  ├─ Pending Enrollments → /admin/training/enrollments
│  ├─ Approve Enrollment → POST
│  ├─ Reject Enrollment → POST
│  ├─ History → /admin/training/history
│  └─ Certifications → /admin/training/history/certified
├─ Archives
│  └─ View All Requests → /admin/archives
└─ Profile Menu (dropdown)
   └─ Logout
```

---

## CSS Classes Used

### Navbar Components
```css
.navbar-hrflow              /* Main navbar container */
.navbar-brand-hrflow        /* HRFlow logo/brand */
.nav-link-hrflow            /* Navigation link */
.nav-link-hrflow.active     /* Active link state */
.nav-link-hrflow:hover      /* Hover state */
```

### Color Variables
```css
--hr-primary: #6366f1              /* Violet */
--hr-primary-bg: #eef2ff           /* Soft violet */
--hr-primary-light: #a5b4fc        /* Light violet */
```

---

## Route Active Detection

The navbar uses Twig's `app.request.attributes.get('_route')` to determine which link is active:

### Exact Match
```twig
{% if app.request.attributes.get('_route') == 'employee_profile_show' ? 'active' %}
```

### Pattern Match (starts with)
```twig
{% if app.request.attributes.get('_route') starts with 'training_' ? 'active' %}
```

This means:
- Clicking on "Catalogue Formations" activates when on `/training`, `/training/upcoming`, `/training/{id}`, etc.
- All training-related routes show the "Catalogue Formations" link as active

---

## Icons Used

All icons are from Bootstrap Icons v1.11.3:

| Icon | Bootstrap Class | Usage |
|------|-----------------|-------|
| 🟣 | bi-layers-fill | HRFlow logo |
| 📊 | bi-grid-1x2-fill | Dashboard |
| 👥 | bi-people-fill | Employees |
| 📖 | bi-book-fill | Trainings |
| 📋 | bi-clipboard-check | Enrollments/Inscriptions |
| 📅 | bi-calendar-plus | New Leave |
| ⏰ | bi-clock-history | New Permission |
| 📦 | bi-archive-fill | Archives |
| 👤 | bi-person-badge-fill | Profile |
| 👤🔘 | bi-person-circle | User dropdown |

---

## Mobile Hamburger Menu

When screen is small (< 992px):

1. **Click hamburger** (☰) to toggle menu
2. **Menu slides out** from top
3. Shows all navigation items
4. Click any item to navigate
5. Menu closes after click (Bootstrap default)

### Mobile Menu Markup
```html
<button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
    <span class="navbar-toggler-icon"></span>
</button>
<div class="collapse navbar-collapse" id="navbarNav">
    <!-- All nav items here -->
</div>
```

---

## How to Test

### Test Employee Links
1. Login as employee
2. Verify navbar shows 5 items: Dashboard, Mon Profil, Catalogue Formations, Nouveau congé, Nouvelle autorisation
3. Click "Mon Profil" → should go to `/profile`
4. Click "Catalogue Formations" → should go to `/training`
5. Verify active highlighting changes as you navigate

### Test Admin Links
1. Login as admin
2. Verify navbar shows 5 items: Dashboard, Gestion Personnel, Gestion Formations, Inscriptions, Archives
3. Click "Inscriptions" → should show badge with count
4. Click each link → verify route changes
5. Verify active highlighting updates

### Test Responsive
1. Open browser dev tools (F12)
2. Set to mobile view (375px width)
3. Verify hamburger menu appears
4. Click hamburger → menu expands
5. Click a link → menu closes and navigates

---

## Styling Customization

### Change Navbar Background
In `base.html.twig` CSS:
```css
.navbar-hrflow {
    background: rgba(255,255,255,0.85);  /* Change here */
}
```

### Change Link Color
```css
.nav-link-hrflow {
    color: #475569 !important;  /* Change here */
}

.nav-link-hrflow:hover {
    color: var(--hr-primary) !important;  /* Change here */
}
```

### Change Active Color
```css
.nav-link-hrflow.active {
    color: var(--hr-primary) !important;
    background: var(--hr-primary-bg);  /* Change here */
}
```

---

## Performance Notes

- Navbar is sticky (stays at top when scrolling)
- Uses Bootstrap 5 for responsive behavior
- No JavaScript required for basic functionality
- CSS transitions smooth (0.2s)
- Icons load from CDN (cached)

---

## Accessibility

The navbar includes:
- ✅ Proper semantic HTML (`<nav>`, `<button>`)
- ✅ ARIA attributes for dropdowns
- ✅ Keyboard navigation support
- ✅ High contrast text
- ✅ Proper icon labeling
- ✅ Focus states for keyboard users

---

## Summary

The updated navbar provides seamless access to all new modules while maintaining the existing interface. Employees see their profile and training links, admins see full management capabilities, and both can quickly navigate to relevant sections.

**Key Improvements:**
✅ New modules visible and accessible  
✅ Consistent with existing design  
✅ Mobile-friendly  
✅ Clear visual hierarchy  
✅ Real-time badge updates  
✅ Intuitive navigation flow  

---

*Last Updated: July 8, 2026*


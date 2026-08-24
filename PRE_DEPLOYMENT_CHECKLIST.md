# ✅ Pre-Deployment Checklist - HRFlow

Complete this checklist before deploying to production.

---

## 📋 PHASE 1: LOCAL VERIFICATION (Development)

### Database
- [ ] Migration executed: `php bin/console doctrine:migrations:migrate`
- [ ] All tables created in database
- [ ] Foreign keys configured correctly
- [ ] No database errors in logs: `var/log/dev.log`

### Backend Code
- [ ] All entities created:
  - [ ] EmployeeProfile.php
  - [ ] Training.php
  - [ ] TrainingEnrollment.php
  - [ ] User.php (updated)
  
- [ ] All controllers created:
  - [ ] EmployeeProfileController.php
  - [ ] TrainingController.php
  - [ ] AdminController.php (updated)
  
- [ ] All repositories created:
  - [ ] EmployeeProfileRepository.php
  - [ ] TrainingRepository.php
  - [ ] TrainingEnrollmentRepository.php
  
- [ ] All forms created:
  - [ ] EmployeeProfileType.php
  - [ ] TrainingType.php
  - [ ] TrainingEnrollmentType.php

### Frontend/Templates
- [ ] All templates created:
  - [ ] templates/base.html.twig (navbar updated)
  - [ ] templates/employee/dashboard.html.twig (updated)
  - [ ] templates/employee/profile/show.html.twig
  - [ ] templates/employee/profile/edit.html.twig
  - [ ] templates/training/catalog.html.twig
  - [ ] templates/training/show.html.twig
  - [ ] templates/training/my_trainings.html.twig
  - [ ] templates/admin/dashboard.html.twig (updated)
  - [ ] templates/admin/training/list.html.twig
  - [ ] templates/admin/training/new.html.twig
  - [ ] templates/admin/training/edit.html.twig
  - [ ] templates/admin/training/enrollments.html.twig

### Cache & Configuration
- [ ] Cache cleared: `php bin/console cache:clear`
- [ ] Routes verified: `php bin/console debug:router`
- [ ] Services verified: `php bin/console debug:container`
- [ ] Configuration valid: `php bin/console config:dump`

---

## 🧪 PHASE 2: FUNCTIONAL TESTING (Development Server)

### Navigation & Routing
- [ ] Navbar displays correctly
- [ ] Employee links visible for ROLE_EMPLOYEE:
  - [ ] Dashboard
  - [ ] Mon Profil
  - [ ] Catalogue Formations
  - [ ] Nouveau congé
  - [ ] Nouvelle autorisation
  
- [ ] Admin links visible for ROLE_ADMIN:
  - [ ] Dashboard
  - [ ] Gestion Personnel
  - [ ] Gestion Formations
  - [ ] Inscriptions (with pending count)
  - [ ] Archives

### Employee Profile Module
- [ ] `/profile` loads without errors
- [ ] Profile displays personal information
- [ ] Profile displays professional information
- [ ] Profile displays administrative documents
- [ ] `/profile/edit` form loads
- [ ] Form validates correctly
- [ ] Form submits successfully
- [ ] CSRF token present on form

### Training Catalog Module
- [ ] `/training` loads and displays trainings
- [ ] Training cards display correctly
- [ ] Training details (`/training/{id}`) load
- [ ] "S'inscrire" button functional
- [ ] "Mes Formations" link works
- [ ] "Formations à venir" filter works
- [ ] Empty state displays when no trainings

### Admin Dashboard
- [ ] Admin dashboard loads
- [ ] 4 statistics cards display (Congés, Autorisations, Employés, Formations)
- [ ] Pending enrollments section displays
- [ ] Enrollments count badge shows correct number

### Admin Training Management
- [ ] `/admin/training` displays training list
- [ ] "Créer une formation" button works
- [ ] Edit/Delete buttons functional
- [ ] Training table displays correctly
- [ ] Status badges color-coded

### Admin Enrollment Validation
- [ ] `/admin/training/enrollments` loads
- [ ] Pending enrollments display as cards
- [ ] Employee information shows
- [ ] Training details show in each card
- [ ] "Approuver" button functional
- [ ] "Refuser" button functional
- [ ] CSRF tokens present on buttons
- [ ] Empty state displays when no pending

---

## 🎨 PHASE 3: DESIGN & UX TESTING

### Visual Design
- [ ] Violet (#6366f1) primary color consistent
- [ ] White backgrounds on cards
- [ ] Proper spacing and padding
- [ ] Bootstrap 5 grid responsive
- [ ] Icons from Bootstrap Icons display correctly

### Responsive Design
Test on multiple screen sizes:

**Mobile (375px)**
- [ ] Single column layout
- [ ] Navigation collapses to hamburger menu
- [ ] Buttons stack vertically
- [ ] Text readable (16px minimum)
- [ ] No horizontal scroll

**Tablet (768px)**
- [ ] Two column layout where appropriate
- [ ] Tables have horizontal scroll if needed
- [ ] Navigation visible or accessible
- [ ] Touch targets adequate size

**Desktop (1200px+)**
- [ ] Three+ column layouts
- [ ] Tables full-width
- [ ] Sidebar visible
- [ ] All features accessible

### Animations & Interactions
- [ ] Fade-in-up animations on page load
- [ ] Hover effects on cards
- [ ] Button hover states visible
- [ ] Smooth transitions (not jarring)
- [ ] Animations don't block interactions

### Accessibility
- [ ] Links have descriptive text (not "Click here")
- [ ] Images have alt text
- [ ] Form labels associated with inputs
- [ ] Error messages clear and helpful
- [ ] Keyboard navigation works
- [ ] Tab order logical

---

## 🔒 PHASE 4: SECURITY TESTING

### CSRF Protection
- [ ] All POST forms include CSRF token
- [ ] Token validates on submission
- [ ] Invalid token shows error
- [ ] Token regenerates after use

### Authentication & Authorization
- [ ] Unauthenticated users redirected to login
- [ ] Employee can't access admin routes
- [ ] Admin can access all routes
- [ ] 403 error for unauthorized access
- [ ] User can only edit own profile

### Input Validation
- [ ] Empty required fields rejected
- [ ] Invalid email rejected
- [ ] Special characters sanitized
- [ ] XSS attempts blocked
- [ ] SQL injection prevented

### Secure Headers
- [ ] No sensitive data in cookies
- [ ] Sessions properly configured
- [ ] Passwords never displayed/logged
- [ ] File uploads validated

---

## ⚡ PHASE 5: PERFORMANCE TESTING

### Page Load Times
- [ ] Dashboard loads < 2 seconds
- [ ] Training catalog loads < 2 seconds
- [ ] Profile page loads < 1.5 seconds
- [ ] Admin pages load < 2 seconds

### Database Performance
- [ ] No N+1 query problems
- [ ] Eager loading implemented where needed
- [ ] Query count reasonable (< 10 per page)
- [ ] Database connection stable

### Frontend Performance
- [ ] CSS loads from CDN (no blocking)
- [ ] Bootstrap JS loads properly
- [ ] Icons display quickly
- [ ] No 404 errors in network tab
- [ ] No console errors

### Caching
- [ ] Browser caching configured
- [ ] Static assets cached
- [ ] Cache headers set correctly

---

## 📊 PHASE 6: DATA INTEGRITY TESTING

### Database Relationships
- [ ] OneToOne (User → EmployeeProfile) works
- [ ] ManyToOne (TrainingEnrollment → User) works
- [ ] ManyToOne (TrainingEnrollment → Training) works
- [ ] Foreign key constraints enforced
- [ ] Cascade delete works correctly

### Form Submissions
- [ ] Create employee profile saves correctly
- [ ] Update profile preserves existing data
- [ ] Create training saves correctly
- [ ] Enrollment creation succeeds
- [ ] Enrollment status updates work

### Data Validation
- [ ] Required fields enforced
- [ ] Data types correct (string, int, date)
- [ ] Date formats consistent
- [ ] Phone numbers validated
- [ ] Email validation works

---

## 📝 PHASE 7: ERROR HANDLING

### Expected Errors
- [ ] 404 error when resource not found
- [ ] 403 error when access denied
- [ ] 500 error displays generic message (prod)
- [ ] Form validation errors display clearly
- [ ] Database errors logged, not shown to user

### Error Logging
- [ ] Errors written to var/log/dev.log
- [ ] No sensitive data in logs
- [ ] Log files readable
- [ ] Old logs can be rotated/cleaned

### User Feedback
- [ ] Success messages flash after actions
- [ ] Error messages clear and actionable
- [ ] Empty states show helpful text
- [ ] Loading indicators present (if needed)

---

## 🔧 PHASE 8: DOCUMENTATION & DEPLOYMENT

### Code Quality
- [ ] Code follows Symfony standards
- [ ] No unused imports
- [ ] Functions have PHPDoc comments
- [ ] No TODOs or FIXMEs left
- [ ] Naming conventions consistent

### Documentation
- [ ] README_NEW_MODULES.md explains features
- [ ] MODULES_DOCUMENTATION.md complete
- [ ] SETUP_NEW_MODULES.md has all steps
- [ ] Routes documented
- [ ] Database schema documented

### Environment Files
- [ ] .env file configured
- [ ] .env.local created for secrets
- [ ] DATABASE_URL correct
- [ ] APP_ENV set appropriately
- [ ] APP_DEBUG set to 0 for production

### Deployment Package
- [ ] All files included
- [ ] No sensitive files committed (.env)
- [ ] No node_modules or unnecessary files
- [ ] .gitignore configured
- [ ] .htaccess or web server config included

---

## 🚀 PHASE 9: STAGING DEPLOYMENT

### Environment Setup
- [ ] Staging server configured
- [ ] PHP 8.2+ installed
- [ ] Database created
- [ ] Web server configured
- [ ] SSL certificate configured (recommended)

### Code Deployment
- [ ] Code pushed to staging
- [ ] Dependencies installed: `composer install`
- [ ] Migrations run: `php bin/console doctrine:migrations:migrate`
- [ ] Cache cleared: `php bin/console cache:clear`
- [ ] Permissions set correctly

### Testing in Staging
- [ ] All routes work
- [ ] Database operations successful
- [ ] Static assets load
- [ ] Email sending works (if configured)
- [ ] External services work (if any)

### Performance in Staging
- [ ] Page load times acceptable
- [ ] No errors in logs
- [ ] Database queries optimized
- [ ] Memory usage reasonable
- [ ] No timeout errors

---

## ✅ PHASE 10: PRODUCTION DEPLOYMENT

### Pre-Deployment
- [ ] Backup production database
- [ ] Backup production code
- [ ] Maintenance window scheduled
- [ ] Team notified
- [ ] Rollback plan ready

### Deployment
- [ ] Code deployed to production
- [ ] Dependencies installed (no-dev flag)
- [ ] Migrations run
- [ ] Cache cleared and warmed
- [ ] Permissions set correctly
- [ ] Web server restarted

### Post-Deployment Verification
- [ ] Application accessible
- [ ] Login works
- [ ] All routes functional
- [ ] Database queries work
- [ ] No errors in logs
- [ ] Performance acceptable
- [ ] Email notifications work (if any)

### Monitoring
- [ ] Error monitoring configured
- [ ] Performance monitoring enabled
- [ ] Log aggregation working
- [ ] Alert thresholds set
- [ ] Team alerted to any issues

---

## 🎯 FINAL SIGN-OFF

### Quality Assurance
- [ ] QA Team: All tests passed
- [ ] Security Team: Security review passed
- [ ] Performance Team: Performance acceptable
- [ ] DevOps Team: Infrastructure ready

### Stakeholders
- [ ] Project Manager: Approves release
- [ ] Product Owner: Accepts functionality
- [ ] Client: Accepts deployment

### Go-Live Decision
- [ ] All critical issues resolved
- [ ] No known blockers
- [ ] Team ready for support
- [ ] Documentation complete
- [ ] **APPROVED FOR PRODUCTION RELEASE** ✅

---

## 📞 SUPPORT CONTACTS

| Role | Name | Contact |
|------|------|---------|
| DevOps | Team | [contact] |
| Backend | Team | [contact] |
| Frontend | Team | [contact] |
| QA | Team | [contact] |
| Support | Team | [contact] |

---

## 📅 DEPLOYMENT TIMELINE

| Phase | Status | Date | Notes |
|-------|--------|------|-------|
| Development | ✅ Complete | 2026-07-08 | All code ready |
| Testing | ⏳ In Progress | 2026-07-08 | Running checklist |
| Staging | ⏳ Ready | 2026-07-09 | Awaiting approval |
| Production | ⏳ Scheduled | 2026-07-10 | Maintenance window 02:00 UTC |

---

**Checklist Status: ⏳ IN PROGRESS**

Complete all items before marking as ✅ COMPLETE for production deployment.

---

*Last Updated: July 8, 2026*
*Next Review: July 9, 2026*

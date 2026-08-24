<?php

namespace App\Controller;

use App\Entity\EmployeeProfile;
use App\Entity\User;
use App\Form\UserType;
use App\Repository\LeaveRequestRepository;
use App\Repository\PermissionRequestRepository;
use App\Repository\UserRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/admin')]
#[IsGranted('ROLE_ADMIN')]
class AdminController extends AbstractController
{
    // ─── Dashboard ───────────────────────────────────────────

    #[Route('/', name: 'admin_dashboard')]
    public function dashboard(
        UserRepository $userRepo,
        \App\Repository\TrainingRepository $trainingRepo,
        \App\Repository\TrainingEnrollmentRepository $enrollmentRepo,
        LeaveRequestRepository $leaveRepo,
        PermissionRequestRepository $permissionRepo,
    ): Response {
        $activeEmployees = $userRepo->countActiveEmployees();
        $activeTrainings = count($trainingRepo->findPublished());
        $pendingEnrollments = count($enrollmentRepo->findByStatus('pending'));

        $recentPendingEnrollments = $enrollmentRepo->findByStatus('pending');
        $recentLeaveRequests = $leaveRepo->findBy([], ['createdAt' => 'DESC'], 5);
        $recentPermissionRequests = $permissionRepo->findBy([], ['createdAt' => 'DESC'], 5);

        return $this->render('admin/dashboard.html.twig', [
            'activeEmployees' => $activeEmployees,
            'activeTrainings' => $activeTrainings,
            'pendingEnrollments' => $pendingEnrollments,
            'recentPendingEnrollments' => $recentPendingEnrollments,
            'pendingEnrollmentsCount' => $pendingEnrollments,
            'recentLeaveRequests' => $recentLeaveRequests,
            'recentPermissionRequests' => $recentPermissionRequests,
        ]);
    }

    // ─── User CRUD ───────────────────────────────────────────

    #[Route('/users', name: 'admin_users')]
    public function userList(UserRepository $userRepo): Response
    {
        $users = $userRepo->findBy([], ['name' => 'ASC']);

        return $this->render('admin/users/index.html.twig', [
            'users' => $users,
        ]);
    }

    #[Route('/users/new', name: 'admin_user_new')]
    public function userNew(
        Request $request,
        EntityManagerInterface $em,
        UserPasswordHasherInterface $passwordHasher,
    ): Response {
        $user = new User();
        $form = $this->createForm(UserType::class, $user, ['is_new' => true]);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $plainPassword = $form->get('plainPassword')->getData();
            $hashedPassword = $passwordHasher->hashPassword($user, $plainPassword);
            $user->setPassword($hashedPassword);

            $em->persist($user);
            $em->flush();

            // Create EmployeeProfile with the submitted data
            $profile = new EmployeeProfile();
            $profile->setUser($user);
            $profile->setPhone($form->get('phone')->getData());
            $profile->setDepartment($form->get('department')->getData());
            $profile->setPosition($form->get('position')->getData());
            $profile->setContractType($form->get('contractType')->getData());

            $em->persist($profile);
            $em->flush();

            $this->addFlash('success', 'L\'employé a été créé avec succès.');
            return $this->redirectToRoute('admin_user_show', ['id' => $user->getId()]);
        }

        return $this->render('admin/users/new.html.twig', [
            'form' => $form,
        ]);
    }

    #[Route('/users/{id}', name: 'admin_user_show', requirements: ['id' => '\d+'])]
    public function userShow(
        User $user,
        \App\Repository\EmployeeProfileRepository $profileRepo,
    ): Response {
        // Use repository directly to fetch profile to avoid lazy loading issues
        $profile = $profileRepo->findOneBy(['user' => $user]);

        return $this->render('admin/users/show.html.twig', [
            'user' => $user,
            'profile' => $profile,
        ]);
    }

    #[Route('/users/{id}/edit', name: 'admin_user_edit')]
    public function userEdit(
        User $user,
        Request $request,
        EntityManagerInterface $em,
        UserPasswordHasherInterface $passwordHasher,
        \App\Repository\EmployeeProfileRepository $profileRepo,
    ): Response {
        // Get existing profile
        $profile = $profileRepo->findOneBy(['user' => $user]);

        $form = $this->createForm(UserType::class, $user, ['is_new' => false]);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $plainPassword = $form->get('plainPassword')->getData();
            if ($plainPassword) {
                $hashedPassword = $passwordHasher->hashPassword($user, $plainPassword);
                $user->setPassword($hashedPassword);
            }

            // Update or create profile
            if (!$profile) {
                $profile = new EmployeeProfile();
                $profile->setUser($user);
            }

            $profile->setPhone($form->get('phone')->getData());
            $profile->setDepartment($form->get('department')->getData());
            $profile->setPosition($form->get('position')->getData());
            $profile->setContractType($form->get('contractType')->getData());

            $em->persist($profile);
            $em->flush();

            $this->addFlash('success', 'L\'employé a été modifié avec succès.');
            return $this->redirectToRoute('admin_user_show', ['id' => $user->getId()]);
        }

        return $this->render('admin/users/edit.html.twig', [
            'form' => $form,
            'user' => $user,
        ]);
    }

    #[Route('/users/{id}/delete', name: 'admin_user_delete', methods: ['POST'])]
    public function userDelete(User $user, EntityManagerInterface $em, Request $request): Response
    {
        if ($this->isCsrfTokenValid('delete_user_' . $user->getId(), $request->request->get('_token'))) {
            $em->remove($user);
            $em->flush();
            $this->addFlash('success', 'L\'employé a été supprimé avec succès.');
        }

        return $this->redirectToRoute('admin_users');
    }

    // ─── Archives ────────────────────────────────────────────

    #[Route('/archives', name: 'admin_archives')]
    public function archives(
        Request $request,
        LeaveRequestRepository $leaveRepo,
        PermissionRequestRepository $permissionRepo,
        UserRepository $userRepo,
    ): Response {
        $filterUser = $request->query->get('user') ? (int) $request->query->get('user') : null;
        $filterType = $request->query->get('type') ?: null;
        $filterStatus = $request->query->get('status') ?: null;

        $leaves = $leaveRepo->findAllWithFilters($filterUser, $filterType, $filterStatus);
        $permissions = $permissionRepo->findAllWithFilters($filterUser, $filterType, $filterStatus);
        $employees = $userRepo->findAllEmployees();

        return $this->render('admin/archives.html.twig', [
            'leaves' => $leaves,
            'permissions' => $permissions,
            'employees' => $employees,
            'filterUser' => $filterUser,
            'filterType' => $filterType,
            'filterStatus' => $filterStatus,
        ]);
    }
}

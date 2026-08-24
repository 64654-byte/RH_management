<?php

namespace App\Controller;

use App\Entity\LeaveRequest;
use App\Entity\PermissionRequest;
use App\Form\LeaveRequestType;
use App\Form\PermissionRequestType;
use App\Repository\LeaveRequestRepository;
use App\Repository\PermissionRequestRepository;
use App\Service\NotificationService;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/employee')]
#[IsGranted('ROLE_EMPLOYEE')]
class EmployeeController extends AbstractController
{
    #[Route('/', name: 'employee_dashboard')]
    public function dashboard(
        LeaveRequestRepository $leaveRepo,
        PermissionRequestRepository $permissionRepo,
    ): Response {
        $user = $this->getUser();

        $recentLeaves = $leaveRepo->findByUser($user->getId(), 5);
        $recentPermissions = $permissionRepo->findByUser($user->getId(), 5);

        return $this->render('employee/dashboard.html.twig', [
            'recentLeaves' => $recentLeaves,
            'recentPermissions' => $recentPermissions,
        ]);
    }

    #[Route('/leave/new', name: 'employee_leave_new')]
    public function newLeave(
        Request $request,
        EntityManagerInterface $em,
        NotificationService $notificationService,
    ): Response {
        $leaveRequest = new LeaveRequest();
        $form = $this->createForm(LeaveRequestType::class, $leaveRequest);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $leaveRequest->setUser($this->getUser());
            $leaveRequest->setStatus('approved');

            $em->persist($leaveRequest);
            $em->flush();

            // Send email notification to admin (Désactivé car géré via EmailJS côté front)
            // try {
            //     $notificationService->notifyAdminLeaveRequest($leaveRequest);
            // } catch (\Exception $e) {
            //     // Log the error but don't block the user
            // }

            $this->addFlash('success', 'Votre demande de congé a été soumise avec succès.');
            return $this->redirectToRoute('employee_dashboard');
        }

        return $this->render('employee/leave_new.html.twig', [
            'form' => $form,
        ]);
    }

    #[Route('/permission/new', name: 'employee_permission_new')]
    public function newPermission(
        Request $request,
        EntityManagerInterface $em,
        NotificationService $notificationService,
    ): Response {
        $permissionRequest = new PermissionRequest();
        $form = $this->createForm(PermissionRequestType::class, $permissionRequest);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $permissionRequest->setUser($this->getUser());
            $permissionRequest->setStatus('approved');

            $em->persist($permissionRequest);
            $em->flush();

            // Send email notification to admin (Désactivé car géré via EmailJS côté front)
            // try {
            //     $notificationService->notifyAdminPermissionRequest($permissionRequest);
            // } catch (\Exception $e) {
            //     // Log the error but don't block the user
            // }

            $this->addFlash('success', "Votre demande d'autorisation a été soumise avec succès.");
            return $this->redirectToRoute('employee_dashboard');
        }

        return $this->render('employee/permission_new.html.twig', [
            'form' => $form,
        ]);
    }
}

<?php

namespace App\Controller;

use App\Entity\Training;
use App\Entity\TrainingEnrollment;
use App\Entity\User;
use App\Form\TrainingType;
use App\Form\TrainingEnrollmentType;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/training')]
class TrainingController extends AbstractController
{
    // ─── Public Employee Routes ───

    #[Route('/', name: 'training_catalog')]
    public function catalog(
        \App\Repository\TrainingRepository $trainingRepo,
        \App\Repository\TrainingEnrollmentRepository $enrollmentRepo,
    ): Response {
        $user = $this->getUser();
        
        // For employees, show only trainings they're assigned to (with approved enrollment)
        // For admins/guests, show all published trainings
        if ($user && in_array('ROLE_USER', $user->getRoles())) {
            $trainings = $trainingRepo->findAssignedToUser($user);
        } else {
            $trainings = $trainingRepo->findPublished();
        }

        return $this->render('training/catalog.html.twig', [
            'trainings' => $trainings,
        ]);
    }

    #[Route('/my', name: 'training_my_trainings')]
    #[IsGranted('ROLE_USER')]
    public function myTrainings(
        \App\Repository\TrainingEnrollmentRepository $enrollmentRepo,
    ): Response {
        $user = $this->getUser();
        $enrollments = $enrollmentRepo->findByUser($user);

        return $this->render('training/my_trainings.html.twig', [
            'enrollments' => $enrollments,
        ]);
    }

    #[Route('/upcoming', name: 'training_upcoming')]
    public function upcoming(
        \App\Repository\TrainingRepository $trainingRepo,
    ): Response {
        $trainings = $trainingRepo->findUpcoming();

        return $this->render('training/upcoming.html.twig', [
            'trainings' => $trainings,
        ]);
    }

    #[Route('/{id}', name: 'training_show', requirements: ['id' => '\d+'])]
    public function show(
        Training $training,
        \App\Repository\TrainingEnrollmentRepository $enrollmentRepository,
    ): Response {
        $user = $this->getUser();
        $enrollment = null;

        if ($user) {
            $enrollment = $enrollmentRepository->findOneBy([
                'training' => $training,
                'user' => $user,
            ]);
        }

        return $this->render('training/show.html.twig', [
            'training' => $training,
            'enrollment' => $enrollment,
        ]);
    }

    // ─── Admin Routes ───

    #[Route('/admin', name: 'training_admin_list')]
    #[IsGranted('ROLE_ADMIN')]
    public function adminList(
        \App\Repository\TrainingRepository $trainingRepo,
    ): Response {
        $trainings = $trainingRepo->findAll();

        return $this->render('admin/training/list.html.twig', [
            'trainings' => $trainings,
        ]);
    }

    #[Route('/admin/new', name: 'training_admin_new', methods: ['GET', 'POST'])]
    #[IsGranted('ROLE_ADMIN')]
    public function adminNew(
        Request $request,
        EntityManagerInterface $em,
        \App\Repository\UserRepository $userRepo,
    ): Response {
        $training = new Training();
        $form = $this->createForm(TrainingType::class, $training);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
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

            $this->addFlash('success', 'La formation a été créée avec succès et les employés ont été inscrits.');
            return $this->redirectToRoute('training_admin_list');
        }

        return $this->render('admin/training/new.html.twig', [
            'form' => $form,
        ]);
    }

    #[Route('/admin/{id}/edit', name: 'training_admin_edit', requirements: ['id' => '\d+'], methods: ['GET', 'POST'])]
    #[IsGranted('ROLE_ADMIN')]
    public function adminEdit(
        Request $request,
        EntityManagerInterface $em,
        Training $training,
        \App\Repository\TrainingEnrollmentRepository $enrollmentRepo,
    ): Response {
        $form = $this->createForm(TrainingType::class, $training);
        $form->handleRequest($request);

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
                    $enrollment = new TrainingEnrollment();
                    $enrollment->setUser($employee);
                    $enrollment->setTraining($training);
                    $enrollment->setStatus('approved');
                    $em->persist($enrollment);
                }
            }
            
            $em->flush();

            $this->addFlash('success', 'La formation a été mise à jour avec succès.');
            return $this->redirectToRoute('training_admin_list');
        }

        return $this->render('admin/training/edit.html.twig', [
            'form' => $form,
            'training' => $training,
        ]);
    }

    #[Route('/admin/{id}/toggle-publish', name: 'training_admin_toggle_publish', requirements: ['id' => '\d+'], methods: ['POST'])]
    #[IsGranted('ROLE_ADMIN')]
    public function adminTogglePublish(
        Request $request,
        EntityManagerInterface $em,
        Training $training,
    ): Response {
        if ($this->isCsrfTokenValid('publish' . $training->getId(), $request->request->get('_csrf_token'))) {
            if ($training->getStatus() === 'draft') {
                $training->setStatus('published');
                $this->addFlash('success', 'La formation a été publiée et apparaît maintenant dans le catalogue.');
            } else {
                $training->setStatus('draft');
                $this->addFlash('info', 'La formation a été retirée du catalogue.');
            }
            $em->flush();
        }

        return $this->redirectToRoute('training_admin_list');
    }

    #[Route('/admin/{id}/delete', name: 'training_admin_delete', requirements: ['id' => '\d+'], methods: ['POST'])]
    #[IsGranted('ROLE_ADMIN')]
    public function adminDelete(
        Request $request,
        EntityManagerInterface $em,
        Training $training,
    ): Response {
        if ($this->isCsrfTokenValid('delete' . $training->getId(), $request->request->get('_csrf_token'))) {
            $em->remove($training);
            $em->flush();

            $this->addFlash('success', 'La formation a été supprimée.');
        }

        return $this->redirectToRoute('training_admin_list');
    }

    #[Route('/admin/enrollments', name: 'training_admin_enrollments')]
    #[IsGranted('ROLE_ADMIN')]
    public function adminEnrollments(
        \App\Repository\TrainingEnrollmentRepository $enrollmentRepo,
    ): Response {
        $enrollments = $enrollmentRepo->findByStatus('pending');

        return $this->render('admin/training/enrollments.html.twig', [
            'enrollments' => $enrollments,
        ]);
    }

    #[Route('/admin/enrollment/{id}/approve', name: 'training_admin_enrollment_approve', requirements: ['id' => '\d+'], methods: ['POST'])]
    #[IsGranted('ROLE_ADMIN')]
    public function adminApproveEnrollment(
        Request $request,
        EntityManagerInterface $em,
        TrainingEnrollment $enrollment,
    ): Response {
        if ($this->isCsrfTokenValid('approve' . $enrollment->getId(), $request->request->get('_csrf_token'))) {
            $enrollment->setStatus('approved');
            $em->flush();

            $this->addFlash('success', "L'inscription a été approuvée.");
        }

        return $this->redirectToRoute('training_admin_enrollments');
    }

    #[Route('/admin/enrollment/{id}/reject', name: 'training_admin_enrollment_reject', requirements: ['id' => '\d+'], methods: ['POST'])]
    #[IsGranted('ROLE_ADMIN')]
    public function adminRejectEnrollment(
        Request $request,
        EntityManagerInterface $em,
        TrainingEnrollment $enrollment,
    ): Response {
        if ($this->isCsrfTokenValid('reject' . $enrollment->getId(), $request->request->get('_csrf_token'))) {
            $enrollment->setStatus('rejected');
            $em->flush();

            $this->addFlash('info', "L'inscription a été refusée.");
        }

        return $this->redirectToRoute('training_admin_enrollments');
    }

    #[Route('/admin/enrollment/{id}/complete', name: 'training_admin_enrollment_complete', requirements: ['id' => '\d+'], methods: ['POST'])]
    #[IsGranted('ROLE_ADMIN')]
    public function adminCompleteEnrollment(
        Request $request,
        EntityManagerInterface $em,
        TrainingEnrollment $enrollment,
    ): Response {
        if ($this->isCsrfTokenValid('complete' . $enrollment->getId(), $request->request->get('_csrf_token'))) {
            $enrollment->setStatus('completed');
            $em->flush();

            $this->addFlash('success', 'La formation a été marquée comme terminée.');
        }

        return $this->redirectToRoute('training_admin_enrollments');
    }

    #[Route('/admin/history', name: 'training_admin_history')]
    #[IsGranted('ROLE_ADMIN')]
    public function adminHistory(
        \App\Repository\TrainingEnrollmentRepository $enrollmentRepo,
    ): Response {
        $enrollments = $enrollmentRepo->findByStatus('completed');

        return $this->render('admin/training/history.html.twig', [
            'enrollments' => $enrollments,
        ]);
    }

    #[Route('/admin/history/certified', name: 'training_admin_certified')]
    #[IsGranted('ROLE_ADMIN')]
    public function adminCertified(
        \App\Repository\TrainingEnrollmentRepository $enrollmentRepo,
    ): Response {
        $enrollments = $enrollmentRepo->findCertified();

        return $this->render('admin/training/certified.html.twig', [
            'enrollments' => $enrollments,
        ]);
    }
}

<?php

namespace App\Controller;

use App\Entity\EmployeeProfile;
use App\Entity\User;
use App\Form\EmployeeProfileType;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/profile')]
#[IsGranted('ROLE_USER')]
class EmployeeProfileController extends AbstractController
{
    #[Route('/', name: 'employee_profile_show')]
    public function show(): Response
    {
        $user = $this->getUser();
        $profile = $user->getEmployeeProfile();

        return $this->render('employee/profile/show.html.twig', [
            'profile' => $profile,
        ]);
    }

    #[Route('/edit', name: 'employee_profile_edit')]
    public function edit(
        Request $request,
        EntityManagerInterface $em,
    ): Response {
        $user = $this->getUser();
        $profile = $user->getEmployeeProfile();

        if (!$profile) {
            $profile = new EmployeeProfile();
            $profile->setUser($user);
        }

        $form = $this->createForm(EmployeeProfileType::class, $profile);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $em->persist($profile);
            $em->flush();

            $this->addFlash('success', 'Votre profil a été mis à jour avec succès.');
            return $this->redirectToRoute('employee_profile_show');
        }

        return $this->render('employee/profile/edit.html.twig', [
            'form' => $form,
        ]);
    }

    #[Route('/admin/employee/{id}/profile', name: 'admin_employee_profile_show', requirements: ['id' => '\d+'])]
    #[IsGranted('ROLE_ADMIN')]
    public function adminShow(User $employee): Response
    {
        $profile = $employee->getEmployeeProfile();

        return $this->render('admin/employee/profile.html.twig', [
            'employee' => $employee,
            'profile' => $profile,
        ]);
    }

    #[Route('/admin/employee/{id}/profile/edit', name: 'admin_employee_profile_edit', requirements: ['id' => '\d+'])]
    #[IsGranted('ROLE_ADMIN')]
    public function adminEdit(
        Request $request,
        EntityManagerInterface $em,
        User $employee,
    ): Response {
        $profile = $employee->getEmployeeProfile();

        if (!$profile) {
            $profile = new EmployeeProfile();
            $profile->setUser($employee);
        }

        $form = $this->createForm(EmployeeProfileType::class, $profile);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $em->persist($profile);
            $em->flush();

            $this->addFlash('success', 'Le profil a été mis à jour avec succès.');
            return $this->redirectToRoute('admin_employee_profile_show', ['id' => $employee->getId()]);
        }

        return $this->render('admin/employee/edit.html.twig', [
            'form' => $form,
            'employee' => $employee,
        ]);
    }
}

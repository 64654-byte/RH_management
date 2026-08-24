<?php

namespace App\DataFixtures;

use App\Entity\User;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

class AppFixtures extends Fixture
{
    public function __construct(
        private readonly UserPasswordHasherInterface $passwordHasher,
    ) {
    }

    public function load(ObjectManager $manager): void
    {
        // Create Admin user
        $admin = new User();
        $admin->setName('Directeur Admin');
        $admin->setEmail('admin@entreprise.com');
        $admin->setRoles(['ROLE_ADMIN']);
        $admin->setPassword($this->passwordHasher->hashPassword($admin, 'admin123'));
        $manager->persist($admin);

        // Create Employee user
        $employee = new User();
        $employee->setName('Jean Dupont');
        $employee->setEmail('employee@entreprise.com');
        $employee->setRoles(['ROLE_EMPLOYEE']);
        $employee->setPassword($this->passwordHasher->hashPassword($employee, 'employee123'));
        $manager->persist($employee);

        // Create a second employee
        $employee2 = new User();
        $employee2->setName('Marie Martin');
        $employee2->setEmail('marie@entreprise.com');
        $employee2->setRoles(['ROLE_EMPLOYEE']);
        $employee2->setPassword($this->passwordHasher->hashPassword($employee2, 'employee123'));
        $manager->persist($employee2);

        $manager->flush();
    }
}

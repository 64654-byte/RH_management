<?php

namespace App\Repository;

use App\Entity\EmployeeProfile;
use App\Entity\User;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<EmployeeProfile>
 */
class EmployeeProfileRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, EmployeeProfile::class);
    }

    public function findByUser(User $user): ?EmployeeProfile
    {
        return $this->findOneBy(['user' => $user]);
    }

    public function findByDepartment(string $department): array
    {
        return $this->createQueryBuilder('ep')
            ->leftJoin('ep.user', 'u')
            ->where('ep.department = :department')
            ->setParameter('department', $department)
            ->orderBy('u.name', 'ASC')
            ->getQuery()
            ->getResult();
    }

    public function findWithDocuments(): array
    {
        return $this->createQueryBuilder('ep')
            ->where('SIZE(ep.documents) > 0')
            ->getQuery()
            ->getResult();
    }
}

<?php

namespace App\Repository;

use App\Entity\TrainingEnrollment;
use App\Entity\Training;
use App\Entity\User;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<TrainingEnrollment>
 */
class TrainingEnrollmentRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, TrainingEnrollment::class);
    }

    public function findByUser(User $user): array
    {
        return $this->createQueryBuilder('te')
            ->join('te.training', 't')
            ->where('te.user = :user')
            ->setParameter('user', $user)
            ->orderBy('te.enrollmentDate', 'DESC')
            ->getQuery()
            ->getResult();
    }

    public function findByTraining(Training $training): array
    {
        return $this->createQueryBuilder('te')
            ->join('te.user', 'u')
            ->where('te.training = :training')
            ->setParameter('training', $training)
            ->orderBy('u.name', 'ASC')
            ->getQuery()
            ->getResult();
    }

    public function findByStatus(string $status): array
    {
        return $this->createQueryBuilder('te')
            ->join('te.training', 't')
            ->join('te.user', 'u')
            ->where('te.status = :status')
            ->setParameter('status', $status)
            ->orderBy('te.enrollmentDate', 'DESC')
            ->getQuery()
            ->getResult();
    }

    public function findCertified(): array
    {
        return $this->createQueryBuilder('te')
            ->join('te.training', 't')
            ->join('te.user', 'u')
            ->where('te.certificationObtained = :certified')
            ->setParameter('certified', true)
            ->orderBy('te.enrollmentDate', 'DESC')
            ->getQuery()
            ->getResult();
    }

    public function findAssignedUsersForTraining(Training $training): array
    {
        return $this->createQueryBuilder('te')
            ->select('u')
            ->join('te.user', 'u')
            ->where('te.training = :training')
            ->setParameter('training', $training)
            ->getQuery()
            ->getResult();
    }
}

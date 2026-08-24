<?php

namespace App\Repository;

use App\Entity\Training;
use App\Entity\User;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Training>
 */
class TrainingRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Training::class);
    }

    public function findPublished(): array
    {
        return $this->createQueryBuilder('t')
            ->where('t.status = :status')
            ->setParameter('status', 'published')
            ->orderBy('t.startDate', 'DESC')
            ->getQuery()
            ->getResult();
    }

    public function findUpcoming(): array
    {
        $now = new \DateTime();

        return $this->createQueryBuilder('t')
            ->where('t.status = :status')
            ->andWhere('t.startDate >= :now')
            ->setParameter('status', 'published')
            ->setParameter('now', $now)
            ->orderBy('t.startDate', 'ASC')
            ->getQuery()
            ->getResult();
    }

    public function findWithEnrollmentCount(): array
    {
        return $this->createQueryBuilder('t')
            ->select('t, COUNT(te.id) as enrollment_count')
            ->leftJoin('t.trainingEnrollments', 'te')
            ->groupBy('t.id')
            ->orderBy('t.startDate', 'DESC')
            ->getQuery()
            ->getResult();
    }

    public function findForUser(User $user): array
    {
        return $this->createQueryBuilder('t')
            ->join('t.trainingEnrollments', 'te')
            ->where('te.user = :user')
            ->setParameter('user', $user)
            ->orderBy('t.startDate', 'DESC')
            ->getQuery()
            ->getResult();
    }

    public function findAssignedToUser(User $user): array
    {
        return $this->createQueryBuilder('t')
            ->join('t.trainingEnrollments', 'te')
            ->where('te.user = :user')
            ->andWhere('te.status = :status')
            ->andWhere('t.status = :published')
            ->setParameter('user', $user)
            ->setParameter('status', 'approved')
            ->setParameter('published', 'published')
            ->orderBy('t.startDate', 'ASC')
            ->getQuery()
            ->getResult();
    }
}

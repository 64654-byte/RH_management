<?php

namespace App\Repository;

use App\Entity\LeaveRequest;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<LeaveRequest>
 */
class LeaveRequestRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, LeaveRequest::class);
    }

    /**
     * @return LeaveRequest[]
     */
    public function findByUser(int $userId, int $limit = 10): array
    {
        return $this->createQueryBuilder('l')
            ->where('l.user = :userId')
            ->setParameter('userId', $userId)
            ->orderBy('l.createdAt', 'DESC')
            ->setMaxResults($limit)
            ->getQuery()
            ->getResult();
    }

    /**
     * @return LeaveRequest[]
     */
    public function findPending(): array
    {
        return $this->createQueryBuilder('l')
            ->join('l.user', 'u')
            ->addSelect('u')
            ->where('l.status = :status')
            ->setParameter('status', 'pending')
            ->orderBy('l.createdAt', 'DESC')
            ->getQuery()
            ->getResult();
    }

    public function countPendingThisMonth(): int
    {
        $firstDay = new \DateTime('first day of this month');
        $lastDay = new \DateTime('last day of this month');

        return $this->createQueryBuilder('l')
            ->select('COUNT(l.id)')
            ->where('l.status = :status')
            ->andWhere('l.createdAt BETWEEN :start AND :end')
            ->setParameter('status', 'pending')
            ->setParameter('start', $firstDay)
            ->setParameter('end', $lastDay)
            ->getQuery()
            ->getSingleScalarResult();
    }

    /**
     * @return LeaveRequest[]
     */
    public function findAllWithFilters(?int $userId = null, ?string $type = null, ?string $status = null): array
    {
        $qb = $this->createQueryBuilder('l')
            ->join('l.user', 'u')
            ->addSelect('u')
            ->orderBy('l.createdAt', 'DESC');

        if ($userId) {
            $qb->andWhere('l.user = :userId')->setParameter('userId', $userId);
        }
        if ($type) {
            $qb->andWhere('l.type = :type')->setParameter('type', $type);
        }
        if ($status) {
            $qb->andWhere('l.status = :status')->setParameter('status', $status);
        }

        return $qb->getQuery()->getResult();
    }
}

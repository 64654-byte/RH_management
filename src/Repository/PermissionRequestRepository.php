<?php

namespace App\Repository;

use App\Entity\PermissionRequest;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<PermissionRequest>
 */
class PermissionRequestRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, PermissionRequest::class);
    }

    /**
     * @return PermissionRequest[]
     */
    public function findByUser(int $userId, int $limit = 10): array
    {
        return $this->createQueryBuilder('p')
            ->where('p.user = :userId')
            ->setParameter('userId', $userId)
            ->orderBy('p.createdAt', 'DESC')
            ->setMaxResults($limit)
            ->getQuery()
            ->getResult();
    }

    /**
     * @return PermissionRequest[]
     */
    public function findPending(): array
    {
        return $this->createQueryBuilder('p')
            ->join('p.user', 'u')
            ->addSelect('u')
            ->where('p.status = :status')
            ->setParameter('status', 'pending')
            ->orderBy('p.createdAt', 'DESC')
            ->getQuery()
            ->getResult();
    }

    public function countPendingThisMonth(): int
    {
        $firstDay = new \DateTime('first day of this month');
        $lastDay = new \DateTime('last day of this month');

        return $this->createQueryBuilder('p')
            ->select('COUNT(p.id)')
            ->where('p.status = :status')
            ->andWhere('p.createdAt BETWEEN :start AND :end')
            ->setParameter('status', 'pending')
            ->setParameter('start', $firstDay)
            ->setParameter('end', $lastDay)
            ->getQuery()
            ->getSingleScalarResult();
    }

    /**
     * @return PermissionRequest[]
     */
    public function findAllWithFilters(?int $userId = null, ?string $type = null, ?string $status = null): array
    {
        $qb = $this->createQueryBuilder('p')
            ->join('p.user', 'u')
            ->addSelect('u')
            ->orderBy('p.createdAt', 'DESC');

        if ($userId) {
            $qb->andWhere('p.user = :userId')->setParameter('userId', $userId);
        }
        if ($type) {
            $qb->andWhere('p.type = :type')->setParameter('type', $type);
        }
        if ($status) {
            $qb->andWhere('p.status = :status')->setParameter('status', $status);
        }

        return $qb->getQuery()->getResult();
    }
}

<?php

declare(strict_types=1);

namespace App\Repository;

use App\Entity\WorkItem;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;
use Symfony\Component\Uid\Uuid;

class WorkItemRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, WorkItem::class);
    }

    public function save(WorkItem $workItem, bool $flush = true): void
    {
        $this->getEntityManager()->persist($workItem);
        
        if ($flush) {
            $this->getEntityManager()->flush();
        }
    }

    public function remove(WorkItem $workItem, bool $flush = true): void
    {
        $this->getEntityManager()->remove($workItem);
        
        if ($flush) {
            $this->getEntityManager()->flush();
        }
    }

    public function findByUuid(Uuid $uuid): ?WorkItem
    {
        return $this->createQueryBuilder('w')
            ->andWhere('w.id = :uuid')
            ->setParameter('uuid', $uuid, 'uuid')
            ->getQuery()
            ->getOneOrNullResult();
    }

    /**
     * @return WorkItem[]
     */
    public function findAllOrdered(): array
    {
        return $this->createQueryBuilder('w')
            ->orderBy('w.createdAt', 'DESC')
            ->getQuery()
            ->getResult();
    }

    public function findPaginated(int $page, int $limit): array
    {
        return $this->createQueryBuilder('w')
            ->orderBy('w.createdAt', 'DESC')
            ->setFirstResult(($page - 1) * $limit)
            ->setMaxResults($limit)
            ->getQuery()
            ->getResult();
    }

    public function findPaginatedWithSearch(int $page, int $limit, ?string $search): array
    {
        $qb = $this->createQueryBuilder('w');
        
        if ($search) {
            $qb->where('w.title LIKE :search')
               ->setParameter('search', '%' . $search . '%');
        }
        
        return $qb->orderBy('w.createdAt', 'DESC')
            ->setFirstResult(($page - 1) * $limit)
            ->setMaxResults($limit)
            ->getQuery()
            ->getResult();
    }

    public function countAll(): int
    {
        return (int) $this->createQueryBuilder('w')
            ->select('COUNT(w.id)')
            ->getQuery()
            ->getSingleScalarResult();
    }

    public function countWithSearch(?string $search): int
    {
        $qb = $this->createQueryBuilder('w')
            ->select('COUNT(w.id)');
        
        if ($search) {
            $qb->where('w.title LIKE :search')
               ->setParameter('search', '%' . $search . '%');
        }
        
        return (int) $qb->getQuery()->getSingleScalarResult();
    }
}

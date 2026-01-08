<?php

namespace App\Repository;

use App\Entity\Fund;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Fund>
 */
class FundRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Fund::class);
    }

    public function findWithPagination(int $page = 1, int $limit = 10, ?string $sortBy = null, string $sortOrder = 'ASC', array $filters = []): array
    {
        $sortOrder = match(strtoupper($sortOrder)) {
            'ASC', 'DESC' => $sortOrder,
            default => 'ASC',
        };
        
        $qb = $this->createQueryBuilder('f');
        
        $paramCount = 0;
        foreach ($filters as $field => $value) {
            $paramName = 'param' . ($paramCount++);
            $qb->andWhere('f.' . $field . ' = :' . $paramName)
               ->setParameter($paramName, $value);
        }
        
        return $qb
            ->orderBy('f.' . $sortBy, $sortOrder)
            ->setFirstResult(($page - 1) * $limit) 
            ->setMaxResults($limit)
            ->getQuery()
            ->getResult();
    }
}
<?php

namespace App\Repository;

use App\Entity\FundsSync;
use DateTimeInterface;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<FundsSync>
 */
class FundsSyncRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, FundsSync::class);
    }

    public function findCodesToSync(DateTimeInterface $lastSync): array
    {
        $qb = $this->createQueryBuilder('f')
            ->select('f.code')
            ->where('f.last_sync < :lastSync')
            ->setParameter('lastSync', $lastSync);

        $results = $qb->getQuery()->getArrayResult();

        return array_column($results, 'code');
    }

    public function updateLastSyncedAt(array $codes, DateTimeInterface $syncedAt): void
    {
        $qb = $this->createQueryBuilder('f')
            ->update()
            ->set('f.last_sync', ':syncedAt')
            ->where('f.code IN (:codes)')
            ->setParameter('syncedAt', $syncedAt)
            ->setParameter('codes', $codes);

        $qb->getQuery()->execute();
    }
}

<?php

namespace App\Repository;

use App\Entity\UserRecord;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<UserRecord>
 */
class UserRecordRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, UserRecord::class);
    }

    /**
     * @return list<UserRecord>
     */
    public function findPageSortedBy(string $field, string $order, int $page, int $limit): array
    {
        $order = strtoupper($order) === 'DESC' ? 'DESC' : 'ASC';
        $offset = ($page - 1) * $limit;

        $qb = $this->createQueryBuilder('u')
            ->orderBy('u.'.$field, $order)
            ->setFirstResult($offset)
            ->setMaxResults($limit);

        /** @var list<UserRecord> $rows */
        $rows = $qb->getQuery()->getResult();

        return $rows;
    }
}

<?php

declare(strict_types=1);

namespace App\Repository;

use App\Entity\Property;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Property>
 */
class PropertyRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Property::class);
    }

    /** @return Property[] */
    public function findPublished(): array
    {
        return $this->createQueryBuilder('p')
            ->addSelect('a', 'm', 'h', 'hp')
            ->leftJoin('p.address', 'a')
            ->leftJoin('p.media', 'm')
            ->innerJoin('p.host', 'h')
            ->leftJoin('h.profile', 'hp')
            ->where('p.status = :status')
            ->setParameter('status', 'published')
            ->orderBy('p.createdAt', 'DESC')
            ->getQuery()
            ->getResult();
    }
}

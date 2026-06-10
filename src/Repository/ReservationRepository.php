<?php

declare(strict_types=1);

namespace App\Repository;

use App\Entity\Reservation;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Reservation>
 */
class ReservationRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Reservation::class);
    }

    /** @return Reservation[] */
    public function findByGuest(mixed $user): array
    {
        return $this->createQueryBuilder('r')
            ->addSelect('p', 'a', 'm')
            ->innerJoin('r.property', 'p')
            ->leftJoin('p.address', 'a')
            ->leftJoin('p.media', 'm')
            ->where('r.guest = :user')
            ->setParameter('user', $user)
            ->orderBy('r.createdAt', 'DESC')
            ->getQuery()
            ->getResult();
    }

    public function findOneWithProperty(mixed $id): ?Reservation
    {
        return $this->createQueryBuilder('r')
            ->addSelect('p', 'a', 'm', 'h', 'hp', 'g')
            ->innerJoin('r.property', 'p')
            ->leftJoin('p.address', 'a')
            ->leftJoin('p.media', 'm')
            ->innerJoin('p.host', 'h')
            ->leftJoin('h.profile', 'hp')
            ->innerJoin('r.guest', 'g')
            ->where('r.id = :id')
            ->setParameter('id', $id)
            ->getQuery()
            ->getOneOrNullResult();
    }
}

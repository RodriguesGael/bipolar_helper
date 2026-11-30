<?php

namespace App\Repository;

use App\Entity\Access;
use App\Entity\Caregiver;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Access>
 */
class AccessRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Access::class);
    }

    public function findAllByCaregiver(Caregiver $caregiver) :array
    {
        return $this->createQueryBuilder('a')
            ->andWhere('a.caregiver = :caregiver')
            ->setParameter('caregiver', $caregiver)
            ->getQuery()
            ->getResult();
    }
    public function findAcceptedByCaregiver(Caregiver $caregiver) :array
    {
        return $this->createQueryBuilder('a')
            ->andWhere('a.caregiver = :caregiver')
            ->andWhere('a.status = :status')
            ->setParameter('caregiver', $caregiver)
            ->setParameter('status', 'accepted')
            ->getQuery()
            ->getResult();
    }
    //    /**
    //     * @return Access[] Returns an array of Access objects
    //     */
    //    public function findByExampleField($value): array
    //    {
    //        return $this->createQueryBuilder('a')
    //            ->andWhere('a.exampleField = :val')
    //            ->setParameter('val', $value)
    //            ->orderBy('a.id', 'ASC')
    //            ->setMaxResults(10)
    //            ->getQuery()
    //            ->getResult()
    //        ;
    //    }

    //    public function findOneBySomeField($value): ?Access
    //    {
    //        return $this->createQueryBuilder('a')
    //            ->andWhere('a.exampleField = :val')
    //            ->setParameter('val', $value)
    //            ->getQuery()
    //            ->getOneOrNullResult()
    //        ;
    //    }
}

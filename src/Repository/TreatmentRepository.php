<?php

namespace App\Repository;

use App\Entity\Treatment;
use App\Entity\Patient;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Treatment>
 */
class TreatmentRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Treatment::class);
    }

    public function findOneByIdAndPatient(?int $id, Patient $patient): ?Treatment
    {
        return $this->createQueryBuilder('t')
            ->andWhere('t.id = :id')
            ->andWhere('t.patient = :patient')
            ->setParameter('id', $id)
            ->setParameter('patient', $patient)
            ->getQuery()
            ->getOneOrNullResult();
    }

    public function findByPatient(Patient $patient): array
    {
        return $this->createQueryBuilder('t')
            ->andWhere('t.patient = :patient')
            ->setParameter('patient', $patient)
            ->getQuery()
            ->getResult();
    }
    //    /**
    //     * @return Treatment[] Returns an array of Treatment objects
    //     */
    //    public function findByExampleField($value): array
    //    {
    //        return $this->createQueryBuilder('t')
    //            ->andWhere('t.exampleField = :val')
    //            ->setParameter('val', $value)
    //            ->orderBy('t.id', 'ASC')
    //            ->setMaxResults(10)
    //            ->getQuery()
    //            ->getResult()
    //        ;
    //    }

    //    public function findOneBySomeField($value): ?Treatment
    //    {
    //        return $this->createQueryBuilder('t')
    //            ->andWhere('t.exampleField = :val')
    //            ->setParameter('val', $value)
    //            ->getQuery()
    //            ->getOneOrNullResult()
    //        ;
    //    }
}

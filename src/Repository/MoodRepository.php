<?php

namespace App\Repository;

use App\Entity\Mood;
use App\Entity\Patient;
use DateTimeImmutable;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Mood>
 */
class MoodRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Mood::class);
    }

    //Retourne un mois
    //nextMonth encadre le mois chercher, évitant de devoir calculer le dernier jour du mois. 
    public function findByPatientAndMonth(Patient $patient, DateTimeImmutable $askedDate, DateTimeImmutable $nextMonth): array
    {
        return $this->createQueryBuilder('m')
            ->andWhere('m.patient = :patient')
            ->andWhere('m.day >= :askedDate AND m.day < :nextMonth ')
            ->setParameter('patient', $patient)
            ->setParameter('askedDate', $askedDate)
            ->setParameter('nextMonth', $nextMonth)
            ->getQuery()
            ->getResult();
    }

    //retourne une journée
    public function findOneByPatientAndDate(Patient $patient, DateTimeImmutable $askedDate): ?Mood
    {
        return $this->createQueryBuilder('m')
            ->andWhere('m.patient = :patient')
            ->andWhere('m.day = :askedDate')
            ->setParameter('patient', $patient)
            ->setParameter('askedDate', $askedDate)
            ->getQuery()
            ->getOneOrNullResult();
    }

    //    /**
    //     * @return Mood[] Returns an array of Mood objects
    //     */
    //    public function findByExampleField($value): array
    //    {
    //        return $this->createQueryBuilder('m')
    //            ->andWhere('m.exampleField = :val')
    //            ->setParameter('val', $value)
    //            ->orderBy('m.id', 'ASC')
    //            ->setMaxResults(10)
    //            ->getQuery()
    //            ->getResult()
    //        ;
    //    }

    //    public function findOneBySomeField($value): ?Mood
    //    {
    //        return $this->createQueryBuilder('m')
    //            ->andWhere('m.exampleField = :val')
    //            ->setParameter('val', $value)
    //            ->getQuery()
    //            ->getOneOrNullResult()
    //        ;
    //    }
}

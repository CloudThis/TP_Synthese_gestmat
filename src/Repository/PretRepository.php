<?php

namespace App\Repository;

use App\Entity\Pret;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Pret>
 */
class PretRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Pret::class);
    }

    /**
     * Prêts non rendus dont la date de retour prévue est dépassée, les plus anciens d'abord.
     *
     * @return Pret[]
     */
    public function findEnRetard(): array
    {
        return $this->createQueryBuilder('p')
            ->join('p.materiel', 'm')
            ->addSelect('m')
            ->join('p.emprunteur', 'u')
            ->addSelect('u')
            ->where('p.dateRetour IS NULL')
            ->andWhere('p.dateRetourPrevue < :aujourdhui')
            ->setParameter('aujourdhui', new \DateTimeImmutable('today'))
            ->orderBy('p.dateRetourPrevue', 'ASC')
            ->getQuery()
            ->getResult();
    }    

//    /**
//     * @return Pret[] Returns an array of Pret objects
//     */
//    public function findByExampleField($value): array
//    {
//        return $this->createQueryBuilder('p')
//            ->andWhere('p.exampleField = :val')
//            ->setParameter('val', $value)
//            ->orderBy('p.id', 'ASC')
//            ->setMaxResults(10)
//            ->getQuery()
//            ->getResult()
//        ;
//    }

//    public function findOneBySomeField($value): ?Pret
//    {
//        return $this->createQueryBuilder('p')
//            ->andWhere('p.exampleField = :val')
//            ->setParameter('val', $value)
//            ->getQuery()
//            ->getOneOrNullResult()
//        ;
//    }
}

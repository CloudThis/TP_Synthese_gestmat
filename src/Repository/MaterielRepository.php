<?php

namespace App\Repository;

use App\Entity\Materiel;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Materiel>
 */
class MaterielRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Materiel::class);
    }

/**
 * Matériels avec leur catégorie (une seule requête), triés par nom.
 * Si $recherche est rempli, seuls les noms qui le contiennent.
 *
 * @return Materiel[]
 */
public function findAvecCategorie(?string $recherche = null): array
{
    $qb = $this->createQueryBuilder('m')
        ->join('m.categorie', 'c')
        ->addSelect('c')
        ->leftJoin('m.prets', 'p')
        ->addSelect('p')
        ->orderBy('m.nom', 'ASC');

    if ($recherche) {
        $qb->andWhere('m.nom LIKE :recherche')
            ->setParameter('recherche', '%' . $recherche . '%');
    }

    return $qb->getQuery()->getResult();
}

//    public function findOneBySomeField($value): ?Materiel
//    {
//        return $this->createQueryBuilder('m')
//            ->andWhere('m.exampleField = :val')
//            ->setParameter('val', $value)
//            ->getQuery()
//            ->getOneOrNullResult()
//        ;
//    }
}

<?php

namespace App\Repository;

use App\Entity\PosteEtudiant;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<PosteEtudiant>
 *
 * @method PosteEtudiant|null find($id, $lockMode = null, $lockVersion = null)
 * @method PosteEtudiant|null findOneBy(array $criteria, array $orderBy = null)
 * @method PosteEtudiant[]    findAll()
 * @method PosteEtudiant[]    findBy(array $criteria, array $orderBy = null, $limit = null, $offset = null)
 */
class PosteEtudiantRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, PosteEtudiant::class);
    }

    //    /**
    //     * @return PosteEtudiantFixtures[] Returns an array of PosteEtudiantFixtures objects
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

    //    public function findOneBySomeField($value): ?PosteEtudiantFixtures
    //    {
    //        return $this->createQueryBuilder('p')
    //            ->andWhere('p.exampleField = :val')
    //            ->setParameter('val', $value)
    //            ->getQuery()
    //            ->getOneOrNullResult()
    //        ;
    //    }
}

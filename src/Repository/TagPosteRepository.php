<?php

namespace App\Repository;

use App\Entity\TagPoste;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<TagPoste>
 *
 * @method TagPoste|null find($id, $lockMode = null, $lockVersion = null)
 * @method TagPoste|null findOneBy(array $criteria, array $orderBy = null)
 * @method TagPoste[]    findAll()
 * @method TagPoste[]    findBy(array $criteria, array $orderBy = null, $limit = null, $offset = null)
 */
class TagPosteRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, TagPoste::class);
    }

    //    /**
    //     * @return TagPoste[] Returns an array of TagPoste objects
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

    //    public function findOneBySomeField($value): ?TagPoste
    //    {
    //        return $this->createQueryBuilder('t')
    //            ->andWhere('t.exampleField = :val')
    //            ->setParameter('val', $value)
    //            ->getQuery()
    //            ->getOneOrNullResult()
    //        ;
    //    }
}

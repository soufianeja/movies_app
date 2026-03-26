<?php

namespace App\Repository;

use App\Entity\Movie;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Movie>
 *
 * @method Movie|null find($id, $lockMode = null, $lockVersion = null)
 * @method Movie|null findOneBy(array $criteria, array $orderBy = null)
 * @method Movie[]    findAll()
 * @method Movie[]    findBy(array $criteria, array $orderBy = null, $limit = null, $offset = null)
 */
class MovieRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Movie::class);
    }

//    /**
//     * @return Movie[] Returns an array of Movie objects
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

//    public function findOneBySomeField($value): ?Movie
//    {
//        return $this->createQueryBuilder('m')
//            ->andWhere('m.exampleField = :val')
//            ->setParameter('val', $value)
//            ->getQuery()
//            ->getOneOrNullResult()
//        ;
//    }

    public function findBySearchQuery(?string $query): array
    {
        $qb = $this->createQueryBuilder('m');

        if ($query) {
            $qb->andWhere('m.title LIKE :q')
               ->setParameter('q', '%'.$query.'%');
        }

        return $qb->getQuery()->getResult();
    }

    public function findByCategory(?string $category): array
    {
        $qb = $this->createQueryBuilder('m');

        if ($category) {
            $qb->andWhere('m.category = :c')
               ->setParameter('c', $category);
        }

        return $qb->getQuery()->getResult();
    }

    public function findBySort(?string $sort = null): array
    {
        $qb = $this->createQueryBuilder('m');

        if ($sort) {
            $parts = explode('_', $sort);
            if (count($parts) === 2) {
                // e.g. "title", "ASC"
                $qb->orderBy('m.' . $parts[0], strtoupper($parts[1]));
            }
        }

        return $qb->getQuery()->getResult();
    }
}

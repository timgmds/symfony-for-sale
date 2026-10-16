<?php

namespace App\Repository;

use App\Entity\Advertisement;
use App\Entity\Category;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\ORM\Query;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Advertisement>
 */
class AdvertisementRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Advertisement::class);
    }

    /**
     * @return Query<int, Advertisement>
     */
    public function queryAllOrderedByDateWithCategory(): Query
    {
        return $this->createQueryBuilder('a')
            ->addSelect('c')
            ->innerJoin('a.category', 'c')
            ->orderBy('a.createdAt', 'DESC')
            ->getQuery();
    }

    /**
     * @return Query<int, Advertisement>
     */
    public function queryByCategoryOrderedByDate(Category $category): Query
    {
        return $this->createQueryBuilder('a')
            ->where('a.category = :category')
            ->setParameter('category', $category)
            ->orderBy('a.createdAt', 'DESC')
            ->getQuery();
    }

    public function findOneByIdWithCategory(int $id): ?Advertisement
    {
        return $this->createQueryBuilder('a')
            ->addSelect('c')
            ->innerJoin('a.category', 'c')
            ->where('a.id = :id')
            ->setParameter('id', $id)
            ->getQuery()
            ->getOneOrNullResult();
    }
}

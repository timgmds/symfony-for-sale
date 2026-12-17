<?php

namespace App\Repository;

use App\Entity\Advertisement;
use App\Entity\Category;
use App\Entity\User;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\ORM\Query;
use Doctrine\ORM\QueryBuilder;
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
    public function queryAllOrderedByDateWithCategoryAndLikes(string $search = ''): Query
    {
        $queryBuilder = $this->createPublishedQueryBuilder()
            ->addSelect('c', 'likers')
            ->innerJoin('a.category', 'c')
            ->leftJoin('a.likedBy', 'likers')
            ->orderBy('a.createdAt', 'DESC');

        if ('' !== $search) {
            $queryBuilder
                ->andWhere('LOWER(a.title) LIKE :search OR LOWER(a.description) LIKE :search')
                ->setParameter('search', '%'.mb_strtolower($search).'%');
        }

        return $queryBuilder->getQuery();
    }

    /**
     * @return Query<int, Advertisement>
     */
    public function queryLikedByUserOrderedByDateWithCategoryAndLikes(User $user): Query
    {
        return $this->createPublishedQueryBuilder()
            ->addSelect('c', 'likers')
            ->innerJoin('a.category', 'c')
            ->innerJoin('a.likedBy', 'liker')
            ->leftJoin('a.likedBy', 'likers')
            ->andWhere('liker = :user')
            ->setParameter('user', $user)
            ->orderBy('a.createdAt', 'DESC')
            ->getQuery();
    }

    /**
     * @return Query<int, Advertisement>
     */
    public function queryByOwnerOrderedByDateWithCategoryAndLikes(User $owner): Query
    {
        return $this->createPublishedQueryBuilder()
            ->addSelect('c', 'likers')
            ->innerJoin('a.category', 'c')
            ->leftJoin('a.likedBy', 'likers')
            ->andWhere('a.owner = :owner')
            ->setParameter('owner', $owner)
            ->orderBy('a.createdAt', 'DESC')
            ->getQuery();
    }

    /**
     * @return Query<int, Advertisement>
     */
    public function queryDraftsByOwnerOrderedByDateWithCategoryAndLikes(User $owner): Query
    {
        return $this->createQueryBuilder('a')
            ->addSelect('c', 'likers')
            ->innerJoin('a.category', 'c')
            ->leftJoin('a.likedBy', 'likers')
            ->where('a.currentState = :state')
            ->andWhere('a.owner = :owner')
            ->setParameter('state', Advertisement::STATE_DRAFT)
            ->setParameter('owner', $owner)
            ->orderBy('a.createdAt', 'DESC')
            ->getQuery();
    }

    /**
     * @return Query<int, Advertisement>
     */
    public function queryByCategoryOrderedByDateWithLikes(Category $category): Query
    {
        return $this->createPublishedQueryBuilder()
            ->addSelect('likers')
            ->leftJoin('a.likedBy', 'likers')
            ->andWhere('a.category = :category')
            ->setParameter('category', $category)
            ->orderBy('a.createdAt', 'DESC')
            ->getQuery();
    }

    public function findOneByIdWithCategoryOwnerAndLikes(int $id): ?Advertisement
    {
        return $this->createQueryBuilder('a')
            ->addSelect('c', 'o', 'likers')
            ->innerJoin('a.category', 'c')
            ->innerJoin('a.owner', 'o')
            ->leftJoin('a.likedBy', 'likers')
            ->where('a.id = :id')
            ->setParameter('id', $id)
            ->getQuery()
            ->getOneOrNullResult();
    }

    private function createPublishedQueryBuilder(): QueryBuilder
    {
        return $this->createQueryBuilder('a')
            ->where('a.currentState = :state')
            ->setParameter('state', Advertisement::STATE_PUBLISHED);
    }
}

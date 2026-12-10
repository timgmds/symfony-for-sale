<?php

namespace App\Repository;

use App\Entity\User;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\ORM\QueryBuilder;
use Doctrine\Persistence\ManagerRegistry;
use Symfony\Component\Security\Core\Exception\UnsupportedUserException;
use Symfony\Component\Security\Core\User\PasswordAuthenticatedUserInterface;
use Symfony\Component\Security\Core\User\PasswordUpgraderInterface;

/**
 * @extends ServiceEntityRepository<User>
 */
class UserRepository extends ServiceEntityRepository implements PasswordUpgraderInterface
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, User::class);
    }

    /**
     * Used to upgrade (rehash) the user's password automatically over time.
     */
    public function upgradePassword(PasswordAuthenticatedUserInterface $user, string $newHashedPassword): void
    {
        if (!$user instanceof User) {
            throw new UnsupportedUserException(sprintf('Instances of "%s" are not supported.', $user::class));
        }

        $user->setPassword($newHashedPassword);
        $this->getEntityManager()->persist($user);
        $this->getEntityManager()->flush();
    }

    /**
     * @return list<User>
     */
    public function findUnverifiedUsersSince(?int $days = null): array
    {
        /** @var list<User> $users */
        $users = $this->createUnverifiedUsersSinceQueryBuilder($days)
            ->orderBy('u.registeredAt', 'ASC')
            ->getQuery()
            ->getResult();

        return $users;
    }

    public function deleteUnverifiedUsersSince(?int $days = null): int
    {
        /** @var int $deleted */
        $deleted = $this->createUnverifiedUsersSinceQueryBuilder($days)
            ->delete()
            ->getQuery()
            ->execute();

        return $deleted;
    }

    private function createUnverifiedUsersSinceQueryBuilder(?int $days): QueryBuilder
    {
        $queryBuilder = $this->createQueryBuilder('u')
            ->where('u.isVerified = false');

        if (null !== $days) {
            $queryBuilder
                ->andWhere('u.registeredAt <= :limit')
                ->setParameter('limit', new \DateTimeImmutable(sprintf('-%d days', $days)));
        }

        return $queryBuilder;
    }
}

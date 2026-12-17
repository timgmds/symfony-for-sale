<?php

namespace App\DataFixtures;

use App\Entity\Advertisement;
use App\Entity\User;
use App\Story\UserStory;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Common\DataFixtures\DependentFixtureInterface;
use Doctrine\Common\DataFixtures\FixtureInterface;
use Doctrine\Persistence\ObjectManager;

class LikeFixtures extends Fixture implements DependentFixtureInterface
{
    public function load(ObjectManager $manager): void
    {
        $advertisements = $manager->getRepository(Advertisement::class)->findAll();

        /** @var list<User> $users */
        $users = [UserStory::get('user'), ...UserStory::getPool('users')];

        foreach ($users as $user) {
            $candidates = array_values(array_filter(
                $advertisements,
                static fn (Advertisement $advertisement): bool => $advertisement->getOwner() !== $user,
            ));
            shuffle($candidates);

            foreach (array_slice($candidates, 0, random_int(50, 100)) as $advertisement) {
                $advertisement->addLikedBy($user);
            }
        }

        $manager->flush();
    }

    /**
     * @return list<class-string<FixtureInterface>>
     */
    public function getDependencies(): array
    {
        return [AdvertisementFixtures::class];
    }
}

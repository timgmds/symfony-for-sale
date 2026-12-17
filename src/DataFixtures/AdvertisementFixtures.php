<?php

namespace App\DataFixtures;

use App\Entity\Advertisement;
use App\Factory\AdvertisementFactory;
use App\Story\CategoryStory;
use App\Story\UserStory;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Common\DataFixtures\DependentFixtureInterface;
use Doctrine\Common\DataFixtures\FixtureInterface;
use Doctrine\Persistence\ObjectManager;

use function Zenstruck\Foundry\faker;

class AdvertisementFixtures extends Fixture implements DependentFixtureInterface
{
    public function load(ObjectManager $manager): void
    {
        AdvertisementFactory::createMany(
            500,
            static fn (): array => [
                'category' => CategoryStory::getRandom('categories'),
                'owner' => UserStory::getRandom('users'),
            ]
        );

        AdvertisementFactory::createMany(
            20,
            static fn (): array => [
                'category' => CategoryStory::getRandom('categories'),
                'owner' => UserStory::get('user'),
                'currentState' => faker()->randomElement([
                    Advertisement::STATE_DRAFT,
                    Advertisement::STATE_PUBLISHED,
                    Advertisement::STATE_CLOSED,
                    Advertisement::STATE_ARCHIVED,
                ]),
            ]
        );
    }

    /**
     * @return list<class-string<FixtureInterface>>
     */
    public function getDependencies(): array
    {
        return [CategoryFixtures::class, UserFixtures::class];
    }
}

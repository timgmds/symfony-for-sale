<?php

namespace App\Factory;

use App\Entity\Advertisement;
use Zenstruck\Foundry\Persistence\PersistentProxyObjectFactory;

/**
 * @extends PersistentProxyObjectFactory<Advertisement>
 */
final class AdvertisementFactory extends PersistentProxyObjectFactory
{
    public static function class(): string
    {
        return Advertisement::class;
    }

    protected function defaults(): array|callable
    {
        return [
            'title' => self::faker()->text(100),
            'description' => self::faker()->text(500),
            'price' => self::faker()->numberBetween(0, 1500),
            'location' => self::faker()->city(),
            'createdAt' => \DateTimeImmutable::createFromMutable(self::faker()->dateTimeBetween('-2 months', 'now')),
            'updatedAt' => null,
            'category' => CategoryFactory::new(),
            'owner' => UserFactory::new(),
            'currentState' => Advertisement::STATE_PUBLISHED,
        ];
    }
}

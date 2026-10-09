<?php

namespace App\DataFixtures;

use App\Factory\CategoryFactory;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

class CategoryFixtures extends Fixture
{
    public function __construct(
        private readonly string $projectDir,
    ) {
    }

    public function load(ObjectManager $manager): void
    {
        $lines = file(
            $this->projectDir.'/data/category.txt',
            FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES
        );

        if (false === $lines) {
            throw new \RuntimeException('Impossible de lire le fichier data/category.txt');
        }

        foreach ($lines as $name) {
            CategoryFactory::createOne(['name' => trim($name)]);
        }
    }
}

<?php

namespace App\Story;

use App\Factory\CategoryFactory;
use Zenstruck\Foundry\Story;

final class CategoryStory extends Story
{
    public function __construct(
        private readonly string $projectDir,
    ) {
    }

    public function build(): void
    {
        $lines = file(
            $this->projectDir.'/data/category.txt',
            FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES
        );

        if (false === $lines) {
            throw new \RuntimeException('Impossible de lire le fichier data/category.txt');
        }

        $names = array_map('trim', $lines);

        // State : la première catégorie, sans annonce
        $first = array_shift($names);
        $this->addState('category_without_advertisement', CategoryFactory::createOne(['name' => $first]));

        // Pool : toutes les autres catégories
        $this->addToPool('categories', CategoryFactory::createSequence(
            array_map(static fn (string $name): array => ['name' => $name], $names)
        ));
    }
}

<?php

declare(strict_types=1);

namespace App\Tests\Application;

use App\Factory\AdvertisementFactory;
use App\Factory\CategoryFactory;
use App\Tests\Support\ApplicationTester;
use Codeception\Attribute\DataProvider;
use Codeception\Attribute\Group;
use Codeception\Example;

final class AvailabilityCest
{
    /**
     * @param Example<string, string> $example
     */
    #[Group('available')]
    #[DataProvider('urlProvider')]
    public function pageIsAvailable(ApplicationTester $I, Example $example): void
    {
        $category = CategoryFactory::createOne();
        $advertisement = AdvertisementFactory::createOne(['category' => $category]);

        // Providers run before the kernel boots, so ids are filled in here.
        $I->amOnPage(strtr($example['url'], [
            '{advertisement}' => (string) $advertisement->getId(),
            '{category}' => (string) $category->getId(),
            '{user}' => (string) $advertisement->getOwner()?->getId(),
        ]));

        $I->seeResponseCodeIsSuccessful();
    }

    /**
     * @return list<array{url: string}>
     */
    private function urlProvider(): array
    {
        return [
            ['url' => '/'],
            ['url' => '/advertisement'],
            ['url' => '/advertisement/new'],
            ['url' => '/advertisement/liked'],
            ['url' => '/advertisement/draft'],
            ['url' => '/advertisement/{advertisement}'],
            ['url' => '/advertisement/{advertisement}/edit'],
            ['url' => '/category'],
            ['url' => '/category/{category}'],
            ['url' => '/login'],
            ['url' => '/logout'],
            ['url' => '/user/{user}/advertisements'],
            ['url' => '/register'],
            ['url' => '/register/validate-mail'],
        ];
    }
}

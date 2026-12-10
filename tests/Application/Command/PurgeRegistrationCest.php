<?php

declare(strict_types=1);

namespace App\Tests\Application\Command;

use App\Entity\User;
use App\Factory\UserFactory;
use App\Tests\Support\ApplicationTester;

final class PurgeRegistrationCest
{
    public function _before(): void
    {
        UserFactory::createOne([
            'email' => 'verified@example.com',
            'isVerified' => true,
            'registeredAt' => new \DateTimeImmutable('-40 days'),
        ]);
        UserFactory::createOne([
            'email' => 'old.unverified@example.com',
            'isVerified' => false,
            'registeredAt' => new \DateTimeImmutable('-40 days'),
        ]);
        UserFactory::createOne([
            'email' => 'recent.unverified@example.com',
            'isVerified' => false,
            'registeredAt' => new \DateTimeImmutable('-5 days'),
        ]);
    }

    public function listUnverifiedUsers(ApplicationTester $I): void
    {
        $output = $I->runSymfonyConsoleCommand('app:purge-registration');

        $I->assertStringContainsString('old.unverified@example.com', $output);
        $I->assertStringContainsString('recent.unverified@example.com', $output);
        $I->assertDoesNotMatchRegularExpression('/\sverified@example\.com/', $output);
        $I->seeNumRecords(3, User::class);
    }

    public function listUnverifiedUsersSinceDays(ApplicationTester $I): void
    {
        $output = $I->runSymfonyConsoleCommand('app:purge-registration', ['--days' => '30']);

        $I->assertStringContainsString('old.unverified@example.com', $output);
        $I->assertStringNotContainsString('recent.unverified@example.com', $output);
    }

    public function rejectInvalidDays(ApplicationTester $I): void
    {
        $output = $I->runSymfonyConsoleCommand('app:purge-registration', ['--days' => 'abc'], [], 2);

        $I->assertStringContainsString('nombre entier positif', $output);
    }

    public function deleteAfterConfirmation(ApplicationTester $I): void
    {
        $output = $I->runSymfonyConsoleCommand('app:purge-registration', ['--delete' => true], ['yes']);

        $I->assertStringContainsString('2 utilisateur(s) supprimé(s).', $output);
        $I->dontSeeInRepository(User::class, ['email' => 'old.unverified@example.com']);
        $I->dontSeeInRepository(User::class, ['email' => 'recent.unverified@example.com']);
        $I->seeInRepository(User::class, ['email' => 'verified@example.com']);
    }

    public function keepUsersWhenDeletionIsNotConfirmed(ApplicationTester $I): void
    {
        $output = $I->runSymfonyConsoleCommand('app:purge-registration', ['--delete' => true], ['no']);

        $I->assertStringContainsString('Aucun utilisateur supprimé.', $output);
        $I->seeNumRecords(3, User::class);
    }

    public function forceDeletionSinceDays(ApplicationTester $I): void
    {
        $output = $I->runSymfonyConsoleCommand('app:purge-registration', ['--days' => '30', '--force' => true]);

        $I->assertStringContainsString('1 utilisateur(s) supprimé(s).', $output);
        $I->dontSeeInRepository(User::class, ['email' => 'old.unverified@example.com']);
        $I->seeInRepository(User::class, ['email' => 'recent.unverified@example.com']);
        $I->seeInRepository(User::class, ['email' => 'verified@example.com']);
    }
}

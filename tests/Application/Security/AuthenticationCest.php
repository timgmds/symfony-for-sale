<?php

declare(strict_types=1);

namespace App\Tests\Application\Security;

use App\Factory\UserFactory;
use App\Tests\Support\ApplicationTester;

final class AuthenticationCest
{
    public function login(ApplicationTester $I): void
    {
        UserFactory::createOne(['email' => 'user@example.com']);

        $I->amOnPage('/login');

        $I->seeResponseCodeIsSuccessful();
        $I->see('Connexion', 'h1');

        $I->fillField('Adresse email', 'user@example.com');
        $I->fillField('Mot de passe', 'test');
        $I->click('Se connecter');

        $I->seeResponseCodeIsSuccessful();
        $I->seeAuthentication();
    }

    public function logout(ApplicationTester $I): void
    {
        $user = UserFactory::createOne();

        $I->amLoggedInAs($user);
        $I->amOnPage('/advertisement');
        $I->click('Déconnexion');

        $I->seeResponseCodeIsSuccessful();
        $I->dontSeeAuthentication();
    }

    public function loginWithWrongCredentials(ApplicationTester $I): void
    {
        UserFactory::createOne(['email' => 'user@example.com']);

        $I->amOnPage('/login');
        $I->fillField('Adresse email', 'user@example.com');
        $I->fillField('Mot de passe', 'wrong-password');
        $I->click('Se connecter');

        $I->seeResponseCodeIsSuccessful();
        $I->seeCurrentRouteIs('app_login');
        $I->see('Identifiants invalides.', '.alert-danger');
        $I->dontSeeAuthentication();
    }
}

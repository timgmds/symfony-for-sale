<?php

declare(strict_types=1);

namespace App\Tests\Application\Registration;

use App\Entity\User;
use App\Factory\UserFactory;
use App\Tests\Support\ApplicationTester;
use Symfony\Component\Mime\Email;

final class RegisterCest
{
    private const STRONG_PASSWORD = 'Str0ng!Passw0rd';

    public function registerAndVerifyEmail(ApplicationTester $I): void
    {
        $this->fillRegistrationForm($I, self::STRONG_PASSWORD, self::STRONG_PASSWORD);

        $I->stopFollowingRedirects();
        $I->click("S'inscrire");

        $I->seeEmailIsSent();
        $I->seeInRepository(User::class, ['email' => 'jean.dupont@example.com', 'isVerified' => false]);

        $email = $I->grabLastSentEmail();
        $I->assertInstanceOf(Email::class, $email);
        $I->assertSame(1, preg_match('/<a href="([^"]+)">Confirmer mon adresse email<\/a>/', (string) $email->getHtmlBody(), $matches));

        $verificationUrl = html_entity_decode($matches[1]);
        $path = (string) parse_url($verificationUrl, \PHP_URL_PATH);
        $query = (string) parse_url($verificationUrl, \PHP_URL_QUERY);

        $I->startFollowingRedirects();
        $I->amOnPage($path.'?'.$query);

        $I->seeResponseCodeIsSuccessful();
        $I->see('Votre adresse email a été vérifiée.', '.alert-success');
        $I->seeInRepository(User::class, ['email' => 'jean.dupont@example.com', 'isVerified' => true]);
    }

    public function registerWithWrongPasswordConfirmation(ApplicationTester $I): void
    {
        $this->fillRegistrationForm($I, self::STRONG_PASSWORD, 'Different!Passw0rd');
        $I->click("S'inscrire");

        $I->seeCurrentRouteIs('app_register');
        $I->see('Les deux mots de passe doivent être identiques.');
        $I->dontSeeInRepository(User::class, ['email' => 'jean.dupont@example.com']);
    }

    public function registerWithWeakPassword(ApplicationTester $I): void
    {
        $this->fillRegistrationForm($I, 'password', 'password');
        $I->click("S'inscrire");

        $I->seeCurrentRouteIs('app_register');
        $I->seeElement('.invalid-feedback');
        $I->dontSeeInRepository(User::class, ['email' => 'jean.dupont@example.com']);
    }

    public function unverifiedUserIsRedirectedToEmailValidation(ApplicationTester $I): void
    {
        $I->amLoggedInAs(UserFactory::createOne(['isVerified' => false]));

        $I->amOnPage('/advertisement');

        $I->seeCurrentRouteIs('app_validate_user_mail');
        $I->see('Confirmez votre adresse email', 'h1');
    }

    private function fillRegistrationForm(ApplicationTester $I, string $password, string $confirmation): void
    {
        $I->amOnPage('/register');
        $I->fillField('Prénom', 'Jean');
        $I->fillField('Nom', 'Dupont');
        $I->fillField('Adresse email', 'jean.dupont@example.com');
        $I->fillField('Mot de passe', $password);
        $I->fillField('Confirmation du mot de passe', $confirmation);
    }
}

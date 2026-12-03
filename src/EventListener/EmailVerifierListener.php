<?php

namespace App\EventListener;

use App\Entity\User;
use App\Event\UserConfirmationEmailNotReceivedEvent;
use App\Event\UserRegisteredEvent;
use App\Security\EmailVerifier;
use Symfony\Bridge\Twig\Mime\TemplatedEmail;
use Symfony\Component\EventDispatcher\Attribute\AsEventListener;

final class EmailVerifierListener
{
    public function __construct(
        private readonly EmailVerifier $emailVerifier,
    ) {
    }

    #[AsEventListener]
    public function onUserRegistered(UserRegisteredEvent $event): void
    {
        $this->sendEmailConfirmation($event->getUser());
    }

    #[AsEventListener]
    public function onUserConfirmationEmailNotReceived(UserConfirmationEmailNotReceivedEvent $event): void
    {
        $this->sendEmailConfirmation($event->getUser());
    }

    private function sendEmailConfirmation(User $user): void
    {
        // generate a signed url and email it to the user
        $this->emailVerifier->sendEmailConfirmation('app_verify_email', $user,
            new TemplatedEmail()
                ->to((string) $user->getEmail())
                ->subject('Confirmez votre adresse email')
                ->htmlTemplate('registration/confirmation_email.html.twig')
        );
    }
}

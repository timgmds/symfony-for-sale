<?php

namespace App\Security\Voter;

use App\Entity\Advertisement;
use App\Entity\User;
use Symfony\Component\Security\Core\Authentication\Token\TokenInterface;
use Symfony\Component\Security\Core\Authorization\Voter\Vote;
use Symfony\Component\Security\Core\Authorization\Voter\Voter;

/**
 * @extends Voter<string, Advertisement>
 */
final class AdvertisementVoter extends Voter
{
    public const EDIT = 'ADVERTISEMENT_EDIT';
    public const DELETE = 'ADVERTISEMENT_DELETE';
    public const LIKE = 'ADVERTISEMENT_LIKE';

    protected function supports(string $attribute, mixed $subject): bool
    {
        return in_array($attribute, [self::EDIT, self::DELETE, self::LIKE], true)
            && $subject instanceof Advertisement;
    }

    protected function voteOnAttribute(string $attribute, mixed $subject, TokenInterface $token, ?Vote $vote = null): bool
    {
        $user = $token->getUser();

        if (!$user instanceof User) {
            $vote?->addReason('The user must be logged in to access this resource.');

            return false;
        }

        return match ($attribute) {
            self::EDIT, self::DELETE => $subject->getOwner() === $user,
            self::LIKE => $subject->getOwner() !== $user,
            default => false,
        };
    }
}

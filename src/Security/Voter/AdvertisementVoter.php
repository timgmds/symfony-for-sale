<?php

namespace App\Security\Voter;

use App\Entity\Advertisement;
use App\Entity\User;
use Symfony\Component\DependencyInjection\Attribute\Target;
use Symfony\Component\Security\Core\Authentication\Token\TokenInterface;
use Symfony\Component\Security\Core\Authorization\Voter\Vote;
use Symfony\Component\Security\Core\Authorization\Voter\Voter;
use Symfony\Component\Workflow\WorkflowInterface;

/**
 * @extends Voter<string, Advertisement>
 */
final class AdvertisementVoter extends Voter
{
    public const VIEW = 'ADVERTISEMENT_VIEW';
    public const EDIT = 'ADVERTISEMENT_EDIT';
    public const DELETE = 'ADVERTISEMENT_DELETE';
    public const LIKE = 'ADVERTISEMENT_LIKE';
    public const PUBLISH = 'ADVERTISEMENT_PUBLISH';
    public const CLOSE = 'ADVERTISEMENT_CLOSE';
    public const ARCHIVE = 'ADVERTISEMENT_ARCHIVE';

    private const TRANSITIONS = [
        self::PUBLISH => Advertisement::TRANSITION_PUBLISH,
        self::CLOSE => Advertisement::TRANSITION_CLOSE,
        self::ARCHIVE => Advertisement::TRANSITION_ARCHIVE,
    ];

    public function __construct(
        #[Target('advertisement')]
        private readonly WorkflowInterface $workflow,
    ) {
    }

    protected function supports(string $attribute, mixed $subject): bool
    {
        return in_array($attribute, [self::VIEW, self::EDIT, self::DELETE, self::LIKE, self::PUBLISH, self::CLOSE, self::ARCHIVE], true)
            && $subject instanceof Advertisement;
    }

    protected function voteOnAttribute(string $attribute, mixed $subject, TokenInterface $token, ?Vote $vote = null): bool
    {
        if (self::VIEW === $attribute && Advertisement::STATE_PUBLISHED === $subject->getCurrentState()) {
            return true;
        }

        $user = $token->getUser();

        if (!$user instanceof User) {
            $vote?->addReason('The user must be logged in to access this resource.');

            return false;
        }

        $isOwner = $subject->getOwner() === $user;

        return match ($attribute) {
            self::VIEW, self::EDIT => $isOwner && Advertisement::STATE_CLOSED !== $subject->getCurrentState(),
            self::DELETE => $isOwner && Advertisement::STATE_DRAFT === $subject->getCurrentState(),
            self::LIKE => !$isOwner,
            self::PUBLISH, self::CLOSE, self::ARCHIVE => $isOwner && $this->workflow->can($subject, self::TRANSITIONS[$attribute]),
            default => false,
        };
    }
}

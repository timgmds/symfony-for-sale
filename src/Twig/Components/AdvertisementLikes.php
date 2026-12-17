<?php

namespace App\Twig\Components;

use App\Entity\Advertisement;
use App\Entity\User;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\SecurityBundle\Security;
use Symfony\UX\LiveComponent\Attribute\AsLiveComponent;
use Symfony\UX\LiveComponent\Attribute\LiveAction;
use Symfony\UX\LiveComponent\Attribute\LiveProp;
use Symfony\UX\LiveComponent\DefaultActionTrait;

#[AsLiveComponent]
final class AdvertisementLikes
{
    use DefaultActionTrait;

    #[LiveProp]
    public Advertisement $advertisement;

    public function __construct(
        private readonly Security $security,
        private readonly EntityManagerInterface $entityManager,
    ) {
    }

    public function getLikesCount(): int
    {
        return $this->advertisement->getLikedBy()->count();
    }

    public function isLikedByUser(): bool
    {
        $user = $this->security->getUser();

        return $user instanceof User && $this->advertisement->isLikedBy($user);
    }

    #[LiveAction]
    public function toggleLike(): void
    {
        $user = $this->security->getUser();

        if (!$user instanceof User) {
            return;
        }

        if ($this->advertisement->isLikedBy($user)) {
            $this->advertisement->removeLikedBy($user);
        } else {
            $this->advertisement->addLikedBy($user);
        }

        $this->entityManager->flush();
    }
}

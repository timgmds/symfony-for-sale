<?php

namespace App\Twig\Components;

use App\Entity\Advertisement;
use App\Entity\User;
use Symfony\Bundle\SecurityBundle\Security;
use Symfony\UX\TwigComponent\Attribute\AsTwigComponent;

#[AsTwigComponent]
final class AdvertisementLikes
{
    public Advertisement $advertisement;

    public function __construct(
        private readonly Security $security,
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
}

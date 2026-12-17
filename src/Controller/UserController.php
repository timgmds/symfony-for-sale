<?php

namespace App\Controller;

use App\Entity\User;
use App\Repository\AdvertisementRepository;
use Knp\Component\Pager\PaginatorInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Attribute\MapQueryParameter;
use Symfony\Component\Routing\Attribute\Route;

final class UserController extends AbstractController
{
    #[Route('/user/{id}/advertisements', name: 'app_user_advertisements', requirements: ['id' => '\d+'], methods: ['GET'])]
    public function advertisements(
        User $user,
        AdvertisementRepository $advertisementRepository,
        PaginatorInterface $paginator,
        #[MapQueryParameter(filter: \FILTER_VALIDATE_INT, options: ['min_range' => 1])] int $page = 1,
    ): Response {
        $advertisements = $paginator->paginate(
            $advertisementRepository->queryByOwnerOrderedByDateWithCategoryAndLikes($user),
            $page,
        );

        return $this->render('user/advertisements.html.twig', [
            'user' => $user,
            'advertisements' => $advertisements,
        ]);
    }
}

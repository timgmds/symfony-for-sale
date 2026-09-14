<?php

namespace App\Controller;

use App\Entity\Advertisement;
use App\Repository\AdvertisementRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/advertisement')]
final class AdvertisementController extends AbstractController
{
    #[Route('', name: 'app_advertisement_index', methods: ['GET'])]
    public function index(AdvertisementRepository $advertisementRepository): Response
    {
        return $this->render('advertisement/index.html.twig', [
            'advertisements' => $advertisementRepository->findAllOrderedByDate(),
        ]);
    }

    #[Route('/{id}', name: 'app_advertisement_show', requirements: ['id' => '\d+'], methods: ['GET'])]
    public function show(Advertisement $advertisement): Response
    {
        return $this->render('advertisement/show.html.twig', [
            'advertisement' => $advertisement,
        ]);
    }
}

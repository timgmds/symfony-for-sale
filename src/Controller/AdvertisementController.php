<?php

namespace App\Controller;

use App\Entity\Advertisement;
use App\Entity\User;
use App\Form\AdvertisementType;
use App\Repository\AdvertisementRepository;
use App\Security\Voter\AdvertisementVoter;
use Doctrine\ORM\EntityManagerInterface;
use Knp\Component\Pager\PaginatorInterface;
use Symfony\Bridge\Doctrine\Attribute\MapEntity;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\DependencyInjection\Attribute\Target;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Attribute\MapQueryParameter;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\CurrentUser;
use Symfony\Component\Security\Http\Attribute\IsGranted;
use Symfony\Component\Workflow\WorkflowInterface;

#[Route('/advertisement')]
final class AdvertisementController extends AbstractController
{
    public function __construct(
        #[Target('advertisement')]
        private readonly WorkflowInterface $advertisementWorkflow,
    ) {
    }

    #[Route('', name: 'app_advertisement_index', methods: ['GET'])]
    public function index(
        AdvertisementRepository $advertisementRepository,
        PaginatorInterface $paginator,
        #[MapQueryParameter(filter: \FILTER_VALIDATE_INT, options: ['min_range' => 1])] int $page = 1,
        #[MapQueryParameter] string $search = '',
    ): Response {
        $search = trim($search);
        $advertisements = $paginator->paginate(
            $advertisementRepository->queryAllOrderedByDateWithCategoryAndLikes($search),
            $page,
        );

        return $this->render('advertisement/index.html.twig', [
            'advertisements' => $advertisements,
            'search' => $search,
        ]);
    }

    #[Route('/liked', name: 'app_advertisement_liked', methods: ['GET'])]
    #[IsGranted('IS_AUTHENTICATED')]
    public function liked(
        AdvertisementRepository $advertisementRepository,
        PaginatorInterface $paginator,
        #[CurrentUser] User $user,
        #[MapQueryParameter(filter: \FILTER_VALIDATE_INT, options: ['min_range' => 1])] int $page = 1,
    ): Response {
        $advertisements = $paginator->paginate(
            $advertisementRepository->queryLikedByUserOrderedByDateWithCategoryAndLikes($user),
            $page,
        );

        return $this->render('advertisement/liked.html.twig', [
            'advertisements' => $advertisements,
        ]);
    }

    #[Route('/draft', name: 'app_advertisement_draft', methods: ['GET'])]
    #[IsGranted('IS_AUTHENTICATED')]
    public function draft(
        AdvertisementRepository $advertisementRepository,
        PaginatorInterface $paginator,
        #[CurrentUser] User $user,
        #[MapQueryParameter(filter: \FILTER_VALIDATE_INT, options: ['min_range' => 1])] int $page = 1,
    ): Response {
        $advertisements = $paginator->paginate(
            $advertisementRepository->queryDraftsByOwnerOrderedByDateWithCategoryAndLikes($user),
            $page,
        );

        return $this->render('advertisement/draft.html.twig', [
            'advertisements' => $advertisements,
        ]);
    }

    #[Route('/new', name: 'app_advertisement_new', methods: ['GET', 'POST'])]
    #[IsGranted('IS_AUTHENTICATED')]
    public function new(Request $request, EntityManagerInterface $entityManager): Response
    {
        $advertisement = new Advertisement();
        $form = $this->createForm(AdvertisementType::class, $advertisement);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->persist($advertisement);
            $entityManager->flush();

            return $this->redirectToRoute('app_advertisement_draft', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('advertisement/new.html.twig', [
            'advertisement' => $advertisement,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_advertisement_show', requirements: ['id' => '\d+'], methods: ['GET'])]
    #[IsGranted(AdvertisementVoter::VIEW, 'advertisement')]
    public function show(
        #[MapEntity(expr: 'repository.findOneByIdWithCategoryOwnerAndLikes(id)')] Advertisement $advertisement,
    ): Response {
        return $this->render('advertisement/show.html.twig', [
            'advertisement' => $advertisement,
        ]);
    }

    #[Route('/{id}/edit', name: 'app_advertisement_edit', requirements: ['id' => '\d+'], methods: ['GET', 'POST'])]
    #[IsGranted(AdvertisementVoter::EDIT, 'advertisement')]
    public function edit(
        Request $request,
        #[MapEntity(expr: 'repository.findOneByIdWithCategoryOwnerAndLikes(id)')] Advertisement $advertisement,
        EntityManagerInterface $entityManager,
    ): Response {
        $form = $this->createForm(AdvertisementType::class, $advertisement);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->flush();

            return $this->redirectToRoute('app_advertisement_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('advertisement/edit.html.twig', [
            'advertisement' => $advertisement,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_advertisement_delete', requirements: ['id' => '\d+'], methods: ['POST'])]
    #[IsGranted(AdvertisementVoter::DELETE, 'advertisement')]
    public function delete(Request $request, Advertisement $advertisement, EntityManagerInterface $entityManager): Response
    {
        if ($this->isCsrfTokenValid('delete'.$advertisement->getId(), $request->getPayload()->getString('_token'))) {
            $entityManager->remove($advertisement);
            $entityManager->flush();
        }

        return $this->redirectToRoute('app_advertisement_index', [], Response::HTTP_SEE_OTHER);
    }

    #[Route('/{id}/publish', name: 'app_advertisement_publish', requirements: ['id' => '\d+'], methods: ['POST'])]
    #[IsGranted(AdvertisementVoter::PUBLISH, 'advertisement')]
    public function publish(Request $request, Advertisement $advertisement, EntityManagerInterface $entityManager): Response
    {
        return $this->applyTransition($request, $advertisement, $entityManager, Advertisement::TRANSITION_PUBLISH, "L'annonce a été publiée.");
    }

    #[Route('/{id}/archive', name: 'app_advertisement_archive', requirements: ['id' => '\d+'], methods: ['POST'])]
    #[IsGranted(AdvertisementVoter::ARCHIVE, 'advertisement')]
    public function archive(Request $request, Advertisement $advertisement, EntityManagerInterface $entityManager): Response
    {
        return $this->applyTransition($request, $advertisement, $entityManager, Advertisement::TRANSITION_ARCHIVE, "L'annonce a été archivée.");
    }

    #[Route('/{id}/close', name: 'app_advertisement_close', requirements: ['id' => '\d+'], methods: ['POST'])]
    #[IsGranted(AdvertisementVoter::CLOSE, 'advertisement')]
    public function close(Request $request, Advertisement $advertisement, EntityManagerInterface $entityManager): Response
    {
        return $this->applyTransition($request, $advertisement, $entityManager, Advertisement::TRANSITION_CLOSE, "L'annonce a été terminée.");
    }

    private function applyTransition(
        Request $request,
        Advertisement $advertisement,
        EntityManagerInterface $entityManager,
        string $transition,
        string $message,
    ): Response {
        if ($this->isCsrfTokenValid($transition.$advertisement->getId(), $request->getPayload()->getString('_token'))) {
            $this->advertisementWorkflow->apply($advertisement, $transition);
            $entityManager->flush();
            $this->addFlash('success', $message);
        }

        if (!$this->isGranted(AdvertisementVoter::VIEW, $advertisement)) {
            return $this->redirectToRoute('app_advertisement_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->redirectToRoute('app_advertisement_show', ['id' => $advertisement->getId()], Response::HTTP_SEE_OTHER);
    }
}

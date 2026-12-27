<?php

namespace App\Controller\Admin;

use App\Entity\Bird;
use App\Form\BirdType;
use App\Repository\BirdRepository;
use App\Repository\SearchableRepositoryInterface;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Routing\Requirement\Requirement;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/admin/bird', name: 'admin.bird.', methods: ['GET', 'POST'])]
#[IsGranted('ROLE_ADMIN')]
final class BirdController extends AbstractAdminCategoryController
{
    public function __construct(
        EntityManagerInterface $em,
        private readonly BirdRepository $birdRepository,
    ) {
        parent::__construct($em);
    }

    #[Route('/index', name: 'index')]
    public function index(Request $request): Response
    {
        return $this->handleIndex($request);
    }

    #[Route('/create', name: 'create', methods: ['GET', 'POST'])]
    public function create(Request $request): Response
    {
        return $this->handleCreate($request);
    }

    #[Route('/show/{id}', name: 'show', requirements: ['id' => Requirement::DIGITS])]
    public function show(int $id): Response
    {
        return $this->handleShow($id);
    }

    #[Route('/{id}', name: 'edit', methods: ['GET', 'POST'], requirements: ['id' => Requirement::DIGITS])]
    public function edit(Bird $bird, Request $request): Response
    {
        return $this->handleEdit($bird, $request);
    }

    #[Route('/{id}/delete', name: 'delete', methods: ['DELETE'], requirements: ['id' => Requirement::DIGITS])]
    public function remove(Bird $bird): Response
    {
        return $this->handleRemove($bird);
    }

    protected function getRepository(): SearchableRepositoryInterface
    {
        return $this->birdRepository;
    }

    protected function createNewEntity(): object
    {
        return new Bird();
    }

    protected function getFormTypeClass(): string
    {
        return BirdType::class;
    }

    protected function getPrefix(): string
    {
        return 'bird';
    }

    protected function getPluralVariableName(): string
    {
        return 'birds';
    }

    protected function getFlashMessages(): array
    {
        return [
            'created' => 'Oiseau créé avec succès !',
            'updated' => 'L\'oiseau a été modifié avec succès !',
            'deleted' => 'L\'oiseau a bien été supprimé',
        ];
    }
}

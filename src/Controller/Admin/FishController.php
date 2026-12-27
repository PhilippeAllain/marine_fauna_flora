<?php

namespace App\Controller\Admin;

use App\Entity\Fish;
use App\Form\FishType;
use App\Repository\FishRepository;
use App\Repository\SearchableRepositoryInterface;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Routing\Requirement\Requirement;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/admin/fish', name: 'admin.fish.', methods: ['GET', 'POST'])]
#[IsGranted('ROLE_ADMIN')]
final class FishController extends AbstractAdminCategoryController
{
    public function __construct(
        EntityManagerInterface $em,
        private readonly FishRepository $fishRepository,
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
    public function edit(Fish $fish, Request $request): Response
    {
        return $this->handleEdit($fish, $request);
    }

    #[Route('/{id}/delete', name: 'delete', methods: ['DELETE'], requirements: ['id' => Requirement::DIGITS])]
    public function remove(Fish $fish): Response
    {
        return $this->handleRemove($fish);
    }

    protected function getRepository(): SearchableRepositoryInterface
    {
        return $this->fishRepository;
    }

    protected function createNewEntity(): object
    {
        return new Fish();
    }

    protected function getFormTypeClass(): string
    {
        return FishType::class;
    }

    protected function getPrefix(): string
    {
        return 'fish';
    }

    protected function getPluralVariableName(): string
    {
        return 'fishes';
    }

    protected function getFlashMessages(): array
    {
        return [
            'created' => 'Poisson créé avec succès !',
            'updated' => 'Le poisson a été modifié avec succès !',
            'deleted' => 'Le poisson a bien été supprimé',
        ];
    }
}

<?php

namespace App\Controller\Admin;

use App\Entity\Brown;
use App\Form\BrownType;
use App\Repository\BrownRepository;
use App\Repository\SearchableRepositoryInterface;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Routing\Requirement\Requirement;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/admin/brown', name: 'admin.brown.', methods: ['GET', 'POST'])]
#[IsGranted('ROLE_ADMIN')]
final class BrownController extends AbstractAdminCategoryController
{
    public function __construct(
        EntityManagerInterface $em,
        private readonly BrownRepository $brownRepository,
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
    public function edit(Brown $brown, Request $request): Response
    {
        return $this->handleEdit($brown, $request);
    }

    #[Route('/{id}/delete', name: 'delete', methods: ['DELETE'], requirements: ['id' => Requirement::DIGITS])]
    public function remove(Brown $brown): Response
    {
        return $this->handleRemove($brown);
    }

    protected function getRepository(): SearchableRepositoryInterface
    {
        return $this->brownRepository;
    }

    protected function createNewEntity(): object
    {
        return new Brown();
    }

    protected function getFormTypeClass(): string
    {
        return BrownType::class;
    }

    protected function getPrefix(): string
    {
        return 'brown';
    }

    protected function getPluralVariableName(): string
    {
        return 'browns';
    }

    protected function getFlashMessages(): array
    {
        return [
            'created' => 'Plante créée avec succès !',
            'updated' => 'La plante a été modifiée avec succès !',
            'deleted' => 'La plante a bien été supprimée',
        ];
    }
}

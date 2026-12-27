<?php

namespace App\Controller\Admin;

use App\Entity\Reptile;
use App\Form\ReptileType;
use App\Repository\ReptileRepository;
use App\Repository\SearchableRepositoryInterface;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Routing\Requirement\Requirement;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/admin/reptile', name: 'admin.reptile.', methods: ['GET', 'POST'])]
#[IsGranted('ROLE_ADMIN')]
final class ReptileController extends AbstractAdminCategoryController
{
    public function __construct(
        EntityManagerInterface $em,
        private readonly ReptileRepository $reptileRepository,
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
    public function edit(Reptile $reptile, Request $request): Response
    {
        return $this->handleEdit($reptile, $request);
    }

    #[Route('/{id}/delete', name: 'delete', methods: ['DELETE'], requirements: ['id' => Requirement::DIGITS])]
    public function remove(Reptile $reptile): Response
    {
        return $this->handleRemove($reptile);
    }

    protected function getRepository(): SearchableRepositoryInterface
    {
        return $this->reptileRepository;
    }

    protected function createNewEntity(): object
    {
        return new Reptile();
    }

    protected function getFormTypeClass(): string
    {
        return ReptileType::class;
    }

    protected function getPrefix(): string
    {
        return 'reptile';
    }

    protected function getPluralVariableName(): string
    {
        return 'reptiles';
    }

    protected function getFlashMessages(): array
    {
        return [
            'created' => 'Reptile créé avec succès !',
            'updated' => 'Le reptile a été modifié avec succès !',
            'deleted' => 'Le reptile a bien été supprimé',
        ];
    }
}

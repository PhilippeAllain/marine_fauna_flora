<?php

namespace App\Controller\Admin;

use App\Entity\Sea;
use App\Form\SeaType;
use App\Repository\SeaRepository;
use App\Repository\SearchableRepositoryInterface;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Routing\Requirement\Requirement;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/admin/sea', name: 'admin.sea.', methods: ['GET', 'POST'])]
#[IsGranted('ROLE_ADMIN')]
final class SeaController extends AbstractAdminCategoryController
{
    public function __construct(
        EntityManagerInterface $em,
        private readonly SeaRepository $seaRepository,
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
    public function edit(Sea $sea, Request $request): Response
    {
        return $this->handleEdit($sea, $request);
    }

    #[Route('/{id}/delete', name: 'delete', methods: ['DELETE'], requirements: ['id' => Requirement::DIGITS])]
    public function remove(Sea $sea): Response
    {
        return $this->handleRemove($sea);
    }

    protected function getRepository(): SearchableRepositoryInterface
    {
        return $this->seaRepository;
    }

    protected function createNewEntity(): object
    {
        return new Sea();
    }

    protected function getFormTypeClass(): string
    {
        return SeaType::class;
    }

    protected function getPrefix(): string
    {
        return 'sea';
    }

    protected function getPluralVariableName(): string
    {
        return 'seas';
    }

    protected function getFlashMessages(): array
    {
        return [
            'created' => 'Terme Océan/mer créé avec succès !',
            'updated' => 'Le terme Océan/mer a été modifié avec succès !',
            'deleted' => 'Le terme Océan/mer a bien été supprimé',
        ];
    }
}

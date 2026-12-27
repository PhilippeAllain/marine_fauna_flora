<?php

namespace App\Controller\Admin;

use App\Entity\Green;
use App\Form\GreenType;
use App\Repository\GreenRepository;
use App\Repository\SearchableRepositoryInterface;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Routing\Requirement\Requirement;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/admin/green', name: 'admin.green.', methods: ['GET', 'POST'])]
#[IsGranted('ROLE_ADMIN')]
final class GreenController extends AbstractAdminCategoryController
{
    public function __construct(
        EntityManagerInterface $em,
        private readonly GreenRepository $greenRepository,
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
    public function edit(Green $green, Request $request): Response
    {
        return $this->handleEdit($green, $request);
    }

    #[Route('/{id}/delete', name: 'delete', methods: ['DELETE'], requirements: ['id' => Requirement::DIGITS])]
    public function remove(Green $green): Response
    {
        return $this->handleRemove($green);
    }

    protected function getRepository(): SearchableRepositoryInterface
    {
        return $this->greenRepository;
    }

    protected function createNewEntity(): object
    {
        return new Green();
    }

    protected function getFormTypeClass(): string
    {
        return GreenType::class;
    }

    protected function getPrefix(): string
    {
        return 'green';
    }

    protected function getPluralVariableName(): string
    {
        return 'greens';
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

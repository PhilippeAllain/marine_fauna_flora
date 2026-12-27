<?php

namespace App\Controller\Admin;

use App\Entity\Plant;
use App\Form\PlantType;
use App\Repository\PlantRepository;
use App\Repository\SearchableRepositoryInterface;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Routing\Requirement\Requirement;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/admin/plant', name: 'admin.plant.', methods: ['GET', 'POST'])]
#[IsGranted('ROLE_ADMIN')]
final class PlantController extends AbstractAdminCategoryController
{
    public function __construct(
        EntityManagerInterface $em,
        private readonly PlantRepository $plantRepository,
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
    public function edit(Plant $plant, Request $request): Response
    {
        return $this->handleEdit($plant, $request);
    }

    #[Route('/{id}/delete', name: 'delete', methods: ['DELETE'], requirements: ['id' => Requirement::DIGITS])]
    public function remove(Plant $plant): Response
    {
        return $this->handleRemove($plant);
    }

    protected function getRepository(): SearchableRepositoryInterface
    {
        return $this->plantRepository;
    }

    protected function createNewEntity(): object
    {
        return new Plant();
    }

    protected function getFormTypeClass(): string
    {
        return PlantType::class;
    }

    protected function getPrefix(): string
    {
        return 'plant';
    }

    protected function getPluralVariableName(): string
    {
        return 'plants';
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

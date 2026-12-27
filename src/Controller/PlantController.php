<?php

namespace App\Controller;

use App\Repository\PlantRepository;
use App\Repository\SearchableRepositoryInterface;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Routing\Requirement\Requirement;

#[Route('/plant', name: 'plant.', methods: ['GET', 'POST'])]
final class PlantController extends AbstractCategoryController
{
    public function __construct(
        private readonly PlantRepository $plantRepository,
    ) {
    }

    #[Route('/index', name: 'index')]
    public function index(Request $request): Response
    {
        return $this->handleIndex($request);
    }

    #[Route('/show/{id}', name: 'show', requirements: ['id' => Requirement::DIGITS])]
    public function show(int $id): Response
    {
        return $this->handleShow($id);
    }

    protected function getRepository(): SearchableRepositoryInterface
    {
        return $this->plantRepository;
    }

    protected function getPrefix(): string
    {
        return 'plant';
    }

    protected function getPluralVariableName(): string
    {
        return 'plants';
    }
}

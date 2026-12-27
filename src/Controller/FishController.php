<?php

namespace App\Controller;

use App\Repository\FishRepository;
use App\Repository\SearchableRepositoryInterface;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Routing\Requirement\Requirement;

#[Route('/fish', name: 'fish.', methods: ['GET', 'POST'])]
final class FishController extends AbstractCategoryController
{
    public function __construct(
        private readonly FishRepository $fishRepository,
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
        return $this->fishRepository;
    }

    protected function getPrefix(): string
    {
        return 'fish';
    }

    protected function getPluralVariableName(): string
    {
        return 'fishes';
    }
}

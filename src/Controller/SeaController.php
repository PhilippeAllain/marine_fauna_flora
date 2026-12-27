<?php

namespace App\Controller;

use App\Repository\SeaRepository;
use App\Repository\SearchableRepositoryInterface;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Routing\Requirement\Requirement;

#[Route('/sea', name: 'sea.', methods: ['GET', 'POST'])]
final class SeaController extends AbstractCategoryController
{
    public function __construct(
        private readonly SeaRepository $seaRepository,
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
        return $this->seaRepository;
    }

    protected function getPrefix(): string
    {
        return 'sea';
    }

    protected function getPluralVariableName(): string
    {
        return 'seas';
    }
}

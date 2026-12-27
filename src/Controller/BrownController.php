<?php

namespace App\Controller;

use App\Repository\BrownRepository;
use App\Repository\SearchableRepositoryInterface;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Routing\Requirement\Requirement;

#[Route('/brown', name: 'brown.', methods: ['GET', 'POST'])]
final class BrownController extends AbstractCategoryController
{
    public function __construct(
        private readonly BrownRepository $brownRepository,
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
        return $this->brownRepository;
    }

    protected function getPrefix(): string
    {
        return 'brown';
    }

    protected function getPluralVariableName(): string
    {
        return 'browns';
    }
}

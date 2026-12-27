<?php

namespace App\Controller;

use App\Repository\GreenRepository;
use App\Repository\SearchableRepositoryInterface;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Routing\Requirement\Requirement;

#[Route('/green', name: 'green.', methods: ['GET', 'POST'])]
final class GreenController extends AbstractCategoryController
{
    public function __construct(
        private readonly GreenRepository $greenRepository,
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
        return $this->greenRepository;
    }

    protected function getPrefix(): string
    {
        return 'green';
    }

    protected function getPluralVariableName(): string
    {
        return 'greens';
    }
}

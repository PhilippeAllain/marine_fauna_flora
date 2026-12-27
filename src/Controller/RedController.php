<?php

namespace App\Controller;

use App\Repository\RedRepository;
use App\Repository\SearchableRepositoryInterface;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Routing\Requirement\Requirement;

#[Route('/red', name: 'red.', methods: ['GET', 'POST'])]
final class RedController extends AbstractCategoryController
{
    public function __construct(
        private readonly RedRepository $redRepository,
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
        return $this->redRepository;
    }

    protected function getPrefix(): string
    {
        return 'red';
    }

    protected function getPluralVariableName(): string
    {
        return 'reds';
    }
}

<?php

namespace App\Controller;

use App\Repository\ReptileRepository;
use App\Repository\SearchableRepositoryInterface;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Routing\Requirement\Requirement;

#[Route('/reptile', name: 'reptile.', methods: ['GET', 'POST'])]
final class ReptileController extends AbstractCategoryController
{
    public function __construct(
        private readonly ReptileRepository $reptileRepository,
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
        return $this->reptileRepository;
    }

    protected function getPrefix(): string
    {
        return 'reptile';
    }

    protected function getPluralVariableName(): string
    {
        return 'reptiles';
    }
}

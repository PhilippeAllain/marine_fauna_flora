<?php

namespace App\Controller;

use App\Repository\SearchableRepositoryInterface;
use App\Repository\SpongeRepository;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Routing\Requirement\Requirement;

#[Route('/sponge', name: 'sponge.', methods: ['GET', 'POST'])]
final class SpongeController extends AbstractCategoryController
{
    public function __construct(
        private readonly SpongeRepository $spongeRepository,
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
        return $this->spongeRepository;
    }

    protected function getPrefix(): string
    {
        return 'sponge';
    }

    protected function getPluralVariableName(): string
    {
        return 'sponges';
    }
}

<?php

namespace App\Controller;

use App\Repository\MammalRepository;
use App\Repository\SearchableRepositoryInterface;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Routing\Requirement\Requirement;

#[Route('/mammal', name: 'mammal.', methods: ['GET', 'POST'])]
final class MammalController extends AbstractCategoryController
{
    public function __construct(
        private readonly MammalRepository $mammalRepository,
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
        return $this->mammalRepository;
    }

    protected function getPrefix(): string
    {
        return 'mammal';
    }

    protected function getPluralVariableName(): string
    {
        return 'mammals';
    }
}

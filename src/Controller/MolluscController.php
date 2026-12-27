<?php

namespace App\Controller;

use App\Repository\MolluscRepository;
use App\Repository\SearchableRepositoryInterface;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Routing\Requirement\Requirement;

#[Route('/mollusc', name: 'mollusc.', methods: ['GET', 'POST'])]
final class MolluscController extends AbstractCategoryController
{
    public function __construct(
        private readonly MolluscRepository $molluscRepository,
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
        return $this->molluscRepository;
    }

    protected function getPrefix(): string
    {
        return 'mollusc';
    }

    protected function getPluralVariableName(): string
    {
        return 'molluscs';
    }
}

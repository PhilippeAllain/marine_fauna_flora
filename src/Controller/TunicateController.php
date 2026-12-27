<?php

namespace App\Controller;

use App\Repository\SearchableRepositoryInterface;
use App\Repository\TunicateRepository;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Routing\Requirement\Requirement;

#[Route('/tunicate', name: 'tunicate.', methods: ['GET', 'POST'])]
final class TunicateController extends AbstractCategoryController
{
    public function __construct(
        private readonly TunicateRepository $tunicateRepository,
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
        return $this->tunicateRepository;
    }

    protected function getPrefix(): string
    {
        return 'tunicate';
    }

    protected function getPluralVariableName(): string
    {
        return 'tunicates';
    }
}

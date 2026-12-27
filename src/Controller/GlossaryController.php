<?php

namespace App\Controller;

use App\Repository\GlossaryRepository;
use App\Repository\SearchableRepositoryInterface;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Routing\Requirement\Requirement;

#[Route('/glossary', name: 'glossary.', methods: ['GET', 'POST'])]
final class GlossaryController extends AbstractCategoryController
{
    public function __construct(
        private readonly GlossaryRepository $glossaryRepository,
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
        return $this->glossaryRepository;
    }

    protected function getPrefix(): string
    {
        return 'glossary';
    }

    protected function getPluralVariableName(): string
    {
        return 'glossaries';
    }
}

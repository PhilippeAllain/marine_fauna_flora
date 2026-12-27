<?php

namespace App\Controller;

use App\Repository\PolychaeteRepository;
use App\Repository\SearchableRepositoryInterface;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Routing\Requirement\Requirement;

#[Route('/polychaete', name: 'polychaete.', methods: ['GET', 'POST'])]
final class PolychaeteController extends AbstractCategoryController
{
    public function __construct(
        private readonly PolychaeteRepository $polychaeteRepository,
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
        return $this->polychaeteRepository;
    }

    protected function getPrefix(): string
    {
        return 'polychaete';
    }

    protected function getPluralVariableName(): string
    {
        return 'polychaetes';
    }
}

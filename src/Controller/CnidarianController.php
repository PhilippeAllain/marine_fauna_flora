<?php

namespace App\Controller;

use App\Repository\CnidarianRepository;
use App\Repository\SearchableRepositoryInterface;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Routing\Requirement\Requirement;

#[Route('/cnidarian', name: 'cnidarian.', methods: ['GET', 'POST'])]
final class CnidarianController extends AbstractCategoryController
{
    public function __construct(
        private readonly CnidarianRepository $cnidarianRepository,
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
        return $this->cnidarianRepository;
    }

    protected function getPrefix(): string
    {
        return 'cnidarian';
    }

    protected function getPluralVariableName(): string
    {
        return 'cnidarians';
    }
}

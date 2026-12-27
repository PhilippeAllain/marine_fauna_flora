<?php

namespace App\Controller;

use App\Repository\CrustaceanRepository;
use App\Repository\SearchableRepositoryInterface;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Routing\Requirement\Requirement;

#[Route('/crustacean', name: 'crustacean.', methods: ['GET', 'POST'])]
final class CrustaceanController extends AbstractCategoryController
{
    public function __construct(
        private readonly CrustaceanRepository $crustaceanRepository,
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
        return $this->crustaceanRepository;
    }

    protected function getPrefix(): string
    {
        return 'crustacean';
    }

    protected function getPluralVariableName(): string
    {
        return 'crustaceans';
    }
}

<?php

namespace App\Controller;

use App\Repository\EchinodermRepository;
use App\Repository\SearchableRepositoryInterface;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Routing\Requirement\Requirement;

#[Route('/echinoderm', name: 'echinoderm.', methods: ['GET', 'POST'])]
final class EchinodermController extends AbstractCategoryController
{
    public function __construct(
        private readonly EchinodermRepository $echinodermRepository,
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
        return $this->echinodermRepository;
    }

    protected function getPrefix(): string
    {
        return 'echinoderm';
    }

    protected function getPluralVariableName(): string
    {
        return 'echinoderms';
    }
}

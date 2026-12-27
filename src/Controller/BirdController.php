<?php

namespace App\Controller;

use App\Repository\BirdRepository;
use App\Repository\SearchableRepositoryInterface;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Routing\Requirement\Requirement;
//use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;

#[Route('/bird', name: 'bird.', methods: ['GET', 'POST'])]
final class BirdController extends AbstractCategoryController
{
    public function __construct(
        private readonly BirdRepository $birdRepository,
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
        return $this->birdRepository;
    }

    protected function getPrefix(): string
    {
        return 'bird';
    }

    protected function getPluralVariableName(): string
    {
        return 'birds';
    }
}

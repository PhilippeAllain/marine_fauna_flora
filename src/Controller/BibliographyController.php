<?php

namespace App\Controller;

use App\Repository\BibliographyRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class BibliographyController extends AbstractController
{
    #[Route('/bibliography', name: 'bibliography.index', methods: ['GET'])]
    public function index(BibliographyRepository $bibliographyRepository): Response
    {
        return $this->render('bibliography/index.html.twig', [
            'bibliographies' => $bibliographyRepository->findBy([], ['name' => 'ASC']),
        ]);
    }
}

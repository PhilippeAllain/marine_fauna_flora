<?php

namespace App\Controller;

use App\Repository\ContributorsRepository;
use App\Form\ContributorsType;
use App\Entity\Contributors;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\HttpFoundation\Request;
use Doctrine\ORM\EntityManagerInterface;



final class ContributorsController extends AbstractController
{
    #[Route('contributors/index', name: 'contributors.index')]
    public function index(Request $request, ContributorsRepository $contributorsRepository, EntityManagerInterface $entityManager): Response
    {
        $contributor = new Contributors();
        $form = $this->createForm(ContributorsType::class, $contributor);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->persist($contributor);
            $entityManager->flush();

            $this->addFlash('success', 'Le contributeur a bien été ajouté.');

            return $this->redirectToRoute('contributors.index');
        }

        return $this->render('contributors/index.html.twig', [
            'form' => $form,
            'contributors' => $contributorsRepository->findBy([], ['name' => 'ASC']),
        ]);
    }
}

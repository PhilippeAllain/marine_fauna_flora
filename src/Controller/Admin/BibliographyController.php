<?php

namespace App\Controller\Admin;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\HttpFoundation\Request;
use Doctrine\ORM\EntityManagerInterface;
use App\Entity\Bibliography;
use App\Form\BibliographyType;
use Symfony\Component\Security\Http\Attribute\IsGranted;
use App\Repository\BibliographyRepository;
use Symfony\Component\Routing\Requirement\Requirement;

#[IsGranted('ROLE_ADMIN')]
final class BibliographyController extends AbstractController
{
    #[Route('/admin/bibliography/index', name: 'admin.bibliography.index')]
    public function index(Request $request, BibliographyRepository $bibliographyRepository): Response
    {
        $form = $this->createForm(BibliographyType::class);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $bibliography = $form->getData();
            $bibliographyRepository->save($bibliography, true);

            return $this->redirectToRoute('admin.bibliography.index');
        }

        return $this->render('admin/bibliography/index.html.twig', [
            'form' => $form,
            'bibliographies' => $bibliographyRepository->findBy([], ['name' => 'ASC']),
        ]);
    }

    #[Route('/admin/bibliography/create', name: 'admin.bibliography.create', methods: ['GET', 'POST'])]
    public function create(Request $request, EntityManagerInterface $em): Response
    {
        $bibliography = new Bibliography();
        $form = $this->createForm(BibliographyType::class, $bibliography);
        $form->handleRequest($request);
        if ($form->isSubmitted() && $form->isValid()) {
            $em->persist($bibliography);
            $em->flush();
            $this->addFlash('success', 'Article créé avec succès !');
            return $this->redirectToRoute('admin.bibliography.index');
        }
        return $this->render('admin/bibliography/create.html.twig', [
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'admin.bibliography.show', requirements: ['id' => '\d+'])]
    public function show(Bibliography $bibliography): Response
    {
        return $this->render('admin/bibliography/show.html.twig', [
            'bibliography' => $bibliography,
        ]);
    }

    #[Route('/admin/bibliography/{id}', name: 'admin.bibliography.edit', methods: ['GET', 'POST'], requirements: ['id' => Requirement::DIGITS])]
    public function edit(Bibliography $bibliography, Request $request, EntityManagerInterface $em): Response
    {
        $form = $this->createForm(BibliographyType::class, $bibliography);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {

            $em->flush();
            $this->addFlash('success', 'L\'article a été modifié avec succès !');
            return $this->redirectToRoute('admin.bibliography.index');
        }

        return $this->render('admin/bibliography/edit.html.twig', [
            'bibliography' => $bibliography,
            'form' => $form
        ]);
    }

    #[Route('/admin/bibliography/{id}/delete', name: 'admin.bibliography.delete', methods: ['DELETE'], requirements: ['id' => Requirement::DIGITS])]
    public function remove(Bibliography $bibliography, EntityManagerInterface $em): Response
    {
        $em->remove($bibliography);
        $em->flush();
        $this->addFlash('success', 'L\'article a bien été supprimé');
        return $this->redirectToRoute('admin.bibliography.index');
    }
}

<?php

namespace App\Controller\Admin;

use App\Entity\Contributors;
use App\Repository\ContributorsRepository;
use App\Form\ContributorsType;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\HttpFoundation\Request;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Routing\Requirement\Requirement;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[IsGranted('ROLE_ADMIN')]
final class ContributorsController extends AbstractController
{
    #[Route('/admin/contributors/index', name: 'admin.contributors.index', methods: ['GET', 'POST'])]
    public function index(Request $request, ContributorsRepository $contributorsRepository): Response
    {
        $form = $this->createForm(ContributorsType::class);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $contributor = $form->getData();
            $contributorsRepository->save($contributor, true);

            return $this->redirectToRoute('admin.contributors.index');
        }

        return $this->render('admin/contributors/index.html.twig', [
            'form' => $form,
            'contributors' => $contributorsRepository->findBy([], ['name' => 'ASC']),
        ]);
    }


    #[Route('/admin/contributors/create', name: 'admin.contributors.create', methods: ['GET', 'POST'])]
    public function create(Request $request, EntityManagerInterface $em): Response
    {
        $contributor = new Contributors();
        $form = $this->createForm(ContributorsType::class, $contributor);
        $form->handleRequest($request);
        if ($form->isSubmitted() && $form->isValid()) {
            $em->persist($contributor);
            $em->flush();
            $this->addFlash('success', 'Contributeur créé avec succès !');
            return $this->redirectToRoute('admin.contributors.index');
        }
        return $this->render('admin/contributors/create.html.twig', [
            'form' => $form,
        ]);
    }

    #[Route('/admin/contributors/show/{id}', name: 'admin.contributors.show', requirements: ['id' => Requirement::DIGITS])]
    //#[Route('/{id}', name: 'admin.contributors.show', requirements: ['id' => '\d+'])]
    public function show(Contributors $contributor): Response
    {
        return $this->render('admin/contributors/show.html.twig', [
            'contributor' => $contributor,
        ]);
    }


    #[Route('/admin/contributors/{id}', name: 'admin.contributors.edit', methods: ['GET', 'POST'], requirements: ['id' => Requirement::DIGITS])]
    public function edit(Contributors $contributor, Request $request, EntityManagerInterface $em): Response
    {
        $form = $this->createForm(ContributorsType::class, $contributor);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {

            $em->flush();
            $this->addFlash('success', 'Le contributeur a été modifié avec succès !');
            return $this->redirectToRoute('admin.contributors.index');
        }

        return $this->render('admin/contributors/edit.html.twig', [
            'contributor' => $contributor,
            'form' => $form
        ]);
    }

    #[Route('/admin/contributors/{id}/delete', name: 'admin.contributors.delete', methods: ['DELETE'], requirements: ['id' => Requirement::DIGITS])]
    public function remove(Contributors $contributor, EntityManagerInterface $em): Response
    {
        $em->remove($contributor);
        $em->flush();
        $this->addFlash('success', 'Le contributeur a bien été supprimé');
        return $this->redirectToRoute('admin.contributors.index');
    }
}

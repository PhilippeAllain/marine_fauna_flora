<?php

namespace App\Controller\Admin;

use App\Form\SearchType;
use App\Model\SearchData;
use App\Repository\SearchableRepositoryInterface;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;

abstract class AbstractAdminCategoryController extends AbstractController
{
    public function __construct(
        protected readonly EntityManagerInterface $em,
    ) {
    }

    abstract protected function getRepository(): SearchableRepositoryInterface;

    /**
     * Crée une nouvelle instance de l'entité (ex: new Bird())
     */
    abstract protected function createNewEntity(): object;

    /**
     * Retourne la classe du formulaire (ex: BirdType::class)
     */
    abstract protected function getFormTypeClass(): string;

    /**
     * Retourne le préfixe des routes et templates (ex: 'bird', 'brown')
     */
    abstract protected function getPrefix(): string;

    /**
     * Retourne le nom de la variable plurielle pour la vue index (ex: 'birds', 'browns')
     */
    abstract protected function getPluralVariableName(): string;

    /**
     * Retourne les messages flash personnalisés pour cette entité
     * @return array{created: string, updated: string, deleted: string}
     */
    abstract protected function getFlashMessages(): array;

    protected function handleIndex(Request $request, int $searchLimit = 2): Response
    {
        $searchData = new SearchData();
        $form = $this->createForm(SearchType::class, $searchData);
        $form->handleRequest($request);

        $page = $request->query->getInt('page', 1);
        $repository = $this->getRepository();

        if ($form->isSubmitted() && $form->isValid()) {
            $searchData->page = $page;
            $items = $repository->findBySearch($searchData, $searchData->page, $searchLimit);
        } else {
            $items = $repository->paginate($page);
        }

        return $this->render('admin/' . $this->getPrefix() . '/index.html.twig', [
            'form' => $form,
            $this->getPluralVariableName() => $items,
        ]);
    }

    protected function handleCreate(Request $request): Response
    {
        $entity = $this->createNewEntity();
        $form = $this->createForm($this->getFormTypeClass(), $entity);
        $form->handleRequest($request);

        $prefix = $this->getPrefix();

        if ($form->isSubmitted() && $form->isValid()) {
            $this->em->persist($entity);
            $this->em->flush();
            $this->addFlash('success', $this->getFlashMessages()['created']);

            return $this->redirectToRoute('admin.' . $prefix . '.index');
        }

        return $this->render('admin/' . $prefix . '/create.html.twig', [
            'form' => $form,
        ]);
    }

    protected function handleShow(int $id): Response
    {
        $prefix = $this->getPrefix();
        $item = $this->getRepository()->find($id);

        if (!$item) {
            throw $this->createNotFoundException(ucfirst($prefix) . ' not found');
        }

        return $this->render('admin/' . $prefix . '/show.html.twig', [
            $prefix => $item,
        ]);
    }

    protected function handleEdit(object $entity, Request $request): Response
    {
        $form = $this->createForm($this->getFormTypeClass(), $entity);
        $form->handleRequest($request);

        $prefix = $this->getPrefix();

        if ($form->isSubmitted() && $form->isValid()) {
            $this->em->flush();
            $this->addFlash('success', $this->getFlashMessages()['updated']);

            return $this->redirectToRoute('admin.' . $prefix . '.index');
        }

        return $this->render('admin/' . $prefix . '/edit.html.twig', [
            $prefix => $entity,
            'form' => $form,
        ]);
    }

    protected function handleRemove(object $entity): Response
    {
        $this->em->remove($entity);
        $this->em->flush();
        $this->addFlash('success', $this->getFlashMessages()['deleted']);

        return $this->redirectToRoute('admin.' . $this->getPrefix() . '.index');
    }
}

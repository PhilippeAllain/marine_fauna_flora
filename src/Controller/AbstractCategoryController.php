<?php

namespace App\Controller;

use App\Form\SearchType;
use App\Model\SearchData;
use App\Repository\SearchableRepositoryInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;

abstract class AbstractCategoryController extends AbstractController
{
    abstract protected function getRepository(): SearchableRepositoryInterface;

    /**
     * Retourne le préfixe des templates et variables (ex: 'bird', 'brown')
     */
    abstract protected function getPrefix(): string;

    /**
     * Retourne le nom de la variable plurielle pour la vue index (ex: 'birds', 'browns')
     */
    abstract protected function getPluralVariableName(): string;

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

        return $this->render($this->getPrefix() . '/index.html.twig', [
            'form' => $form,
            $this->getPluralVariableName() => $items,
        ]);
    }

    protected function handleShow(int $id): Response
    {
        $prefix = $this->getPrefix();
        $item = $this->getRepository()->find($id);

        if (!$item) {
            throw $this->createNotFoundException(ucfirst($prefix) . ' not found');
        }

        return $this->render($prefix . '/show.html.twig', [
            $prefix => $item,
        ]);
    }
}

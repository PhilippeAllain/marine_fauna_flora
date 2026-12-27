<?php

namespace App\Controller\Admin;

use App\Entity\Glossary;
use App\Form\GlossaryType;
use App\Repository\GlossaryRepository;
use App\Repository\SearchableRepositoryInterface;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Routing\Requirement\Requirement;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/admin/glossary', name: 'admin.glossary.', methods: ['GET', 'POST'])]
#[IsGranted('ROLE_ADMIN')]
final class GlossaryController extends AbstractAdminCategoryController
{
    public function __construct(
        EntityManagerInterface $em,
        private readonly GlossaryRepository $glossaryRepository,
    ) {
        parent::__construct($em);
    }

    #[Route('/index', name: 'index')]
    public function index(Request $request): Response
    {
        return $this->handleIndex($request);
    }

    #[Route('/create', name: 'create', methods: ['GET', 'POST'])]
    public function create(Request $request): Response
    {
        return $this->handleCreate($request);
    }

    #[Route('/show/{id}', name: 'show', requirements: ['id' => Requirement::DIGITS])]
    public function show(int $id): Response
    {
        return $this->handleShow($id);
    }

    #[Route('/{id}', name: 'edit', methods: ['GET', 'POST'], requirements: ['id' => Requirement::DIGITS])]
    public function edit(Glossary $glossary, Request $request): Response
    {
        return $this->handleEdit($glossary, $request);
    }

    #[Route('/{id}/delete', name: 'delete', methods: ['DELETE'], requirements: ['id' => Requirement::DIGITS])]
    public function remove(Glossary $glossary): Response
    {
        return $this->handleRemove($glossary);
    }

    protected function getRepository(): SearchableRepositoryInterface
    {
        return $this->glossaryRepository;
    }

    protected function createNewEntity(): object
    {
        return new Glossary();
    }

    protected function getFormTypeClass(): string
    {
        return GlossaryType::class;
    }

    protected function getPrefix(): string
    {
        return 'glossary';
    }

    protected function getPluralVariableName(): string
    {
        return 'glossaries';
    }

    protected function getFlashMessages(): array
    {
        return [
            'created' => 'Terme du glossaire créé avec succès !',
            'updated' => 'Le terme du glossaire a été modifié avec succès !',
            'deleted' => 'Le terme du glossaire a bien été supprimé',
        ];
    }
}

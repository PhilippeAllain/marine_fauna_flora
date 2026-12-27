<?php

namespace App\Controller\Admin;

use App\Entity\Mollusc;
use App\Form\MolluscType;
use App\Repository\MolluscRepository;
use App\Repository\SearchableRepositoryInterface;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Routing\Requirement\Requirement;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/admin/mollusc', name: 'admin.mollusc.', methods: ['GET', 'POST'])]
#[IsGranted('ROLE_ADMIN')]
final class MolluscController extends AbstractAdminCategoryController
{
    public function __construct(
        EntityManagerInterface $em,
        private readonly MolluscRepository $molluscRepository,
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
    public function edit(Mollusc $mollusc, Request $request): Response
    {
        return $this->handleEdit($mollusc, $request);
    }

    #[Route('/{id}/delete', name: 'delete', methods: ['DELETE'], requirements: ['id' => Requirement::DIGITS])]
    public function remove(Mollusc $mollusc): Response
    {
        return $this->handleRemove($mollusc);
    }

    protected function getRepository(): SearchableRepositoryInterface
    {
        return $this->molluscRepository;
    }

    protected function createNewEntity(): object
    {
        return new Mollusc();
    }

    protected function getFormTypeClass(): string
    {
        return MolluscType::class;
    }

    protected function getPrefix(): string
    {
        return 'mollusc';
    }

    protected function getPluralVariableName(): string
    {
        return 'molluscs';
    }

    protected function getFlashMessages(): array
    {
        return [
            'created' => 'Le mollusque créé avec succès !',
            'updated' => 'Le mollusque a été modifié avec succès !',
            'deleted' => 'Le mollusque a bien été supprimé',
        ];
    }
}

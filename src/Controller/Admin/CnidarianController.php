<?php

namespace App\Controller\Admin;

use App\Entity\Cnidarian;
use App\Form\CnidarianType;
use App\Repository\CnidarianRepository;
use App\Repository\SearchableRepositoryInterface;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Routing\Requirement\Requirement;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/admin/cnidarian', name: 'admin.cnidarian.', methods: ['GET', 'POST'])]
#[IsGranted('ROLE_ADMIN')]
final class CnidarianController extends AbstractAdminCategoryController
{
    public function __construct(
        EntityManagerInterface $em,
        private readonly CnidarianRepository $cnidarianRepository,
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
    public function edit(Cnidarian $cnidarian, Request $request): Response
    {
        return $this->handleEdit($cnidarian, $request);
    }

    #[Route('/{id}/delete', name: 'delete', methods: ['DELETE'], requirements: ['id' => Requirement::DIGITS])]
    public function remove(Cnidarian $cnidarian): Response
    {
        return $this->handleRemove($cnidarian);
    }

    protected function getRepository(): SearchableRepositoryInterface
    {
        return $this->cnidarianRepository;
    }

    protected function createNewEntity(): object
    {
        return new Cnidarian();
    }

    protected function getFormTypeClass(): string
    {
        return CnidarianType::class;
    }

    protected function getPrefix(): string
    {
        return 'cnidarian';
    }

    protected function getPluralVariableName(): string
    {
        return 'cnidarians';
    }

    protected function getFlashMessages(): array
    {
        return [
            'created' => 'Cnidarian créé avec succès !',
            'updated' => 'Le cnidaire a été modifié avec succès !',
            'deleted' => 'Le cnidaria a bien été supprimé',
        ];
    }
}

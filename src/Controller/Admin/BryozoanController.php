<?php

namespace App\Controller\Admin;

use App\Entity\Bryozoan;
use App\Form\BryozoanType;
use App\Repository\BryozoanRepository;
use App\Repository\SearchableRepositoryInterface;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Routing\Requirement\Requirement;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/admin/bryozoan', name: 'admin.bryozoan.', methods: ['GET', 'POST'])]
#[IsGranted('ROLE_ADMIN')]
final class BryozoanController extends AbstractAdminCategoryController
{
    public function __construct(
        EntityManagerInterface $em,
        private readonly BryozoanRepository $bryozoanRepository,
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
    public function edit(Bryozoan $bryozoan, Request $request): Response
    {
        return $this->handleEdit($bryozoan, $request);
    }

    #[Route('/{id}/delete', name: 'delete', methods: ['DELETE'], requirements: ['id' => Requirement::DIGITS])]
    public function remove(Bryozoan $bryozoan): Response
    {
        return $this->handleRemove($bryozoan);
    }

    protected function getRepository(): SearchableRepositoryInterface
    {
        return $this->bryozoanRepository;
    }

    protected function createNewEntity(): object
    {
        return new Bryozoan();
    }

    protected function getFormTypeClass(): string
    {
        return BryozoanType::class;
    }

    protected function getPrefix(): string
    {
        return 'bryozoan';
    }

    protected function getPluralVariableName(): string
    {
        return 'bryozoans';
    }

    protected function getFlashMessages(): array
    {
        return [
            'created' => 'Bryozoan créé avec succès !',
            'updated' => 'Le bryozoan a été modifié avec succès !',
            'deleted' => 'Le bryozoan a bien été supprimé',
        ];
    }
}

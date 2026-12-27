<?php

namespace App\Controller\Admin;

use App\Entity\Mammal;
use App\Form\MammalType;
use App\Repository\MammalRepository;
use App\Repository\SearchableRepositoryInterface;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Routing\Requirement\Requirement;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/admin/mammal', name: 'admin.mammal.', methods: ['GET', 'POST'])]
#[IsGranted('ROLE_ADMIN')]
final class MammalController extends AbstractAdminCategoryController
{
    public function __construct(
        EntityManagerInterface $em,
        private readonly MammalRepository $mammalRepository,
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
    public function edit(Mammal $mammal, Request $request): Response
    {
        return $this->handleEdit($mammal, $request);
    }

    #[Route('/{id}/delete', name: 'delete', methods: ['DELETE'], requirements: ['id' => Requirement::DIGITS])]
    public function remove(Mammal $mammal): Response
    {
        return $this->handleRemove($mammal);
    }

    protected function getRepository(): SearchableRepositoryInterface
    {
        return $this->mammalRepository;
    }

    protected function createNewEntity(): object
    {
        return new Mammal();
    }

    protected function getFormTypeClass(): string
    {
        return MammalType::class;
    }

    protected function getPrefix(): string
    {
        return 'mammal';
    }

    protected function getPluralVariableName(): string
    {
        return 'mammals';
    }

    protected function getFlashMessages(): array
    {
        return [
            'created' => 'Mammifère créé avec succès !',
            'updated' => 'Le mammifère a été modifié avec succès !',
            'deleted' => 'Le mammifère a bien été supprimé',
        ];
    }
}

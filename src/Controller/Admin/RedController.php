<?php

namespace App\Controller\Admin;

use App\Entity\Red;
use App\Form\RedType;
use App\Repository\RedRepository;
use App\Repository\SearchableRepositoryInterface;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Routing\Requirement\Requirement;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/admin/red', name: 'admin.red.', methods: ['GET', 'POST'])]
#[IsGranted('ROLE_ADMIN')]
final class RedController extends AbstractAdminCategoryController
{
    public function __construct(
        EntityManagerInterface $em,
        private readonly RedRepository $redRepository,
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
    public function edit(Red $red, Request $request): Response
    {
        return $this->handleEdit($red, $request);
    }

    #[Route('/{id}/delete', name: 'delete', methods: ['DELETE'], requirements: ['id' => Requirement::DIGITS])]
    public function remove(Red $red): Response
    {
        return $this->handleRemove($red);
    }

    protected function getRepository(): SearchableRepositoryInterface
    {
        return $this->redRepository;
    }

    protected function createNewEntity(): object
    {
        return new Red();
    }

    protected function getFormTypeClass(): string
    {
        return RedType::class;
    }

    protected function getPrefix(): string
    {
        return 'red';
    }

    protected function getPluralVariableName(): string
    {
        return 'reds';
    }

    protected function getFlashMessages(): array
    {
        return [
            'created' => 'L\'algue rouge créée avec succès !',
            'updated' => 'L\'algue rouge a été modifiée avec succès !',
            'deleted' => 'L\'algue rouge a bien été supprimée',
        ];
    }
}

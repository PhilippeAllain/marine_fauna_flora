<?php

namespace App\Controller\Admin;

use App\Entity\Crustacean;
use App\Form\CrustaceanType;
use App\Repository\CrustaceanRepository;
use App\Repository\SearchableRepositoryInterface;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Routing\Requirement\Requirement;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/admin/crustacean', name: 'admin.crustacean.', methods: ['GET', 'POST'])]
#[IsGranted('ROLE_ADMIN')]
final class CrustaceanController extends AbstractAdminCategoryController
{
    public function __construct(
        EntityManagerInterface $em,
        private readonly CrustaceanRepository $crustaceanRepository,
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
    public function edit(Crustacean $crustacean, Request $request): Response
    {
        return $this->handleEdit($crustacean, $request);
    }

    #[Route('/{id}/delete', name: 'delete', methods: ['DELETE'], requirements: ['id' => Requirement::DIGITS])]
    public function remove(Crustacean $crustacean): Response
    {
        return $this->handleRemove($crustacean);
    }

    protected function getRepository(): SearchableRepositoryInterface
    {
        return $this->crustaceanRepository;
    }

    protected function createNewEntity(): object
    {
        return new Crustacean();
    }

    protected function getFormTypeClass(): string
    {
        return CrustaceanType::class;
    }

    protected function getPrefix(): string
    {
        return 'crustacean';
    }

    protected function getPluralVariableName(): string
    {
        return 'crustaceans';
    }

    protected function getFlashMessages(): array
    {
        return [
            'created' => 'Crustace créé avec succès !',
            'updated' => 'Le crustacé a été modifié avec succès !',
            'deleted' => 'Le crustacé a bien été supprimé',
        ];
    }
}

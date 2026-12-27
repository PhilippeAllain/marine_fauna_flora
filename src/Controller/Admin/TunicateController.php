<?php

namespace App\Controller\Admin;

use App\Entity\Tunicate;
use App\Form\TunicateType;
use App\Repository\SearchableRepositoryInterface;
use App\Repository\TunicateRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Routing\Requirement\Requirement;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/admin/tunicate', name: 'admin.tunicate.', methods: ['GET', 'POST'])]
#[IsGranted('ROLE_ADMIN')]
final class TunicateController extends AbstractAdminCategoryController
{
    public function __construct(
        EntityManagerInterface $em,
        private readonly TunicateRepository $tunicateRepository,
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
    public function edit(Tunicate $tunicate, Request $request): Response
    {
        return $this->handleEdit($tunicate, $request);
    }

    #[Route('/{id}/delete', name: 'delete', methods: ['DELETE'], requirements: ['id' => Requirement::DIGITS])]
    public function remove(Tunicate $tunicate): Response
    {
        return $this->handleRemove($tunicate);
    }

    protected function getRepository(): SearchableRepositoryInterface
    {
        return $this->tunicateRepository;
    }

    protected function createNewEntity(): object
    {
        return new Tunicate();
    }

    protected function getFormTypeClass(): string
    {
        return TunicateType::class;
    }

    protected function getPrefix(): string
    {
        return 'tunicate';
    }

    protected function getPluralVariableName(): string
    {
        return 'tunicates';
    }

    protected function getFlashMessages(): array
    {
        return [
            'created' => 'Tunicate créé avec succès !',
            'updated' => 'Le tunicate a été modifié avec succès !',
            'deleted' => 'Le tunicate a bien été supprimé',
        ];
    }
}

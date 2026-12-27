<?php

namespace App\Controller\Admin;

use App\Entity\Sponge;
use App\Form\SpongeType;
use App\Repository\SearchableRepositoryInterface;
use App\Repository\SpongeRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Routing\Requirement\Requirement;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/admin/sponge', name: 'admin.sponge.', methods: ['GET', 'POST'])]
#[IsGranted('ROLE_ADMIN')]
final class SpongeController extends AbstractAdminCategoryController
{
    public function __construct(
        EntityManagerInterface $em,
        private readonly SpongeRepository $spongeRepository,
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
    public function edit(Sponge $sponge, Request $request): Response
    {
        return $this->handleEdit($sponge, $request);
    }

    #[Route('/{id}/delete', name: 'delete', methods: ['DELETE'], requirements: ['id' => Requirement::DIGITS])]
    public function remove(Sponge $sponge): Response
    {
        return $this->handleRemove($sponge);
    }

    protected function getRepository(): SearchableRepositoryInterface
    {
        return $this->spongeRepository;
    }

    protected function createNewEntity(): object
    {
        return new Sponge();
    }

    protected function getFormTypeClass(): string
    {
        return SpongeType::class;
    }

    protected function getPrefix(): string
    {
        return 'sponge';
    }

    protected function getPluralVariableName(): string
    {
        return 'sponges';
    }

    protected function getFlashMessages(): array
    {
        return [
            'created' => 'Éponge créée avec succès !',
            'updated' => 'L\'éponge a été modifiée avec succès !',
            'deleted' => 'L\'éponge a bien été supprimée',
        ];
    }
}

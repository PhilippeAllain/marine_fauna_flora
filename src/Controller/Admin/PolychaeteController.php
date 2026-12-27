<?php

namespace App\Controller\Admin;

use App\Entity\Polychaete;
use App\Form\PolychaeteType;
use App\Repository\PolychaeteRepository;
use App\Repository\SearchableRepositoryInterface;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Routing\Requirement\Requirement;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/admin/polychaete', name: 'admin.polychaete.', methods: ['GET', 'POST'])]
#[IsGranted('ROLE_ADMIN')]
final class PolychaeteController extends AbstractAdminCategoryController
{
    public function __construct(
        EntityManagerInterface $em,
        private readonly PolychaeteRepository $polychaeteRepository,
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
    public function edit(Polychaete $polychaete, Request $request): Response
    {
        return $this->handleEdit($polychaete, $request);
    }

    #[Route('/{id}/delete', name: 'delete', methods: ['DELETE'], requirements: ['id' => Requirement::DIGITS])]
    public function remove(Polychaete $polychaete): Response
    {
        return $this->handleRemove($polychaete);
    }

    protected function getRepository(): SearchableRepositoryInterface
    {
        return $this->polychaeteRepository;
    }

    protected function createNewEntity(): object
    {
        return new Polychaete();
    }

    protected function getFormTypeClass(): string
    {
        return PolychaeteType::class;
    }

    protected function getPrefix(): string
    {
        return 'polychaete';
    }

    protected function getPluralVariableName(): string
    {
        return 'polychaetes';
    }

    protected function getFlashMessages(): array
    {
        return [
            'created' => 'Polychète créé avec succès !',
            'updated' => 'Le polychète a été modifié avec succès !',
            'deleted' => 'Le polychète a bien été supprimé',
        ];
    }
}

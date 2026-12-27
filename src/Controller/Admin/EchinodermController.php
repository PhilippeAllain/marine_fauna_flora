<?php

namespace App\Controller\Admin;

use App\Entity\Echinoderm;
use App\Form\EchinodermType;
use App\Repository\EchinodermRepository;
use App\Repository\SearchableRepositoryInterface;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Routing\Requirement\Requirement;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/admin/echinoderm', name: 'admin.echinoderm.', methods: ['GET', 'POST'])]
#[IsGranted('ROLE_ADMIN')]
final class EchinodermController extends AbstractAdminCategoryController
{
    public function __construct(
        EntityManagerInterface $em,
        private readonly EchinodermRepository $echinodermRepository,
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
    public function edit(Echinoderm $echinoderm, Request $request): Response
    {
        return $this->handleEdit($echinoderm, $request);
    }

    #[Route('/{id}/delete', name: 'delete', methods: ['DELETE'], requirements: ['id' => Requirement::DIGITS])]
    public function remove(Echinoderm $echinoderm): Response
    {
        return $this->handleRemove($echinoderm);
    }

    protected function getRepository(): SearchableRepositoryInterface
    {
        return $this->echinodermRepository;
    }

    protected function createNewEntity(): object
    {
        return new Echinoderm();
    }

    protected function getFormTypeClass(): string
    {
        return EchinodermType::class;
    }

    protected function getPrefix(): string
    {
        return 'echinoderm';
    }

    protected function getPluralVariableName(): string
    {
        return 'echinoderms';
    }

    protected function getFlashMessages(): array
    {
        return [
            'created' => 'L\'échinoderme a été créé avec succès !',
            'updated' => 'L\'échinoderme a été modifié avec succès !',
            'deleted' => 'L\'échinoderme a bien été supprimé',
        ];
    }
}

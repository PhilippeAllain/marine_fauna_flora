<?php

namespace App\Repository;

use App\Entity\Glossary;
use Doctrine\Persistence\ManagerRegistry;
use Knp\Component\Pager\PaginatorInterface;

/**
 * @extends AbstractCategoryRepository<Glossary>
 */
final class GlossaryRepository extends AbstractCategoryRepository
{
    public function __construct(ManagerRegistry $registry, PaginatorInterface $paginator)
    {
        parent::__construct($registry, Glossary::class, $paginator);
    }

    protected function getSearchField(): string
    {
        return 'word'; // ⚠️ Remplacez par le nom exact de la propriété dans App\Entity\Glossary
    }
}

<?php

namespace App\Repository;

use App\Entity\Bird;
use Doctrine\Persistence\ManagerRegistry;
use Knp\Component\Pager\PaginatorInterface;

/**
 * @extends AbstractCategoryRepository<Bird>
 */
final class BirdRepository extends AbstractCategoryRepository
{
    public function __construct(ManagerRegistry $registry, PaginatorInterface $paginator)
    {
        parent::__construct($registry, Bird::class, $paginator);
    }

    protected function getSortFieldAllowList(): array
    {
        return ['e.name', 'e.dci'];
    }
}

<?php

namespace App\Repository;

use App\Entity\Sea;
use Doctrine\Persistence\ManagerRegistry;
use Knp\Component\Pager\PaginatorInterface;

/**
 * @extends AbstractCategoryRepository<Sea>
 */
final class SeaRepository extends AbstractCategoryRepository
{
    public function __construct(ManagerRegistry $registry, PaginatorInterface $paginator)
    {
        parent::__construct($registry, Sea::class, $paginator);
    }
}

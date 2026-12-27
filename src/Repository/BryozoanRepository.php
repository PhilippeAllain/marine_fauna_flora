<?php

namespace App\Repository;

use App\Entity\Bryozoan;
use Doctrine\Persistence\ManagerRegistry;
use Knp\Component\Pager\PaginatorInterface;

/**
 * @extends AbstractCategoryRepository<Bryozoan>
 */
final class BryozoanRepository extends AbstractCategoryRepository
{
    public function __construct(ManagerRegistry $registry, PaginatorInterface $paginator)
    {
        parent::__construct($registry, Bryozoan::class, $paginator);
    }
}

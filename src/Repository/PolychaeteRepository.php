<?php

namespace App\Repository;

use App\Entity\Polychaete;
use Doctrine\Persistence\ManagerRegistry;
use Knp\Component\Pager\PaginatorInterface;

/**
 * @extends AbstractCategoryRepository<Polychaete>
 */
final class PolychaeteRepository extends AbstractCategoryRepository
{
    public function __construct(ManagerRegistry $registry, PaginatorInterface $paginator)
    {
        parent::__construct($registry, Polychaete::class, $paginator);
    }
}

<?php

namespace App\Repository;

use App\Entity\Mollusc;
use Doctrine\Persistence\ManagerRegistry;
use Knp\Component\Pager\PaginatorInterface;

/**
 * @extends AbstractCategoryRepository<Mollusc>
 */
final class MolluscRepository extends AbstractCategoryRepository
{
    public function __construct(ManagerRegistry $registry, PaginatorInterface $paginator)
    {
        parent::__construct($registry, Mollusc::class, $paginator);
    }
}

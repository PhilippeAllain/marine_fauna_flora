<?php

namespace App\Repository;

use App\Entity\Reptile;
use Doctrine\Persistence\ManagerRegistry;
use Knp\Component\Pager\PaginatorInterface;

/**
 * @extends AbstractCategoryRepository<Reptile>
 */
final class ReptileRepository extends AbstractCategoryRepository
{
    public function __construct(ManagerRegistry $registry, PaginatorInterface $paginator)
    {
        parent::__construct($registry, Reptile::class, $paginator);
    }
}

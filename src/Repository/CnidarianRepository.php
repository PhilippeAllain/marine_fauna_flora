<?php

namespace App\Repository;

use App\Entity\Cnidarian;
use Doctrine\Persistence\ManagerRegistry;
use Knp\Component\Pager\PaginatorInterface;

/**
 * @extends AbstractCategoryRepository<Cnidarian>
 */
final class CnidarianRepository extends AbstractCategoryRepository
{
    public function __construct(ManagerRegistry $registry, PaginatorInterface $paginator)
    {
        parent::__construct($registry, Cnidarian::class, $paginator);
    }
}

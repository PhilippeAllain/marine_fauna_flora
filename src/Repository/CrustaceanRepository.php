<?php

namespace App\Repository;

use App\Entity\Crustacean;
use Doctrine\Persistence\ManagerRegistry;
use Knp\Component\Pager\PaginatorInterface;

/**
 * @extends AbstractCategoryRepository<Crustacean>
 */
final class CrustaceanRepository extends AbstractCategoryRepository
{
    public function __construct(ManagerRegistry $registry, PaginatorInterface $paginator)
    {
        parent::__construct($registry, Crustacean::class, $paginator);
    }
}

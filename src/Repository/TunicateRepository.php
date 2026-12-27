<?php

namespace App\Repository;

use App\Entity\Tunicate;
use Doctrine\Persistence\ManagerRegistry;
use Knp\Component\Pager\PaginatorInterface;

/**
 * @extends AbstractCategoryRepository<Tunicate>
 */
final class TunicateRepository extends AbstractCategoryRepository
{
    public function __construct(ManagerRegistry $registry, PaginatorInterface $paginator)
    {
        parent::__construct($registry, Tunicate::class, $paginator);
    }
}

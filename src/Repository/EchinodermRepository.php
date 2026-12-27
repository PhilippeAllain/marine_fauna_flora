<?php

namespace App\Repository;

use App\Entity\Echinoderm;
use Doctrine\Persistence\ManagerRegistry;
use Knp\Component\Pager\PaginatorInterface;

/**
 * @extends AbstractCategoryRepository<Echinoderm>
 */
final class EchinodermRepository extends AbstractCategoryRepository
{
    public function __construct(ManagerRegistry $registry, PaginatorInterface $paginator)
    {
        parent::__construct($registry, Echinoderm::class, $paginator);
    }
}

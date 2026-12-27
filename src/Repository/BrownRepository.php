<?php

namespace App\Repository;

use App\Entity\Brown;
use Doctrine\Persistence\ManagerRegistry;
use Knp\Component\Pager\PaginatorInterface;

/**
 * @extends AbstractCategoryRepository<Brown>
 */
final class BrownRepository extends AbstractCategoryRepository
{
    public function __construct(ManagerRegistry $registry, PaginatorInterface $paginator)
    {
        parent::__construct($registry, Brown::class, $paginator);
    }
}

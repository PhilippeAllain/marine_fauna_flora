<?php

namespace App\Repository;

use App\Model\SearchData;
use Knp\Component\Pager\Pagination\PaginationInterface;

interface SearchableRepositoryInterface
{
    public function findBySearch(SearchData $searchData, int $page, int $limit = 2): PaginationInterface;

    public function paginate(int $page): PaginationInterface;

    public function find(mixed $id, ?int $lockMode = null, ?int $lockVersion = null): ?object;
}

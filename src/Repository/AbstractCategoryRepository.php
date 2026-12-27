<?php

namespace App\Repository;

use App\Model\SearchData;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;
use Knp\Component\Pager\Pagination\PaginationInterface;
use Knp\Component\Pager\PaginatorInterface;

/**
 * @template T of object
 * @extends ServiceEntityRepository<T>
 */
abstract class AbstractCategoryRepository extends ServiceEntityRepository implements SearchableRepositoryInterface
{
    public function __construct(
        ManagerRegistry $registry,
        string $entityClass,
        protected readonly PaginatorInterface $paginator,
    ) {
        parent::__construct($registry, $entityClass);
    }

    public function paginate(int $page): PaginationInterface
    {
        $field = $this->getSearchField();

        return $this->paginator->paginate(
            $this->createQueryBuilder('e')->orderBy('e.' . $field, 'ASC'),
            $page,
            2,
            [
                'distinct' => true,
                'sortFieldAllowList' => $this->getSortFieldAllowList(),
            ]
        );
    }

    public function findBySearch(SearchData $searchData, int $page, int $limit = 2): PaginationInterface
    {
        $field = $this->getSearchField();

        return $this->paginator->paginate(
            $this->createQueryBuilder('e')
                ->where('e.' . $field . ' LIKE :q')
                ->setParameter('q', "%{$searchData->q}%")
                ->orderBy('e.' . $field, 'ASC'),
            $page,
            $limit
        );
    }

    /**
     * Champ principal utilisé pour le tri et la recherche (par défaut 'name')
     */
    protected function getSearchField(): string
    {
        return 'name';
    }

    /**
     * Champs autorisés par défaut pour le tri KnpPaginator
     * @return string[]
     */
    protected function getSortFieldAllowList(): array
    {
        return ['e.' . $this->getSearchField()];
    }
}

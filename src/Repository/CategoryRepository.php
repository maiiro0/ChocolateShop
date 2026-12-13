<?php

namespace App\Repository;

use App\Entity\Category;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Category>
 */
class CategoryRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Category::class);
    }

    public function hasProducts(Category $category): bool
    {
        return (int) $this->createQueryBuilder('c')
            ->select('COUNT(p.id)')
            ->leftJoin('c.products', 'p')
            ->andWhere('c = :category')
            ->setParameter('category', $category)
            ->getQuery()
            ->getSingleScalarResult() > 0;
    }
}

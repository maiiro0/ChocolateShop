<?php

namespace App\Repository;

use App\Entity\Product;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Product>
 */
class ProductRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Product::class);
    }

    /**
     * Récupère les champs dont les cartes produit ont besoin, avec une image par défaut si nécessaire.
     *
     * @return list<array{name: string, price: float, brand: string, category: string, image: string}>
     */
    public function findForCatalog(
        ?float $maxPrice = null,
        ?string $category = null,
        ?string $brand = null,
        bool $bestSellersOnly = false,
    ): array {
        $query = $this->createQueryBuilder('p')
            ->select('p.name AS name', 'p.price AS price', 'b.name AS brand', 'c.name AS category')
            ->addSelect('COALESCE(p.image, :defaultImage) AS image')
            ->innerJoin('p.brand', 'b')
            ->innerJoin('p.category', 'c')
            ->setParameter('defaultImage', 'TabletteNoir.svg')
            ->orderBy('p.id', 'ASC');

        // Chaque filtre renseigné ajoute une condition à la requête exécutée en base.
        if (null !== $maxPrice) {
            $query->andWhere('p.price <= :maxPrice')->setParameter('maxPrice', $maxPrice);
        }

        if (null !== $category) {
            $query->andWhere('c.name = :category')->setParameter('category', $category);
        }

        if (null !== $brand) {
            $query->andWhere('b.name = :brand')->setParameter('brand', $brand);
        }

        // L’accueil demande uniquement les produits marqués pour le carrousel.
        if ($bestSellersOnly) {
            $query->andWhere('p.best_seller = true');
        }

        return $query->getQuery()->getArrayResult();
    }
}

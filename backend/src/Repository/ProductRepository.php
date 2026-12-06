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
     * @return Product[] Produits dont la quantité est inférieure ou égale au seuil
     */
    public function findLowStock(): array
    {
        return $this->createQueryBuilder('p')
            ->andWhere('p.quantity <= p.minQuantity')
            ->orderBy('p.quantity', 'ASC')
            ->getQuery()
            ->getResult();
    }
}
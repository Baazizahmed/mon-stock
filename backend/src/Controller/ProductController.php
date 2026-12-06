<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Attribute\Route;
use App\Repository\ProductRepository;

final class ProductController extends AbstractController
{
    #[Route('/api/products', name: 'api_products_list', methods: ['GET'])]
    public function list(ProductRepository $productRepository): JsonResponse
    {
        $products = $productRepository->findAll();

        $data = array_map(fn($p) => [
            'id' => $p->getId(),
            'name' => $p->getName(),
            'sku' => $p->getSku(),
            'price' => $p->getPrice(),
            'Quantity' => $p->getQuantity(),
            'minQuantity' => $p->getMinQuantity(),
            'category' => $p->getCategory()->getName(),
            'supplier' => $p->getSupplier()->getName(),
        ], $products);
        

        return $this->json($data);
    }

        #[Route('/api/products/{id}', name: 'api_products_show', methods: ['GET'])]
    public function show(int $id, ProductRepository $productRepository): JsonResponse
    {
        $p = $productRepository->find($id);

        if ($p === null) {
            return $this->json(['error' => 'Produit introuvable'], 404);
        }

        return $this->json([
            'id' => $p->getId(),
            'name' => $p->getName(),
            'description' => $p->getDescription(),
            'sku' => $p->getSku(),
            'price' => $p->getPrice(),
            'quantity' => $p->getQuantity(),
            'minQuantity' => $p->getMinQuantity(),
            'category' => $p->getCategory()?->getName(),
            'supplier' => $p->getSupplier()?->getName(),
            'createdAt' => $p->getCreatedAt()?->format('Y-m-d H:i:s'),
        ]);
    }
}

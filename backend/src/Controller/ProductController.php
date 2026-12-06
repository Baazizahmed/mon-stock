<?php

namespace App\Controller;

use App\Entity\Product;
use App\Repository\CategoryRepository;
use App\Repository\ProductRepository;
use App\Repository\SupplierRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;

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
            'quantity' => $p->getQuantity(),
            'minQuantity' => $p->getMinQuantity(),
            'category' => $p->getCategory()?->getName(),
            'supplier' => $p->getSupplier()?->getName(),
        ], $products);

        return $this->json($data);
    }

    #[Route('/api/products/{id}', name: 'api_products_show', methods: ['GET'], requirements: ['id' => '\d+'])]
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

    #[Route('/api/products', name: 'api_products_create', methods: ['POST'])]
    public function create(
        Request $request,
        EntityManagerInterface $entityManager,
        CategoryRepository $categoryRepository,
        SupplierRepository $supplierRepository
    ): JsonResponse {
        $data = json_decode($request->getContent(), true);

        if (!$data || empty($data['name']) || empty($data['sku']) || !isset($data['price'], $data['quantity'], $data['minQuantity'])) {
            return $this->json(['error' => 'Champs obligatoires : name, sku, price, quantity, minQuantity'], 400);
        }

        $product = new Product();
        $product->setName($data['name']);
        $product->setDescription($data['description'] ?? null);
        $product->setSku($data['sku']);
        $product->setPrice((string) $data['price']);
        $product->setQuantity((int) $data['quantity']);
        $product->setMinQuantity((int) $data['minQuantity']);

        if (!empty($data['categoryId'])) {
            $product->setCategory($categoryRepository->find($data['categoryId']));
        }
        if (!empty($data['supplierId'])) {
            $product->setSupplier($supplierRepository->find($data['supplierId']));
        }

        $entityManager->persist($product);
        $entityManager->flush();

        return $this->json(['id' => $product->getId(), 'message' => 'Produit créé'], 201);
    }

    #[Route('/api/products/{id}', name: 'api_products_update', methods: ['PUT'])]
    public function update(
        int $id,
        Request $request,
        ProductRepository $productRepository,
        EntityManagerInterface $entityManager,
        CategoryRepository $categoryRepository,
        SupplierRepository $supplierRepository
    ): JsonResponse {
        $product = $productRepository->find($id);

        if ($product === null) {
            return $this->json(['error' => 'Produit introuvable'], 404);
        }

        $data = json_decode($request->getContent(), true);

        if (!$data) {
            return $this->json(['error' => 'Données invalides'], 400);
        }

        if (isset($data['name'])) {
            $product->setName($data['name']);
        }
        if (array_key_exists('description', $data)) {
            $product->setDescription($data['description']);
        }
        if (isset($data['sku'])) {
            $product->setSku($data['sku']);
        }
        if (isset($data['price'])) {
            $product->setPrice((string) $data['price']);
        }
        if (isset($data['quantity'])) {
            $product->setQuantity((int) $data['quantity']);
        }
        if (isset($data['minQuantity'])) {
            $product->setMinQuantity((int) $data['minQuantity']);
        }
        if (array_key_exists('categoryId', $data)) {
            $product->setCategory($data['categoryId'] ? $categoryRepository->find($data['categoryId']) : null);
        }
        if (array_key_exists('supplierId', $data)) {
            $product->setSupplier($data['supplierId'] ? $supplierRepository->find($data['supplierId']) : null);
        }

        $entityManager->flush();

        return $this->json(['message' => 'Produit mis à jour']);
    }

    #[Route('/api/products/{id}', name: 'api_products_delete', methods: ['DELETE'])]
    public function delete(int $id, ProductRepository $productRepository, EntityManagerInterface $entityManager): JsonResponse
    {
        $product = $productRepository->find($id);

        if ($product === null) {
            return $this->json(['error' => 'Produit introuvable'], 404);
        }

        $entityManager->remove($product);
        $entityManager->flush();

        return $this->json(['message' => 'Produit supprimé']);
    }

    #[Route('/api/products/low-stock', name: 'api_products_low_stock', methods: ['GET'])]
    public function lowStock(ProductRepository $productRepository): JsonResponse
    {
        $products = $productRepository->findLowStock();

        $data = array_map(fn($p) => [
            'id' => $p->getId(),
            'name' => $p->getName(),
            'sku' => $p->getSku(),
            'price' => $p->getPrice(),
            'quantity' => $p->getQuantity(),
            'minQuantity' => $p->getMinQuantity(),
            'category' => $p->getCategory()?->getName(),
            'supplier' => $p->getSupplier()?->getName(),
        ], $products);

        return $this->json($data);


        
    
    }
}
<?php

namespace App\Controller;

use App\Repository\SupplierRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Attribute\Route;

final class SupplierController extends AbstractController
{
    #[Route('/api/suppliers', name: 'app_suppliers_list', methods: ['GET'])]
    public function list(SupplierRepository $supplierRepository): JsonResponse
    {
        $suppliers = $supplierRepository->findAll();

        $data = array_map(fn($supplier) => [
            'id'   => $supplier->getId(),
            'name' => $supplier->getName(),
        ], $suppliers);

        return $this->json($data);
    }
}

<?php

namespace App\Controller;

use App\Repository\FundRepository;
use App\Serializer\FundSerializer;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;

class FundsController extends AbstractController
{
    public function __construct(private FundRepository $fundRepository, private FundSerializer $fundSerializer)
    {
    }

    #[Route('/api/funds', methods: ['GET'])]
    public function funds(Request $request): JsonResponse
    {
        $validSortFields = ['last_price', 'last_price_date', 'ongoing_charge', 'rating_analyst'];
        $validFilterFields = ['currency', 'rating_analyst'];

        $page = $request->query->getInt('page', 1);
        $limit = $request->query->getInt('limit', 10);
        $sortBy = $request->query->get('sort_by', null);
        $sortOrder = $request->query->get('sort_order', 'ASC');

        if (!$sortBy || !in_array($sortBy, $validSortFields)) {
            $sortBy = 'id';
        }

        $filters = [];
        foreach ($validFilterFields as $field) {
            if ($request->query->has($field)) {
                $filters[$field] = $request->query->get($field);
            }
        }
        
        $funds = $this->fundRepository->findWithPagination($page, $limit, $sortBy, $sortOrder, $filters);
        
        $serializedFunds = array_map(
            fn($fund) => $this->fundSerializer->serialize($fund),
            $funds
        );

        return new JsonResponse([
            'currentPage' => $page,
            'itemsPerPage' => $limit,
            'totalItems' => count($funds),
            'data' => $serializedFunds,
        ]);
    }

}
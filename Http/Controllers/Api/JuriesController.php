<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api;

use App\CQRS\Handlers\JuryListQueryHandler;
use App\CQRS\Queries\JuryListQuery;
use App\Http\Controllers\Controller;
use App\Http\Resources\JuryResource;
use App\Http\Requests\JuryListRequest;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use OpenApi\Attributes as OA;

#[OA\Tag(name: 'juries', description: 'Жюри премии')]
class JuriesController extends Controller
{
    public function __construct(
        private readonly JuryListQueryHandler $listHandler,
    ) {}

    #[OA\Get(
        path: '/api/juries',
        tags: ['juries'],
        summary: 'Список жюри с фильтрацией и пагинацией',
        operationId: 'getJuriesList',
        parameters: [
            new OA\Parameter(name: 'page', in: 'query', schema: new OA\Schema(type: 'integer', default: 1, minimum: 1, example: 1)),
			new OA\Parameter(name: 'per_page', in: 'query', schema: new OA\Schema(type: 'integer', default: 20, minimum: 1, maximum: 100, example: 20)),
            new OA\Parameter(name: 'category_ids[]', in: 'query', schema: new OA\Schema(type: 'array', items: new OA\Items(type: 'integer')),
                description: 'Фильтр по категориям (только массив ID): category_ids[]=1&category_ids[]=2'),
            new OA\Parameter(name: 'type_ids[]', in: 'query', schema: new OA\Schema(type: 'array', items: new OA\Items(type: 'integer')),
                description: 'Фильтр по типам (только массив ID): type_ids[]=1'),
            new OA\Parameter(name: 'year_ids[]', in: 'query', schema: new OA\Schema(type: 'array', items: new OA\Items(type: 'integer')),
                description: 'Фильтр по годам (только массив годов): year_ids[]=2024&year_ids[]=2023'),
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: 'OK',
                content: new OA\JsonContent(ref: '#/components/schemas/PaginatedJuries')
            )
        ]
    )]
    public function list(JuryListRequest $request): AnonymousResourceCollection
    {
        $validated = $request->validated();

        $query = new JuryListQuery(
            page: (int) ($validated['page'] ?? 1),
            perPage: (int) ($validated['per_page'] ?? 20),
            categoryIds: $validated['category_ids'] ?? null,
            typeIds: $validated['type_ids'] ?? null,
            yearIds: $validated['year_ids'] ?? null,
        );

        $result = $this->listHandler->execute($query);

        return JuryResource::collection($result);
    }
}


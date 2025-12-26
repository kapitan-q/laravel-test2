<?php

declare(strict_types=1);

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use OpenApi\Attributes as OA;

#[OA\Schema(
    schema: 'Nomination',
    type: 'object',
    required: ['id', 'name'],
    properties: [
        new OA\Property(property: 'id', type: 'integer', example: 1),
        new OA\Property(property: 'category', ref: '#/components/schemas/NominationCategory'),
        new OA\Property(property: 'year', ref: '#/components/schemas/NominationYear'),
        new OA\Property(property: 'name', type: 'string', example: 'Номинация'),
    ]
)]
final class NominationResource extends JsonResource
{
    /**
     * @return array{id: int, category: array, year: array, name: string}
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'category' => $this->whenLoaded('category', fn() => NominationCategoryResource::make($this->category)->toArray($request)),
            'year' => $this->whenLoaded('year', fn() => NominationYearResource::make($this->year)->toArray($request)),
            'name' => $this->name,
        ];
    }
}


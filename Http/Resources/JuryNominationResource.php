<?php

declare(strict_types=1);

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use OpenApi\Attributes as OA;
use App\Http\Resources\NominationYearResource;

#[OA\Schema(
    schema: 'JuryNomination',
    type: 'object',
    required: ['year', 'category'],
    properties: [
        new OA\Property(property: 'year', ref: '#/components/schemas/NominationYear'),
        new OA\Property(property: 'category', ref: '#/components/schemas/NominationCategory'),
    ]
)]
final class JuryNominationResource extends JsonResource
{
    /**
     * @return array{year: array, category: array}
     */
    public function toArray(Request $request): array
    {
        // $this - это Nomination, получаем year через связь
        $year = $this->year;
        // Категорию берем из самой номинации
        $category = $this->category;

        return [
            'year' => $this->whenLoaded('year', fn() => NominationYearResource::make($year)->toArray($request)),
            'category' => $category ? NominationCategoryResource::make($category)->toArray($request) : null,
        ];
    }
}


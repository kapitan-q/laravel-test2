<?php

declare(strict_types=1);

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use OpenApi\Attributes as OA;

#[OA\Schema(
    schema: 'NominationYear',
    type: 'object',
    required: ['year', 'name'],
    properties: [
        new OA\Property(property: 'year', type: 'integer', example: 2024),
        new OA\Property(property: 'name', type: 'string', example: '2024 год'),
    ]
)]
final class NominationYearResource extends JsonResource
{
    /**
     * @return array{year: int, name: string}
     */
    public function toArray(Request $request): array
    {
        return [
            'year' => $this->year,
            'name' => $this->name,
        ];
    }
}


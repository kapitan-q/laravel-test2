<?php

declare(strict_types=1);

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Http\Request;
use OpenApi\Attributes as OA;

#[OA\Schema(
    schema: 'Jury',
    type: 'object',
    required: ['id', 'full_name'],
    properties: [
        new OA\Property(property: 'id', type: 'integer', example: 1),
        new OA\Property(property: 'full_name', type: 'string', example: 'Иванов Иван Иванович'),
        new OA\Property(property: 'position', type: 'string', nullable: true, example: 'Директор по развитию'),
        new OA\Property(property: 'company', type: 'string', nullable: true, example: 'ООО "Компания"'),
        new OA\Property(property: 'photo', type: 'string', nullable: true, example: '/storage/juries/1.jpg'),
        new OA\Property(property: 'nominations', type: 'array', items: new OA\Items(ref: '#/components/schemas/Nomination')),
    ]
)]
final class JuryResource extends JsonResource
{
    /**
     * @return array{
     *   id: int,
     *   full_name: string,
     *   position: ?string,
     *   company: ?string,
     *   photo: ?string,
     *   nominations?: AnonymousResourceCollection
     * }
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'full_name' => $this->full_name,
            'position' => $this->position,
            'company' => $this->company,
            'photo' => $this->photo,
            'nominations' => $this->whenLoaded('nominations', fn () => NominationResource::collection($this->nominations)),
        ];
    }
}


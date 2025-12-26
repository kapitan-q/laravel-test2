<?php

declare(strict_types=1);

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use OpenApi\Attributes as OA;

#[OA\Schema(
    schema: 'JuryListRequest',
    properties: [
        new OA\Property(property: 'page', type: 'integer', default: 1, minimum: 1, example: 1),
        new OA\Property(property: 'per_page', type: 'integer', default: 20, minimum: 1, maximum: 100, example: 20),
        new OA\Property(property: 'category_ids', type: 'array', items: new OA\Items(type: 'integer'), nullable: true, example: [1, 2], description: 'Фильтр по категориям (только массив ID): category_ids[]=1&category_ids[]=2'),
        new OA\Property(property: 'type_ids', type: 'array', items: new OA\Items(type: 'integer'), nullable: true, example: [1], description: 'Фильтр по типам (только массив ID): type_ids[]=1'),
        new OA\Property(property: 'year_ids', type: 'array', items: new OA\Items(type: 'integer'), nullable: true, example: [2024, 2023], description: 'Фильтр по годам (только массив годов): year_ids[]=2024&year_ids[]=2023'),
    ]
)]
final class JuryListRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'page' => ['sometimes', 'integer', 'min:1'],
            'per_page' => ['sometimes', 'integer', 'min:1', 'max:100'],
            'category_ids' => ['sometimes', 'array'],
            'category_ids.*' => ['integer'],
            'type_ids' => ['sometimes', 'array'],
            'type_ids.*' => ['integer'],
            'year_ids' => ['sometimes', 'array'],
            'year_ids.*' => ['integer'],
        ];
    }
}


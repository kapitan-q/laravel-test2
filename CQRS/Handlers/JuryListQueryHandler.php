<?php

declare(strict_types=1);

namespace App\CQRS\Handlers;

use App\CQRS\Queries\JuryListQuery;
use App\Models\Jury;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

final readonly class JuryListQueryHandler
{
    public function execute(JuryListQuery $query): LengthAwarePaginator
    {
        $builder = Jury::query()
            ->with([
                'nominations' => fn($q) => $q->active()->with(['year', 'category.type']),
            ])
            ->active()
            ->when($query->categoryIds, fn (Jury $q) => $q->whereNominationCategoriesIn($query->categoryIds))
            ->when($query->typeIds, fn ($q) => $q->whereHas('nominations.category', fn ($subQ) => $subQ
                ->whereIn('nomination_categories.nomination_type_id', $query->typeIds)))
            ->when($query->yearIds, fn ($q) => $q->whereHas('nominations', fn ($subQ) => $subQ
                ->whereYearIn($query->yearIds)))
            ->ordered();

        return $builder->paginate($query->perPage, ['*'], 'page', $query->page);
    }
}


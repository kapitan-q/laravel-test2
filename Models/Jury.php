<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Jury extends Model
{
    use HasFactory;

    protected $fillable = [
        'full_name',
        'position',
        'company',
        'photo',
        'active',
    ];

    protected $casts = [
        'active' => 'boolean',
    ];

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('juries.active', true);
    }

    public function scopeOrdered(Builder $query): Builder
    {
        return $query->orderBy('full_name');
    }

    /**
     * Ограничение по категориям номинаций жюри (через pivot `jury_nomination`).
     *
     * @param Builder   $query
     * @param int[]     $categoryIds
     */
	public function scopeWhereNominationCategoriesIn(Builder $query, array $categoryIds): Builder
	{
		return $query->whereHas('nominations', fn (Builder $subQ) =>
			$subQ->whereIn('nominations.nomination_category_id', $categoryIds)
		);
	}

	/**
	 * Получить типы номинаций через категории номинаций
	 * Типы получаются через категории номинаций, к которым привязан жюри
	 */
	public function getTypesAttribute()
	{
		if (!$this->relationLoaded('nominations')) {
			$this->load('nominations.category.type');
		}

		$nominations = $this->getRelationValue('nominations');
		
		return $nominations
			->pluck('category.type')
			->filter()
			->unique('id')
			->values();
	}

	public function nominations(): BelongsToMany
    {
        return $this->belongsToMany(Nomination::class, 'jury_nomination', 'jury_id', 'nomination_id')
            ->withTimestamps();
    }
}


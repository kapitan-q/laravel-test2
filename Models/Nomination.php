<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasOneThrough;

class Nomination extends Model
{
	use HasFactory;

	protected $fillable = [
		'year_id',
		'nomination_category_id',
		'name',
		'active',
	];

	protected $casts = [
		'active' => 'boolean',
	];

	public function scopeActive(Builder $query): Builder
	{
		return $query->where('active', true);
	}

	public function scopeOrdered(Builder $query): Builder
	{
		return $query->orderByDesc('year_id');
	}

	public function year(): BelongsTo
	{
		return $this->belongsTo(NominationYear::class, 'year_id');
	}

	public function category(): BelongsTo
	{
		return $this->belongsTo(NominationCategory::class, 'nomination_category_id');
	}

	public function type(): HasOneThrough
	{
		return $this->hasOneThrough(
			NominationType::class,
			NominationCategory::class,
			'id', // Foreign key on NominationCategory table
			'id', // Foreign key on NominationType table
			'nomination_category_id', // Local key on Nomination table
			'nomination_type_id' // Local key on NominationCategory table
		);
	}

	public function scopeWhereYearIn(Builder $query, array $years): Builder
	{
		return $query->whereHas('year', function ($yearQ) use ($years) {
			$yearQ->whereYearIn($years);
		});
	}
}


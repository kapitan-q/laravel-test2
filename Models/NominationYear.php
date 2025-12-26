<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class NominationYear extends Model
{
	use HasFactory;

	protected $fillable = [
		'year',
		'name',
		'active',
		'applications_start_at',
		'applications_end_at',
		'applications_close_at',
	];

	protected $casts = [
		'year' => 'integer',
		'active' => 'boolean',
		'applications_start_at' => 'datetime',
		'applications_end_at' => 'datetime',
		'applications_close_at' => 'datetime',
	];

	public function scopeActive(Builder $query): Builder
	{
		return $query->where('active', true);
	}

	public function scopeOrdered(Builder $query): Builder
	{
		return $query->orderByDesc('year');
	}

	public function scopeWhereYearIn(Builder $query, array $years): Builder
	{
		return $query->whereIn('year', $years);
	}

	public function nominations(): HasMany
	{
		return $this->hasMany(Nomination::class, 'year_id');
	}

	public function galleries(): HasMany
	{
		return $this->hasMany(AwardsGallery::class, 'year_id');
	}
}


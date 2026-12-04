<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use App\Http\Filters\V1\QueryFilter;
use Illuminate\Database\Eloquent\Builder;

#[Fillable(['vehicle', 'description', 'status', 'user_id'])]
class Vehicle extends Model
{
    use HasFactory;

    /**
     * The user who wrote the vehicle. Each vehicle belongs to one user,
     * found through the user_id column.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
    * Query scope: Vehicle::filter($filters) applies the filters sent in the URL.
    */
    public function scopeFilter(Builder $builder, QueryFilter $filters): Builder
    {
       return $filters->apply($builder);
    }
}
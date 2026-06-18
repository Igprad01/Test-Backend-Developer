<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids; // Import the trait
use Illuminate\Database\Eloquent\Builder; // Import Builder for type hinting

class Courier extends Model
{
    use HasFactory, HasUuids; // Use the trait

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'phone',
        'email',
        'level',
        'status',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'level' => 'integer',
        'status' => 'boolean',
    ];

    /**
     * Scope a query to search for couriers by name.
     */
    public function scopeSearch(Builder $query, ?string $search): void
    {
        if ($search) {
            $query->where('name', 'LIKE', '%' . $search . '%');
        }
    }

    /**
     * Scope a query to filter couriers by level.
     */
    public function scopeFilterByLevel(Builder $query, ?string $levels): void
    {
        if ($levels) {
            $levelArray = explode(',', $levels);
            $query->whereIn('level', $levelArray);
        }
    }
}

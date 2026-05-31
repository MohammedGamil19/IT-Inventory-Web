<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Location extends Model
{
    use HasFactory;

    protected $fillable = ['householder', 'column', 'row'];

    protected $appends = ['name'];

    /**
     * Computed full name: H1-A3
     */
    public function getNameAttribute(): string
    {
        return "{$this->householder}-{$this->column}{$this->row}";
    }

    public function assets(): HasMany
    {
        return $this->hasMany(Asset::class);
    }
}
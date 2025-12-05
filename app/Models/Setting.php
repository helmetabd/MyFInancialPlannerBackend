<?php

namespace App\Models;

use App\Traits\DisplayNameTrait;
use App\Traits\TrackerTrait;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    use HasFactory, DisplayNameTrait, TrackerTrait;

    protected $fillable = [
        'name',
        'display_name',
        'scope',
        'type',
        'value',
        'description',
    ];

    protected function value(): Attribute
    {
        return Attribute::make(
            set: fn($value) => json_encode($value),
            get: fn($value) => json_decode($value),
        );
    }
}

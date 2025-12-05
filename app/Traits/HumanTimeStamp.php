<?php

namespace App\Traits;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Casts\Attribute;

trait HumanTimeStamp
{
    protected function createdAt(): Attribute
    {
        return Attribute::make(
            get: fn($value) => Carbon::parse($value, 'Asia/Jakarta')->toDateTimeString()
        );
    }
    protected function updatedAt(): Attribute
    {
        return Attribute::make(
            get: fn($value) => Carbon::parse($value, 'Asia/Jakarta')->toDateTimeString()
        );
    }
}

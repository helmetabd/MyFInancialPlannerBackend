<?php

namespace App\Traits;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Support\Str;


trait DisplayNameTrait
{
    protected function displayName(): Attribute
  {
    return Attribute::make(
      set: fn ($value) => [
        'name' => Str::slug($value, '_'),
        'display_name' => $value
      ],
    );
  }
}

<?php

namespace App\Models;

use App\Traits\DisplayNameTrait;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Role extends Model
{
    use HasFactory, DisplayNameTrait;

    protected $fillable = ['name','display_name'];
    public $timestamps = false;
}

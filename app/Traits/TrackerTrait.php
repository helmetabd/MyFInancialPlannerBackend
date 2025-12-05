<?php

namespace App\Traits;

use App\Models\User;
use Illuminate\Support\Facades\Auth;

trait TrackerTrait
{
    protected static function booted(): void
    {
        static::creating(function ($model) {
            $auth = Auth::user();
            $id = $auth instanceof User ? $auth->id : (is_int($auth) ? $auth : 1);
            // set foreign key directly to avoid associating integer to relation
            $model->created_by = $id;
        });

        static::updating(function ($model) {
            $auth = Auth::user();
            $id = $auth instanceof User ? $auth->id : (is_int($auth) ? $auth : 1);
            $model->updated_by = $id;
        });
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by', 'id');
    }

    public function updater()
    {
        return $this->belongsTo(User::class, 'updated_by', 'id');
    }
}

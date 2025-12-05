<?php

namespace App\Traits;

use App\Jobs\WriteUserLog;
use App\Models\UserLog;
use Illuminate\Support\Arr;

trait UserLoggable
{
    protected static function bootUserLoggable(): void
    {
        // created
        static::created(function ($model) {
            static::logUserAction('created', $model, ['attributes' => $model->getAttributes()]);
        });

        // updated
        static::updated(function ($model) {
            $changes = $model->getChanges();
            $original = [];
            foreach ($changes as $k => $v) {
                $original[$k] = $model->getOriginal($k);
            }
            static::logUserAction('updated', $model, ['changes' => $changes, 'original' => $original]);
        });

        // deleted (soft or force delete)
        static::deleted(function ($model) {
            $action = method_exists($model, 'isForceDeleting') && $model->isForceDeleting() ? 'force_deleted' : 'deleted';
            static::logUserAction($action, $model, ['attributes' => $model->getAttributes()]);
        });

        // restored (only for models using SoftDeletes)
        try {
            $uses = class_uses_recursive(static::class);
        } catch (\Throwable $e) {
            $uses = [];
        }

        if (in_array('Illuminate\\Database\\Eloquent\\SoftDeletes', $uses, true)) {
            static::restored(function ($model) {
                static::logUserAction('restored', $model, ['attributes' => $model->getAttributes()]);
            });
        }
    }

    protected static function logUserAction(string $action, $model, array $metadata = []): void
    {
        try {
            $userId = null;
            if (function_exists('auth')) {
                $user = auth()->user();
                $userId = $user ? $user->id : null;
            }

            $route = null;
            $ip = null;
            $ua = null;
            if (function_exists('request')) {
                try {
                    $req = request();
                    $route = optional($req->route())->uri();
                    $ip = $req->ip();
                    $ua = $req->header('User-Agent');
                } catch (\Throwable $e) {
                    // ignore request read errors (e.g., in console jobs)
                }
            }

            // try to detect parent project id for relation models and include it in metadata
            $projectId = null;
            try {
                if (is_object($model)) {
                    // common convention: relation models have project_id attribute
                    if (isset($model->project_id) && !empty($model->project_id)) {
                        $projectId = $model->project_id;
                    } elseif (method_exists($model, 'project')) {
                        // attempt to read relation if available
                        $rel = $model->project;
                        if (is_object($rel) && method_exists($rel, 'getKey')) {
                            $projectId = $rel->getKey();
                        }
                    }
                }
            } catch (\Throwable $e) {
                // ignore
            }

            if ($projectId) {
                $metadata = array_merge(['project_id' => $projectId], (array) $metadata);
            }

            // dispatch queued job to create user log with model context
            WriteUserLog::dispatch(
                $userId,
                $action,
                $route,
                is_object($model) ? get_class($model) : null,
                is_object($model) ? $model->getKey() : null,
                $metadata ?: null,
                $ip,
                $ua
            );
        } catch (\Throwable $e) {
            // do not break primary flow if logging fails
        }
    }
}

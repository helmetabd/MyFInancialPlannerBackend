<?php

namespace App\Jobs;

use App\Models\UserLog;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;

class WriteUserLog implements ShouldQueue
{
    use Queueable;
    public function __construct(
        private int $auth_id,
        private string $action,
        private string|null $route = null,
        private string|null $model_type = null,
        private int|null $model_id = null,
        private array|null $metadata = null,
        private string|null $ip = null,
        private string|null $user_agent = null
    ) {
    }

    public function handle(): void
    {
        $log = new UserLog();
        if (!is_null($this->auth_id)) {
            $log->user()->associate($this->auth_id);
        }
        $data = [
            'action' => $this->action,
            'route' => $this->route,
            'model_type' => $this->model_type,
            'model_id' => $this->model_id,
            'metadata' => $this->metadata,
            'ip' => $this->ip,
            'user_agent' => $this->user_agent,
            'created_at' => now(),
        ];
        $log->fill($data);
        $log->save();
    }
}

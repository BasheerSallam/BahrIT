<?php

namespace App\Traits;

use App\Models\AdminLog;
use Illuminate\Database\Eloquent\Model;

trait LogsAdminActions
{
    protected function logCreate(Model $model, string $description = ''): void
    {
        $this->logEntry('create', $model, $description, [], $model->toArray());
    }

    protected function logUpdate(Model $model, array $oldValues = [], string $description = ''): void
    {
        $this->logEntry('update', $model, $description, $oldValues, $model->getChanges());
    }

    protected function logDelete(Model $model, string $description = ''): void
    {
        $this->logEntry('delete', $model, $description, $model->toArray(), []);
    }

    protected function logCustom(string $action, string $description): void
    {
        if (!auth()->check()) return;

        AdminLog::create([
            'user_id' => auth()->id(),
            'action' => $action,
            'description' => $description,
            'ip_address' => request()->ip(),
        ]);
    }

    protected function logEntry(string $action, Model $model, string $description, array $oldValues, array $newValues): void
    {
        if (!auth()->check()) return;

        AdminLog::create([
            'user_id' => auth()->id(),
            'action' => $action,
            'model_type' => get_class($model),
            'model_id' => $model->id,
            'description' => $description ?: "{$action} " . class_basename($model) . " #{$model->id}",
            'old_values' => $oldValues ?: null,
            'new_values' => $newValues ?: null,
            'ip_address' => request()->ip(),
        ]);
    }
}

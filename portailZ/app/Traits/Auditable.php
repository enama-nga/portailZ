<?php

namespace App\Traits;

use App\Models\AuditLog;
use Illuminate\Database\Eloquent\Model;

trait Auditable
{
    public static function bootAuditable(): void
    {
        static::created(function (Model $model) {
            AuditLog::record(
                action: 'created',
                model: $model,
                description: class_basename($model) . ' #' . $model->getKey(),
                newValues: self::filterAuditAttributes($model->getAttributes())
            );
        });

        static::updated(function (Model $model) {
            $changes = self::filterAuditAttributes($model->getChanges());
            unset($changes['updated_at']);

            if (empty($changes)) {
                return;
            }

            $old = [];
            foreach (array_keys($changes) as $key) {
                $old[$key] = $model->getOriginal($key);
            }

            AuditLog::record(
                action: 'updated',
                model: $model,
                description: class_basename($model) . ' #' . $model->getKey(),
                oldValues: $old,
                newValues: $changes
            );
        });

        static::deleted(function (Model $model) {
            AuditLog::record(
                action: 'deleted',
                model: $model,
                description: class_basename($model) . ' #' . $model->getKey(),
                oldValues: self::filterAuditAttributes($model->getOriginal())
            );
        });
    }

    protected static function filterAuditAttributes(array $attributes): array
    {
        // Exclut les champs sensibles des logs
        $hidden = ['password', 'remember_token'];
        return array_diff_key($attributes, array_flip($hidden));
    }
}

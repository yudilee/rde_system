<?php
namespace App\Traits;
use App\Models\ActivityLog;
use Illuminate\Support\Facades\Auth;
trait LogsActivity
{
    protected static array $activityLogBuffer = [];

    protected static function bootLogsActivity(): void
    {
        static::created(function ($model) {
            $model->logActivity('created', 'Created ' . class_basename($model), [], $model->toArray());
        });
        static::updating(function ($model) {
            $changed = $model->getDirty();
            unset($changed['updated_at'], $changed['created_at']);
            if (!empty($changed)) {
                $original = [];
                foreach ($changed as $key => $value) {
                    $original[$key] = $model->getOriginal($key);
                }
                $hash = spl_object_hash($model);
                self::$activityLogBuffer[$hash] = [
                    'old' => $original,
                    'new' => $changed
                ];
            }
        });
        static::updated(function ($model) {
            $hash = spl_object_hash($model);
            if (isset(self::$activityLogBuffer[$hash])) {
                $data = self::$activityLogBuffer[$hash];
                unset(self::$activityLogBuffer[$hash]);
                $model->logActivity('updated', 'Updated ' . class_basename($model), $data['old'], $data['new']);
            }
        });
        static::deleted(function ($model) {
            $model->logActivity('deleted', 'Deleted ' . class_basename($model), $model->toArray(), []);
        });
    }
    protected function logActivity(string $action, string $description, array $old = [], array $new = []): void
    {
        ActivityLog::create([
            'user_id' => Auth::id(),
            'model_type' => get_class($this),
            'model_id' => $this->id ?? $this->getKey(),
            'action' => $action,
            'description' => $description,
            'old_values' => $old,
            'new_values' => $new,
        ]);
    }
}

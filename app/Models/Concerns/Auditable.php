<?php

namespace App\Models\Concerns;

use App\Models\AuditLog;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

trait Auditable
{
    public static function bootAuditable(): void
    {
        static::created(function (Model $model) {
            static::recordAudit('created', $model, null, $model->getAttributes());
        });

        static::updated(function (Model $model) {
            $dirty = $model->getDirty();
            if (empty($dirty)) {
                return;
            }
            $original = array_intersect_key($model->getOriginal(), $dirty);
            static::recordAudit('updated', $model, $original, $dirty);
        });

        static::deleted(function (Model $model) {
            static::recordAudit('deleted', $model, $model->getAttributes(), null);
        });
    }

    protected static function recordAudit(string $event, Model $model, ?array $oldValues, ?array $newValues): void
    {
        if (app()->runningInConsole() && ! app()->runningUnitTests()) {
            return;
        }

        $hiddenKeys = ['password', 'remember_token', 'two_factor_secret', 'two_factor_recovery_codes', 'app_authentication_secret', 'app_authentication_recovery_codes', 'tracking_pin_hash', 'applicant_nik_encrypted', 'applicant_phone_encrypted', 'reporter_contact_encrypted', 'applicant_contact_encrypted', 'contact_encrypted'];

        $sanitize = function (?array $values) use ($hiddenKeys): ?array {
            if ($values === null) {
                return null;
            }
            foreach ($hiddenKeys as $key) {
                if (array_key_exists($key, $values)) {
                    $values[$key] = '[REDACTED]';
                }
            }

            return $values;
        };

        try {
            AuditLog::create([
                'user_id' => Auth::id(),
                'event' => $event,
                'auditable_type' => $model->getMorphClass(),
                'auditable_id' => $model->getKey(),
                'old_values' => $sanitize($oldValues),
                'new_values' => $sanitize($newValues),
                'ip_address' => request()?->ip(),
                'user_agent' => request()?->userAgent(),
                'url' => request()?->fullUrl(),
                'description' => class_basename($model).' #'.$model->getKey().' '.$event,
            ]);
        } catch (\Throwable) {
            // Avoid failing primary transactions if audit logging encounters an edge condition
        }
    }
}

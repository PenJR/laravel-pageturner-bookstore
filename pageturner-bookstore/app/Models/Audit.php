<?php

namespace App\Models;

use OwenIt\Auditing\Models\Audit as AuditModel;

class Audit extends AuditModel
{
    protected static function booted(): void
    {
        static::creating(function (Audit $audit) {
            $payload = implode('|', [
                (string) ($audit->old_values ?? ''),
                (string) ($audit->new_values ?? ''),
                (string) ($audit->auditable_type ?? ''),
                (string) ($audit->auditable_id ?? ''),
                (string) ($audit->event ?? ''),
            ]);

            $audit->integrity_hash = hash('sha256', $payload.'|'.config('app.key'));
        });
    }
}

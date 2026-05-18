<?php
require_once __DIR__ . '/vendor/autoload.php';

$app = require_once __DIR__ . '/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

function output($label, $value) {
    echo sprintf("%s: %s\n", $label, var_export($value, true));
}

output('app_env', config('app.env'));
output('auditing_enabled', config('auditing.enabled'));
output('audit_driver', config('audit.driver'));
output('audit_table', config('audit.drivers.database.table'));
output('db_default', config('database.default'));
output('db_database', config('database.connections.' . config('database.default') . '.database'));

try {
    $auditCountBefore = Illuminate\Support\Facades\DB::table('audits')->count();
} catch (Exception $e) {
    $auditCountBefore = 'error: ' . $e->getMessage();
}
output('audit_count_before', $auditCountBefore);

$user = App\Models\User::first();
output('user_found', $user ? true : false);
if ($user) {
    $oldName = $user->name;
    $user->name = 'Test Update ' . time();
    $user->save();
    output('user_saved', true);
    output('user_name', $user->name);
    try {
        $auditCountAfter = Illuminate\Support\Facades\DB::table('audits')->count();
    } catch (Exception $e) {
        $auditCountAfter = 'error: ' . $e->getMessage();
    }
    output('audit_count_after', $auditCountAfter);
    $latestAudit = OwenIt\Auditing\Models\Audit::latest()->first();
    output('latest_audit', $latestAudit ? $latestAudit->toArray() : null);
}

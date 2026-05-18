<?php

require_once __DIR__ . '/vendor/autoload.php';

$app = require_once __DIR__ . '/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

echo "Testing audit...\n";

$user = App\Models\User::first();
if ($user) {
    $oldName = $user->name;
    $user->name = 'Test Update ' . time();
    $user->save();
    echo "User updated from '$oldName' to '{$user->name}'\n";

    // Check if audit was created
    $audit = OwenIt\Auditing\Models\Audit::latest()->first();
    if ($audit) {
        echo "Audit created: ID {$audit->id}, Event: {$audit->event}\n";
    } else {
        echo "No audit found\n";
    }
} else {
    echo "No user found\n";
}
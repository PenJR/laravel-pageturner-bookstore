<?php
require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\User;
use Illuminate\Support\Facades\URL;

$user = User::first();
if (! $user) {
    echo "NO_USER\n";
    exit(0);
}

echo 'APP_URL=' . config('app.url') . PHP_EOL;
echo 'REQUEST_URL=' . url('/') . PHP_EOL;
echo 'USER_ID=' . $user->id . PHP_EOL;
echo 'EMAIL_VERIFIED_AT=' . ($user->email_verified_at?->toDateTimeString() ?? 'NULL') . PHP_EOL;
echo 'HAS_VERIFIED=' . ($user->hasVerifiedEmail() ? '1' : '0') . PHP_EOL;
echo 'VERIFICATION_URL=' . URL::temporarySignedRoute(
    'verification.verify',
    now()->addMinutes(60),
    ['id' => $user->id, 'hash' => sha1($user->email)]
) . PHP_EOL;

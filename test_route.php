<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);

$user = \App\Models\User::where('username', 'housekeeping')->first();
if (!$user) { echo "User Housekeeping not found\n"; exit; }
\Illuminate\Support\Facades\Auth::login($user);

$request = \Illuminate\Http\Request::create('/housekeeping/kamar/1/status', 'PATCH', [
    'status_hk' => 'DIRTY',
    '_token' => csrf_token()
]);

$response = $kernel->handle($request);
echo "Status Code: " . $response->getStatusCode() . "\n";
if ($response->isRedirection()) {
    echo "Redirect: " . $response->headers->get('Location') . "\n";
}
echo "Content: " . substr($response->getContent(), 0, 500) . "\n";

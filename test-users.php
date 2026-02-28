<?php

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\User;
use Illuminate\Support\Facades\Hash;

echo "=== Checking Users in Database ===\n\n";

$users = User::all();

if ($users->isEmpty()) {
    echo "❌ No users found! Run: php artisan db:seed\n";
    exit;
}

echo "Total users: " . $users->count() . "\n\n";

foreach ($users as $user) {
    echo "ID: {$user->id}\n";
    echo "Name: {$user->name}\n";
    echo "Email: {$user->email}\n";
    echo "Role: {$user->role->value}\n";
    
    // Test password
    $testPassword = match($user->role->value) {
        'admin' => 'Admin@123',
        'tenant' => 'Tenant@123',
        'admin_tenant' => 'AdminTenant@123',
        'caretaker' => 'Caretaker@123',
        'owner' => 'Owner@123',
        default => 'password'
    };
    
    $passwordWorks = Hash::check($testPassword, $user->password);
    echo "Password '{$testPassword}': " . ($passwordWorks ? "✓ Works" : "✗ Failed") . "\n";
    echo "---\n\n";
}

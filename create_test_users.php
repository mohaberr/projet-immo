<?php

require_once 'vendor/autoload.php';

$app = require_once 'bootstrap/app.php';
$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Models\User;
use Illuminate\Support\Facades\Hash;

echo "Création des utilisateurs de test...\n";

// Supprimer les anciens utilisateurs de test s'ils existent
User::whereIn('email', ['client@test.com', 'courtier@test.com', 'admin@test.com'])->delete();

// Créer les utilisateurs de test
$users = [
    [
        'name' => 'Client Test',
        'email' => 'client@test.com',
        'password' => Hash::make('password'),
        'role' => 'client',
        'email_verified_at' => now(),
    ],
    [
        'name' => 'Courtier Test',
        'email' => 'courtier@test.com',
        'password' => Hash::make('password'),
        'role' => 'courtier',
        'email_verified_at' => now(),
    ],
    [
        'name' => 'Admin Test',
        'email' => 'admin@test.com',
        'password' => Hash::make('password'),
        'role' => 'admin',
        'email_verified_at' => now(),
    ],
];

foreach ($users as $userData) {
    $user = User::create($userData);
    echo "✅ Utilisateur créé: {$user->name} ({$user->email}) - Rôle: {$user->role}\n";
}

echo "\n🎉 Tous les utilisateurs de test ont été créés avec succès !\n";
echo "📋 Identifiants de connexion :\n";
echo "   👤 Client: client@test.com / password\n";
echo "   🏢 Courtier: courtier@test.com / password\n";
echo "   ⚡ Admin: admin@test.com / password\n";

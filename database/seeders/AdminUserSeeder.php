<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

/**
 * Crée (ou met à jour) le compte admin à partir des variables ADMIN_* du serveur.
 * Pour changer le mot de passe : modifie ADMIN_PASSWORD sur Render puis redéploie.
 */
class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        $email = getenv('ADMIN_EMAIL');
        $password = getenv('ADMIN_PASSWORD');

        if (! $email || ! $password) {
            return;
        }

        User::updateOrCreate(
            ['email' => $email],
            ['name' => getenv('ADMIN_NAME') ?: 'Admin', 'password' => $password],
        );
    }
}

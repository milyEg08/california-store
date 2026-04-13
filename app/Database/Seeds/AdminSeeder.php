<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;
use App\Models\UserModel;

class AdminSeeder extends Seeder
{
    public function run()
    {
        $model = new UserModel();

        $adminEmail = 'admin@californiastore.com';

        if (! $model->where('email', $adminEmail)->first()) {
            $model->save([
                'name'     => 'Administrador California',
                'email'    => $adminEmail,
                'password' => password_hash('Admin1234!', PASSWORD_DEFAULT),
                'role'     => 'admin',
            ]);
        }
    }
}

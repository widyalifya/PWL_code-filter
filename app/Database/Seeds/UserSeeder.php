<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run()
    {
         $data = [
            [
                'nama' => 'Admin',
                'email' => 'admin@gmail.com',
                'password' => password_hash('password', PASSWORD_DEFAULT),
                'role' => 'admin'
            ],
            [
                'nama' => 'Staff',
                'email' => 'staff@gmail.com',
                'password' => password_hash('password', PASSWORD_DEFAULT),
                'role' => 'staff'
            ]
        ];

        $this->db->table('user')->insertBatch($data);
    }
}

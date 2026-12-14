<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class AdminSeeder extends Seeder
{
    public function run()
    {
        $data = [
            'username' => 'mizu28',
            'email' => 'alfzdn10@gmail.com',
            'password_hash' => password_hash(
                '12345678',
                PASSWORD_DEFAULT
            ),
        ];

        $this->db->table('admins')->insert($data);
    }
}
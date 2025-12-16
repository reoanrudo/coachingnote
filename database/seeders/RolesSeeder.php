<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class RolesSeeder extends Seeder
{
    public function run(): void
    {
        // 固定IDで再実行しても重複しないようUPSERT
        Schema::disableForeignKeyConstraints();

        $roles = [
            ['id' => 1, 'name' => 'coach'],
            ['id' => 2, 'name' => 'student'],
            ['id' => 3, 'name' => 'admin'],
        ];

        foreach ($roles as $role) {
            DB::table('roles')->updateOrInsert(
                ['id' => $role['id']],
                [
                    'name' => $role['name'],
                    'updated_at' => now(),
                    'created_at' => now(),
                ]
            );
        }

        Schema::enableForeignKeyConstraints();
    }
}

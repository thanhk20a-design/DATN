<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class UpdateAdminSeeder extends Seeder
{
    public function run(): void
    {
        // Update role for user id 1 to admin
        DB::table('users')->where('id', 1)->update(['role' => 'admin']);
        
        echo "✓ User ID 1 now has admin role\n";
    }
}

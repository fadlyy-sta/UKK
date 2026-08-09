<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Address;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Admin Account
        $admin = User::create([
            'name'     => 'Admin Kartini',
            'email'    => 'admin@klikkartini.com',
            'phone'    => '081234567890',
            'password' => Hash::make('password123'),
            'role'     => 'admin',
            'avatar'   => 'https://images.unsplash.com/photo-1534528741775-53994a69daeb?auto=format&fit=crop&w=400&q=80',
        ]);

        // Demo User 1
        $user1 = User::create([
            'name'     => 'Budi Santoso',
            'email'    => 'user@klikkartini.com',
            'phone'    => '089876543210',
            'password' => Hash::make('password123'),
            'role'     => 'user',
            'avatar'   => 'https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?auto=format&fit=crop&w=400&q=80',
        ]);

        Address::create([
            'user_id'        => $user1->id,
            'recipient_name' => 'Budi Santoso',
            'phone'          => '089876543210',
            'address_label'  => 'Rumah',
            'full_address'   => 'Jl. Kartini No. 45, Kecamatan Coblong, Kota Bandung',
            'province'       => 'Jawa Barat',
            'city'           => 'Bandung',
            'district'       => 'Coblong',
            'postal_code'    => '40132',
            'is_primary'     => true,
        ]);

        // Demo User 2
        $user2 = User::create([
            'name'     => 'Siti Rahmawati',
            'email'    => 'siti@klikkartini.com',
            'phone'    => '085712345678',
            'password' => Hash::make('password123'),
            'role'     => 'user',
            'avatar'   => 'https://images.unsplash.com/photo-1494790108377-be9c29b29330?auto=format&fit=crop&w=400&q=80',
        ]);

        Address::create([
            'user_id'        => $user2->id,
            'recipient_name' => 'Siti Rahmawati',
            'phone'          => '085712345678',
            'address_label'  => 'Kantor',
            'full_address'   => 'Gedung Kartini Tower Fl 3, Jl. Asia Afrika No. 12',
            'province'       => 'Jawa Barat',
            'city'           => 'Bandung',
            'district'       => 'Sumur Bandung',
            'postal_code'    => '40111',
            'is_primary'     => true,
        ]);
    }
}

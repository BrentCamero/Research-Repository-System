<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use App\Models\School;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class SuperadminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //
        User::create([
            'name' => 'Division Admin',
            'email' => 'admin@alaminos.edu',
            'password' => Hash::make('SecurePass123'),
            'role' => 'superadmin',
            'is_approved' => true,
            'school_id' => School::firstOrCreate(['name' => 'Alaminos Division Office'])->id
        ]);
        
    }
}

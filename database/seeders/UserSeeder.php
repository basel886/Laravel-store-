<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run()
    {
        $user = User::firstOrNew(['email' => 'admin@store.com']);

        if (! $user->exists) {
            $user->name = 'مدير المتجر';
            $user->password = Hash::make('password');
        }

        $user->is_admin = true;
        $user->save();
    }
}

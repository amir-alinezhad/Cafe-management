<?php

namespace Database\Seeders;

use App\Models\Status;
use App\Models\TablesAndPersonals;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // ساخت وضعیت‌ها
        Status::insert([
            [
                'name' => 'فعال',
                'class_name' => 'success',
            ],
            [
                'name' => 'غیرفعال',
                'class_name' => 'danger',
            ]
        ]);

        // ساخت یوزر ادمین
        User::insert([
            'name' => 'amir',
            'email' => 'amir@example.com',
            'password' => Hash::make('1383'),
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        TablesAndPersonals::insert([
            [
                'name' => 'میز شماره1 ',
            ],
            [
                'name' => 'میز شماره2 ',
            ],
            [
                'name' => 'میز شماره3 ',
            ],
            [
                'name' => 'میز شماره4 ',
            ],
            [
                'name' => 'میز شماره5 ',
            ],

        ]);
    }
}

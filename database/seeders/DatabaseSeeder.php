<?php

namespace Database\Seeders;

use App\Models\Period;
use App\Models\Setting;
use App\Models\User;
use App\Support\Fmt;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $accounts = [
            ['admin', 'Admin Kas', 'admin', 'admin123'],
            ['anggota1', 'Anggota 1', 'member', 'kas12345'],
            ['anggota2', 'Anggota 2', 'member', 'kas12345'],
            ['anggota3', 'Anggota 3', 'member', 'kas12345'],
            ['anggota4', 'Anggota 4', 'member', 'kas12345'],
            ['anggota5', 'Anggota 5', 'member', 'kas12345'],
            ['anggota6', 'Anggota 6', 'member', 'kas12345'],
        ];

        foreach ($accounts as [$username, $name, $role, $password]) {
            User::query()->updateOrCreate(
                ['username' => $username],
                ['name' => $name, 'role' => $role, 'phone' => '', 'password' => $password],
            );
        }

        $settings = Setting::current();

        $now = Carbon::now();
        Period::query()->firstOrCreate(
            ['year' => $now->year, 'month' => $now->month],
            ['amount' => $settings->default_amount, 'label' => Fmt::month($now->year, $now->month)],
        );
    }
}

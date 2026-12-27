<?php

namespace Database\Seeders;

use App\Models\AdminUser;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        $email = strtolower(trim((string) config('tracking.admin.email', 'admin@trackmyphone.ng')));
        $password = config('tracking.admin.password');
        $generated = false;

        if (! is_string($password) || strlen($password) < 12) {
            $password = Str::password(20, true, true, true, false);
            $generated = true;
        }

        $admin = AdminUser::query()->firstOrNew(['email' => $email]);
        $admin->name = (string) config('tracking.admin.name', 'Track My Phone Admin');
        $admin->password = $password;
        $admin->save();

        $this->command?->info("Administrator account ready: {$email}");

        if ($generated) {
            $this->command?->warn("ADMIN_PASSWORD was not set or was shorter than 12 characters. Generated password: {$password}");
            $this->command?->warn('Store this password now. It will not be shown again.');
        }
    }
}

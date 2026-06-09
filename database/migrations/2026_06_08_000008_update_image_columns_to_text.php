<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $driver = DB::getDriverName();

        if ($driver === 'mysql') {
            DB::statement('ALTER TABLE products MODIFY image TEXT NULL');
            DB::statement('ALTER TABLE gallery MODIFY image TEXT NOT NULL');

            if (Schema::hasColumn('users', 'profile_photo')) {
                DB::statement('ALTER TABLE users MODIFY profile_photo TEXT NULL');
            }
        }
    }

    public function down(): void
    {
        $driver = DB::getDriverName();

        if ($driver === 'mysql') {
            DB::statement('ALTER TABLE products MODIFY image VARCHAR(255) NULL');
            DB::statement('ALTER TABLE gallery MODIFY image VARCHAR(255) NOT NULL');

            if (Schema::hasColumn('users', 'profile_photo')) {
                DB::statement('ALTER TABLE users MODIFY profile_photo VARCHAR(255) NULL');
            }
        }
    }
};

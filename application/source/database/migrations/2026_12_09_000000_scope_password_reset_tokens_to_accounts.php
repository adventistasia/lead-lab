<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Email-keyed links cannot be attributed to an account. Keep the legacy
        // table available so a previous image can issue fresh links after rollback.
        DB::table(config('auth.passwords.users.table'))->delete();

        Schema::create(config('auth.passwords.users.account_table'), function (Blueprint $table) {
            $table->unsignedBigInteger('user_id')->primary();
            $table->string('email');
            $table->string('token');
            $table->timestamp('created_at')->nullable()->index();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists(config('auth.passwords.users.account_table'));
    }
};

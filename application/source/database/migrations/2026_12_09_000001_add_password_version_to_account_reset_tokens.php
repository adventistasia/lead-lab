<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table(config('auth.passwords.users.account_table'), function (Blueprint $table) {
            $table->string('password_version', 64)->nullable();
        });
    }

    public function down(): void
    {
        Schema::table(config('auth.passwords.users.account_table'), function (Blueprint $table) {
            $table->dropColumn('password_version');
        });
    }
};

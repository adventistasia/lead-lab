<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $table = config('auth.passwords.users.table');
        $replacement = $table.'_by_account';

        Schema::create($replacement, function (Blueprint $table) {
            $table->unsignedBigInteger('user_id')->primary();
            $table->string('email');
            $table->string('token');
            $table->timestamp('created_at')->nullable()->index();
        });

        DB::table($replacement)->insertUsing(
            ['user_id', 'email', 'token', 'created_at'],
            DB::table($table.' as resets')
                ->join('users', 'users.email', '=', 'resets.email')
                ->whereColumn('resets.created_at', '>=', 'users.created_at')
                ->select('users.id', 'users.email', 'resets.token', 'resets.created_at'),
        );

        $this->replaceTable($table, $replacement);
    }

    public function down(): void
    {
        $table = config('auth.passwords.users.table');
        $replacement = $table.'_by_email';

        Schema::create($replacement, function (Blueprint $table) {
            $table->string('email')->primary();
            $table->string('token');
            $table->timestamp('created_at')->nullable();
        });

        DB::table($replacement)->insertUsing(
            ['email', 'token', 'created_at'],
            DB::table($table.' as resets')
                ->join('users', function ($join) {
                    $join->on('users.id', '=', 'resets.user_id')
                        ->on('users.email', '=', 'resets.email');
                })
                ->select('resets.email', 'resets.token', 'resets.created_at'),
        );

        $this->replaceTable($table, $replacement);
    }

    private function replaceTable(string $table, string $replacement): void
    {
        $previous = $table.'_previous';
        $connection = DB::connection();

        if (in_array($connection->getDriverName(), ['mysql', 'mariadb'], true)) {
            $grammar = $connection->getSchemaGrammar();
            $connection->statement(sprintf(
                'RENAME TABLE %s TO %s, %s TO %s',
                $grammar->wrapTable($table),
                $grammar->wrapTable($previous),
                $grammar->wrapTable($replacement),
                $grammar->wrapTable($table),
            ));
        } else {
            $connection->transaction(function () use ($table, $previous, $replacement) {
                Schema::rename($table, $previous);
                Schema::rename($replacement, $table);
            });
        }

        Schema::drop($previous);
    }
};

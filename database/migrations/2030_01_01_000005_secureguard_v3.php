<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::table('users', function (Blueprint $t) {
            $t->boolean('is_active')->default(true);
            $t->boolean('must_change_password')->default(false);
            $t->timestamp('password_changed_at')->nullable();
        });
        Schema::table('login_attempts', function (Blueprint $t) {
            $t->boolean('suspicious')->default(false);
            $t->foreign('user_id')->references('id')->on('users')->nullOnDelete(); // real FK, checked by the FK scanner
        });
        Schema::table('alerts', fn (Blueprint $t) => $t->unsignedInteger('occurrences')->default(1));
        Schema::table('transactions', function (Blueprint $t) {
            $t->string('phone', 30)->nullable();
            $t->string('transaction_date', 20)->nullable(); // string on purpose: imported data can be dirty
        });
        Schema::create('data_check_rules', function (Blueprint $t) {
            $t->id(); $t->string('name'); $t->enum('type', ['orphan', 'missing', 'mismatch', 'duplicate']);
            $t->string('table_a'); $t->string('column_a'); $t->string('table_b')->nullable(); $t->string('column_b')->nullable();
            $t->string('value_a')->nullable(); $t->string('value_b')->nullable();
            $t->string('severity')->default('warning'); $t->boolean('is_active')->default(true); $t->timestamps();
        });
        Schema::create('import_comparisons', function (Blueprint $t) {
            $t->id(); $t->unsignedBigInteger('user_id')->nullable(); $t->string('filename');
            $t->string('target_table'); $t->string('key_column'); $t->string('value_column');
            $t->unsignedInteger('rows_in_file')->default(0); $t->unsignedInteger('new_count')->default(0);
            $t->unsignedInteger('missing_count')->default(0); $t->unsignedInteger('different_count')->default(0);
            $t->unsignedInteger('duplicate_count')->default(0); $t->timestamps();
        });
        Schema::create('reports', function (Blueprint $t) {
            $t->id(); $t->unsignedBigInteger('user_id')->nullable(); $t->string('period'); $t->string('format');
            $t->json('rows'); $t->timestamps();
        });
    }
    public function down(): void {
        foreach (['reports', 'import_comparisons', 'data_check_rules'] as $x) Schema::dropIfExists($x);
        Schema::table('transactions', fn (Blueprint $t) => $t->dropColumn(['phone', 'transaction_date']));
        Schema::table('alerts', fn (Blueprint $t) => $t->dropColumn('occurrences'));
        Schema::table('login_attempts', function (Blueprint $t) { $t->dropForeign(['user_id']); $t->dropColumn('suspicious'); });
        Schema::table('users', fn (Blueprint $t) => $t->dropColumn(['is_active', 'must_change_password', 'password_changed_at']));
    }
};

<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::table('users', function (Blueprint $t) {
            $t->string('role')->default('user');
            $t->timestamp('locked_until')->nullable();
        });
        Schema::create('login_attempts', function (Blueprint $t) {
            $t->id(); $t->string('email')->index(); $t->unsignedBigInteger('user_id')->nullable();
            $t->string('ip', 45)->index(); $t->boolean('success'); $t->timestamps();
        });
        Schema::create('ip_rules', function (Blueprint $t) {
            $t->id(); $t->string('ip', 45)->unique(); $t->enum('type', ['block', 'allow']); $t->timestamps();
        });
        Schema::create('monitored_files', function (Blueprint $t) {
            $t->id(); $t->string('path')->unique(); $t->string('hash', 64)->nullable();
            $t->string('status')->default('new'); $t->timestamp('last_checked_at')->nullable(); $t->timestamps();
        });
        Schema::create('audit_logs', function (Blueprint $t) {
            $t->id(); $t->unsignedBigInteger('user_id')->nullable()->index(); $t->string('action');
            $t->string('model')->nullable(); $t->unsignedBigInteger('model_id')->nullable();
            $t->json('old_values')->nullable(); $t->json('new_values')->nullable();
            $t->string('ip', 45)->nullable(); $t->timestamps();
        });
        Schema::create('alerts', function (Blueprint $t) {
            $t->id(); $t->string('type'); $t->string('severity')->default('warning');
            $t->text('message'); $t->boolean('is_read')->default(false); $t->timestamps();
        });
        Schema::create('transactions', function (Blueprint $t) {
            $t->id(); $t->unsignedBigInteger('user_id'); $t->string('reference')->nullable()->index();
            $t->decimal('amount', 12, 2); $t->string('email')->nullable(); $t->timestamps();
        });
        Schema::create('payments', function (Blueprint $t) {
            $t->id(); $t->string('reference')->index(); $t->decimal('amount', 12, 2); $t->timestamps();
        });
    }
    public function down(): void {
        foreach (['payments','transactions','alerts','audit_logs','monitored_files','ip_rules','login_attempts'] as $x) Schema::dropIfExists($x);
        Schema::table('users', fn (Blueprint $t) => $t->dropColumn(['role', 'locked_until']));
    }
};

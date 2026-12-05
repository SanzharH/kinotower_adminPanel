<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
  public function up(): void
{
    Schema::table('users', function (Blueprint $table) {
        $table->renameColumn('name', 'fio');
        $table->date('birthday')->nullable()->after('fio');
        $table->foreignId('gender_id')->after('birthday')
            ->constrained('genders')->restrictOnDelete();
        $table->softDeletes();

        $table->dropColumn(['email_verified_at', 'remember_token']);
    });
}

public function down(): void
{
    Schema::table('users', function (Blueprint $table) {
        $table->dropForeign(['gender_id']);
        $table->dropColumn(['birthday', 'gender_id', 'deleted_at']);
        $table->renameColumn('fio', 'name');
        $table->timestamp('email_verified_at')->nullable();
        $table->rememberToken();
    });
}
};

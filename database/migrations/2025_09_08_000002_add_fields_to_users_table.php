<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::table('users', function (Blueprint $table) {
            if (!Schema::hasColumn('users','full_name')) {
                $table->string('full_name')->nullable();
            }
            if (!Schema::hasColumn('users','id_number')) {
                $table->string('id_number')->unique()->nullable();
            }
            if (!Schema::hasColumn('users','pin_hash')) {
                $table->string('pin_hash')->nullable();
            }
            if (!Schema::hasColumn('users','is_admin')) {
                $table->boolean('is_admin')->default(false);
            }
            if (!Schema::hasColumn('users','grade_id')) {
                $table->unsignedBigInteger('grade_id')->nullable()->index();
            }
            if (!Schema::hasColumn('users','stream')) {
                $table->string('stream')->nullable();
            }
        });
    }
    public function down(): void {
        Schema::table('users', function (Blueprint $table) {
            if (Schema::hasColumn('users','stream')) $table->dropColumn('stream');
            if (Schema::hasColumn('users','grade_id')) $table->dropColumn('grade_id');
            if (Schema::hasColumn('users','is_admin')) $table->dropColumn('is_admin');
            if (Schema::hasColumn('users','pin_hash')) $table->dropColumn('pin_hash');
            if (Schema::hasColumn('users','id_number')) $table->dropUnique(['id_number']); // drops index
            if (Schema::hasColumn('users','full_name')) $table->dropColumn('full_name');
        });
    }
};

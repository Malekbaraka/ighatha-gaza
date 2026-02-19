<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('beneficiaries', function (Blueprint $table) {
            if (!Schema::hasColumn('beneficiaries','full_name')) {
                $table->string('full_name',150)->after('id');
            }
            if (!Schema::hasColumn('beneficiaries','national_id')) {
                $table->string('national_id',10)->after('full_name');
            }
            if (!Schema::hasColumn('beneficiaries','phone')) {
                $table->string('phone',10)->after('national_id');
            }
            if (!Schema::hasColumn('beneficiaries','birth_date')) {
                $table->date('birth_date')->after('phone');
            }
            if (!Schema::hasColumn('beneficiaries','governorate')) {
                $table->string('governorate',100)->after('birth_date');
            }
            if (!Schema::hasColumn('beneficiaries','family_members')) {
                $table->unsignedTinyInteger('family_members')->after('governorate');
            }
            if (!Schema::hasColumn('beneficiaries','status')) {
                $table->enum('status',['accepted','rejected','pending'])->default('pending')->after('family_members');
            }
            // نضمن وجود timestamps
            if (!Schema::hasColumn('beneficiaries','created_at') && !Schema::hasColumn('beneficiaries','updated_at')) {
                $table->timestamps();
            }
        });
    }

    public function down(): void
    {
        // لا ننقص أعمدة (حماية للبيانات)، اتركه فارغًا أو احذف ما أضفته إذا أردت.
    }
};

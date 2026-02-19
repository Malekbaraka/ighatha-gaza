<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('beneficiaries', function (Blueprint $table) {
            if (!DB::select("SHOW INDEX FROM beneficiaries WHERE Key_name='idx_beneficiaries_nid'")) {
                $table->index('national_id', 'idx_beneficiaries_nid');
            }
            if (!DB::select("SHOW INDEX FROM beneficiaries WHERE Key_name='idx_beneficiaries_phone'")) {
                $table->index('phone', 'idx_beneficiaries_phone');
            }
            if (!DB::select("SHOW INDEX FROM beneficiaries WHERE Key_name='idx_beneficiaries_governorate'")) {
                $table->index('governorate', 'idx_beneficiaries_governorate');
            }
            if (!DB::select("SHOW INDEX FROM beneficiaries WHERE Key_name='idx_beneficiaries_status'")) {
                $table->index('status', 'idx_beneficiaries_status');
            }
        });
    }

    public function down(): void
    {
        Schema::table('beneficiaries', function (Blueprint $table) {
            try { $table->dropIndex('idx_beneficiaries_nid'); } catch (\Throwable $e) {}
            try { $table->dropIndex('idx_beneficiaries_phone'); } catch (\Throwable $e) {}
            try { $table->dropIndex('idx_beneficiaries_governorate'); } catch (\Throwable $e) {}
            try { $table->dropIndex('idx_beneficiaries_status'); } catch (\Throwable $e) {}
        });
    }
};

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('aid_requests', function (Blueprint $table) {
            $table->id();
            // بدون FK لتجنب اختلاف الأنواع بين قواعد قديمة
            $table->unsignedBigInteger('beneficiary_id');
            $table->unsignedBigInteger('aid_type_id');
            $table->unsignedInteger('times_received')->default(0);
            $table->timestamps();

            $table->unique(['beneficiary_id', 'aid_type_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('aid_requests');
    }
};

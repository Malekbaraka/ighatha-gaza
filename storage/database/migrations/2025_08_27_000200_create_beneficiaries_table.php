
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('beneficiaries', function (Blueprint $table) {
            $table->id();
            $table->string('full_name',190);
            $table->string('national_id',60)->nullable();
            $table->string('phone',32)->nullable();
            $table->string('governorate',60);
            $table->string('area',190);
            $table->smallInteger('household_size');
            $table->boolean('female_headed')->default(false);
            $table->boolean('elderly')->default(false);
            $table->boolean('disability')->default(false);
            $table->json('extra')->nullable();
            $table->timestamps();
        });
    }
    public function down(): void {
        Schema::dropIfExists('beneficiaries');
    }
};

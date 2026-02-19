<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('beneficiaries', function (Blueprint $table) {
            $table->id();
            $table->string('full_name');
            $table->string('national_id')->nullable();
            $table->string('phone')->nullable();
            $table->string('governorate')->nullable();
            $table->string('area')->nullable();
            $table->integer('household_size')->default(1);
            $table->boolean('female_headed')->default(false);
            $table->boolean('elderly')->default(false);
            $table->boolean('disability')->default(false);
            $table->json('meta')->nullable();
            $table->timestamps();
        });
    }
    public function down(): void { Schema::dropIfExists('beneficiaries'); }
};

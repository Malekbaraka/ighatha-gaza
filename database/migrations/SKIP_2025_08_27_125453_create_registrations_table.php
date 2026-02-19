<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('registrations', function (Blueprint $table) {
            $table->id();
            $table->string('session_key',191)->index();
            $table->enum('status', ['submitted','approved','rejected'])->default('submitted')->index();
            $table->timestamp('submitted_at')->nullable();
            $table->string('full_name');
            $table->string('national_id')->nullable();
            $table->string('phone')->nullable();
            $table->string('governorate')->nullable();
            $table->string('area')->nullable();
            $table->integer('household_size')->default(1);
            $table->boolean('female_headed')->default(false);
            $table->boolean('elderly')->default(false);
            $table->boolean('disability')->default(false);
            $table->unsignedBigInteger('beneficiary_id')->nullable();
            $table->json('payload')->nullable();
            $table->timestamps();
            $table->foreign('beneficiary_id')->references('id')->on('beneficiaries')->nullOnDelete();
        });
    }
    public function down(): void { Schema::dropIfExists('registrations'); }
};

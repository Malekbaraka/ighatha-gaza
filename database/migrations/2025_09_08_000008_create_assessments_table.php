<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('assessments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('subject_id')->constrained('subjects')->cascadeOnDelete();
            $table->string('title');
            $table->string('kind')->nullable(); // quiz/exam/etc
            $table->unsignedInteger('total')->default(100);
            $table->timestamps();
        });
    }
    public function down(): void {
        Schema::dropIfExists('assessments');
    }
};

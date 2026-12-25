<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('inquiries', function (Blueprint $table) {
            $table->id();
            $table->foreignId('admission_path_id')
                ->constrained('admission_paths')
                ->restrictOnDelete();
            $table->string('name', 100);
            $table->string('email', 150);
            $table->string('phone', 20);
            $table->string('school_origin', 150);
            $table->string('study_program', 100);
            $table->text('message')->nullable();
            $table->string('status', 20)->default('baru');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('inquiries');
    }
};

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('archive_patient', function (Blueprint $table) {
            $table->id();
            $table->foreignId('dept_id')->constrained('department')->cascadeOnUpdate()->restrictOnDelete();
            $table->foreignId('status_id')->default(3)->constrained('status')->cascadeOnUpdate()->restrictOnDelete();
            $table->string('queue_no', 20);
            $table->string('fname', 100)->nullable();
            $table->string('mname', 100)->nullable();
            $table->string('lname', 100)->nullable();
            $table->enum('gender', ['Male', 'Female', 'Other'])->default('Other');
            $table->timestamp('served_at')->nullable();
            $table->timestamps(); // created_at = archived_at effectively
        });
    }

    public function down(): void {
        Schema::dropIfExists('archive_patient');
    }
};

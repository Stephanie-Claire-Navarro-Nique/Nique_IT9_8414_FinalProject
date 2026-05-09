<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('patient', function (Blueprint $table) {
            $table->id();
            $table->foreignId('dept_id')->constrained('department')
                  ->cascadeOnUpdate()->restrictOnDelete();
            $table->foreignId('status_id')->default(1)->constrained('status')
                  ->cascadeOnUpdate()->restrictOnDelete();
            $table->unsignedBigInteger('queue_count_id');
            $table->foreign('queue_count_id')->references('id')
                  ->on('queue_counter')->restrictOnDelete();
            $table->string('queue_no', 20);
            $table->string('fname', 100)->nullable();
            $table->string('mname', 100)->nullable();
            $table->string('lname', 100)->nullable();
            $table->enum('gender', ['Male', 'Female', 'Other'])->default('Other');
            $table->timestamp('created_at')->useCurrent();
            $table->timestamp('updated_at')->useCurrent()->useCurrentOnUpdate();
        });
    }
    public function down(): void { Schema::dropIfExists('patient'); }
};
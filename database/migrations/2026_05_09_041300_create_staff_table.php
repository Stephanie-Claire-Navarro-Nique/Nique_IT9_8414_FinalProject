<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('staff', function (Blueprint $table) {
            $table->id();
            $table->foreignId('dept_id')->constrained('department')
                  ->cascadeOnUpdate()->restrictOnDelete();
            $table->string('fname', 100);
            $table->string('mname', 100)->nullable();
            $table->string('lname', 100)->default('');
            $table->string('email', 150)->unique();
            $table->enum('gender', ['Male', 'Female', 'Other'])->default('Other');
            $table->string('password', 255);
            $table->rememberToken();
            $table->timestamp('created_at')->useCurrent();
        });
    }
    public function down(): void { Schema::dropIfExists('staff'); }
};
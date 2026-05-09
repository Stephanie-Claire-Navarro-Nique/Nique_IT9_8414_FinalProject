<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('dept_qr_token', function (Blueprint $table) {
            $table->id();
            $table->foreignId('dept_id')->unique()
                  ->constrained('department')
                  ->cascadeOnUpdate()->cascadeOnDelete();
            $table->string('token', 70)->unique();
        });
    }
    public function down(): void { Schema::dropIfExists('dept_qr_token'); }
};
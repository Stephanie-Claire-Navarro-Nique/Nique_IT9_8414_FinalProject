<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('queue_counter', function (Blueprint $table) {
            $table->id();
            $table->foreignId('dept_id')->unique()
                  ->constrained('department')
                  ->cascadeOnUpdate()->cascadeOnDelete();
            $table->integer('counter')->default(0);
            $table->date('last_reset');
        });
    }
    public function down(): void { Schema::dropIfExists('queue_counter'); }
};
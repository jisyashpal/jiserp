<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('attendances', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->date('date');
            $table->time('clock_in')->nullable();
            $table->time('clock_out')->nullable();
            $table->string('clock_in_location')->nullable();
            $table->string('clock_out_location')->nullable();
            $table->boolean('is_late')->default(false);
            $table->boolean('is_half_day')->default(false);
            $table->integer('overtime_mins')->default(0);
            $table->enum('status', ['present', 'absent', 'half_day', 'leave'])->default('absent');
            $table->text('remarks')->nullable();
            $table->boolean('is_locked')->default(false);
            $table->timestamps();
            $table->unique(['user_id', 'date']);
        });
    }
    public function down(): void { Schema::dropIfExists('attendances'); }
};

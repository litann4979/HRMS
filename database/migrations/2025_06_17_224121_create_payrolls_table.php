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
    Schema::create('payrolls', function (Blueprint $table) {
        $table->id();
        $table->foreignId('user_id')->constrained()->onDelete('cascade');
        $table->string('month'); // e.g. "June 2025"
        $table->decimal('base_salary', 10, 2);
        $table->integer('working_days');
        $table->integer('present_days')->default(0);
        $table->integer('late_days')->default(0);
        $table->integer('absent_days')->default(0);
        $table->decimal('deduction', 10, 2)->default(0);
        $table->decimal('net_salary', 10, 2);
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('payrolls');
    }
};

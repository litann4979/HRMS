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
        Schema::create('leaves', function (Blueprint $table) {
           $table->id();
        $table->unsignedBigInteger('user_id');
        $table->date('from_date');
        $table->date('to_date');
        $table->string('type'); // e.g. Sick, Casual, Earned
        $table->text('reason')->nullable();
        $table->string('status')->default('Pending'); // Pending, Approved, Rejected
        $table->timestamps();

        $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('leaves');
    }
};

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::create('calculator_activities', function (Blueprint $table) {
            $table->id();
            $table->string('session_id'); // Untuk melacak user/sesi
            $table->string('action_type')->default('calculation'); 
            $table->string('action_value'); // Menyimpan operator (+, -, *, /) untuk statistik
            $table->string('expression');
            $table->string('result');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('calculator_activities');
    }
};

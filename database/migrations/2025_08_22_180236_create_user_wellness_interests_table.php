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
        Schema::create('user_wellness_interests', function (Blueprint $table) {
            $table->id(); // primary key
            $table->foreignId('user_id')->constrained()->onDelete('cascade'); // link to users
            $table->foreignId('wellness_interest_id')->constrained()->onDelete('cascade'); // link to wellness_interests
            $table->timestamps(); // created_at, updated_at

            $table->unique(['user_id', 'wellness_interest_id']); // prevent duplicates
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('user_wellness_interests');
    }
};

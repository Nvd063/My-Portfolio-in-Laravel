<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('education', function (Blueprint $table) {
            $table->id();
            $table->string('degree');           // e.g., BS Computer Science
            $table->string('institution');      // e.g., Punjab University / FAST
            $table->string('duration');         // e.g., 2020 - 2024
            $table->string('grade')->nullable(); // e.g., 3.8 CGPA / A+
            $table->text('description')->nullable(); // Kuch extra details (Optional)
            $table->integer('order')->default(0);    // Sorting ke liye (kaunsa pehle dikhe)
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('education');
    }
};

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
    Schema::create('submissions', function (Blueprint $table) {
        $table->id();
        $table->string('title');
        $table->string('author');
        $table->string('stage')->default('New');
        $table->string('status')->default('Pending Action');
        $table->string('editor')->nullable();
        $table->timestamps(); // Ito ang gagawa ng created_at at updated_at
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('submissions');
    }
};
